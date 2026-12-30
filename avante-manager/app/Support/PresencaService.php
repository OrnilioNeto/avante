<?php

namespace App\Support;

use App\Models\Aluno;
use App\Models\AlunoFace;
use App\Models\Filial;
use App\Models\GaleriaFoto;
use App\Models\ListaPresenca;
use App\Models\Presenca;
use App\Models\Scopes\FilterByFilialScope;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PresencaService
{
    public const ORIGEM_QR = 'qr';

    public const ORIGEM_MANUAL = 'manual';

    public function timezone(): string
    {
        return (string) config('presencas.timezone', 'America/Sao_Paulo');
    }

    /**
     * Data de "hoje" no fuso horário da academia (não usa o fuso UTC padrão do app).
     */
    public function hoje(): Carbon
    {
        return Carbon::now($this->timezone())->startOfDay();
    }

    public function formatarDataLocal(?Carbon $data): string
    {
        if (!$data) {
            return '-';
        }

        return $data->copy()->timezone($this->timezone())->format('d/m/Y');
    }

    public function formatarHoraLocal(?Carbon $data): string
    {
        if (!$data) {
            return '-';
        }

        return $data->copy()->timezone($this->timezone())->format('H:i');
    }

    public function formatarDataHoraLocal(?Carbon $data): string
    {
        if (!$data) {
            return '-';
        }

        return $data->copy()->timezone($this->timezone())->format('d/m/Y H:i');
    }

    /**
     * Converte um dia local (no fuso da academia) no intervalo UTC usado no banco.
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    public function intervaloDoDiaUtc(Carbon $diaLocal): array
    {
        $tz = $this->timezone();
        $inicio = $diaLocal->copy()->setTimezone($tz)->startOfDay()->utc();
        $fim = $diaLocal->copy()->setTimezone($tz)->endOfDay()->utc();

        return [$inicio, $fim];
    }

    /**
     * @return Collection<int, Filial>
     */
    public function filiaisPermitidas(User $user): Collection
    {
        if ($user->isAdmin()) {
            return Filial::query()->orderBy('nome')->get();
        }

        if ($user->isProfessor()) {
            $ids = $user->filiaisPermitidasIds();
            if (empty($ids)) {
                return collect();
            }

            return Filial::query()->whereIn('id', $ids)->orderBy('nome')->get();
        }

        return collect();
    }

    public function podeGerenciarFilial(User $user, int $filialId): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if (!$user->isProfessor()) {
            return false;
        }

        return in_array($filialId, $user->filiaisPermitidasIds(), true);
    }

    public function novoToken(): string
    {
        do {
            $token = Str::random(48);
        } while (
            ListaPresenca::query()->where('token', $token)->exists()
            || Filial::query()->where('qr_token', $token)->exists()
        );

        return $token;
    }

    /**
     * Token do QR Code fixo da unidade. Só gera um novo se ainda não existir
     * ou se a regeneração for solicitada explicitamente.
     */
    public function tokenQrFilial(Filial $filial, bool $regenerar = false): string
    {
        if (!$regenerar && !empty($filial->qr_token)) {
            return $filial->qr_token;
        }

        $token = $this->novoToken();
        $filial->forceFill(['qr_token' => $token])->save();

        return $token;
    }

    public function urlQrFilial(Filial $filial): string
    {
        return route('presencas.qr', ['token' => $this->tokenQrFilial($filial)]);
    }

    public function qrDataUriFilial(Filial $filial): string
    {
        return QrCodeSvg::dataUri($this->urlQrFilial($filial));
    }

    /**
     * Lista já existente que deve receber o check-in do aluno em uma unidade/data.
     * Prioridade: horário do aluno -> lista geral (todos os horários) -> única lista manual aberta do dia.
     */
    public function localizarListaParaCheckinUnidade(int $filialId, string $dataYmd, ?int $horarioAlunoId): ?ListaPresenca
    {
        $base = ListaPresenca::query()
            ->where('filial_id', $filialId)
            ->whereDate('data', $dataYmd);

        if ($horarioAlunoId) {
            $exata = (clone $base)->where('horario_treino_id', $horarioAlunoId)->orderBy('id')->first();
            if ($exata) {
                return $exata;
            }
        }

        $geral = (clone $base)->whereNull('horario_treino_id')->orderBy('id')->first();
        if ($geral) {
            return $geral;
        }

        $manuaisAbertas = (clone $base)
            ->where('automatica', false)
            ->whereNull('fechada_em')
            ->orderBy('id')
            ->get();

        if ($manuaisAbertas->count() === 1) {
            return $manuaisAbertas->first();
        }

        return null;
    }

    public function obterListaParaCheckinUnidade(int $filialId, string $dataYmd, ?int $horarioAlunoId): ListaPresenca
    {
        $lista = $this->localizarListaParaCheckinUnidade($filialId, $dataYmd, $horarioAlunoId);
        if ($lista) {
            return $lista;
        }

        return $this->obterOuCriarLista($filialId, $dataYmd, $horarioAlunoId, null, true);
    }

    public function listaEhDeHoje(ListaPresenca $lista): bool
    {
        return optional($lista->data)->toDateString() === $this->hoje()->toDateString();
    }

    /**
     * Obtém a lista da unidade/data/horário ou cria uma nova.
     */
    public function obterOuCriarLista(
        int $filialId,
        string $dataYmd,
        ?int $horarioTreinoId,
        ?int $criadaPorUserId = null,
        bool $automatica = false
    ): ListaPresenca {
        $query = ListaPresenca::query()
            ->where('filial_id', $filialId)
            ->whereDate('data', $dataYmd);

        if ($horarioTreinoId) {
            $query->where('horario_treino_id', $horarioTreinoId);
        } else {
            $query->whereNull('horario_treino_id');
        }

        $lista = $query->orderBy('id')->first();
        if ($lista) {
            return $lista;
        }

        return ListaPresenca::query()->create([
            'filial_id' => $filialId,
            'horario_treino_id' => $horarioTreinoId,
            'data' => $dataYmd,
            'token' => $this->novoToken(),
            'criada_por_user_id' => $criadaPorUserId,
            'automatica' => $automatica,
        ]);
    }

    /**
     * Alunos ativos esperados na lista (da unidade da lista e, se houver horário, daquele horário).
     */
    public function alunosEsperados(ListaPresenca $lista): Collection
    {
        return Aluno::query()
            ->withoutGlobalScope(FilterByFilialScope::class)
            ->with(['filial', 'horarioTreino'])
            ->where('filial_id', $lista->filial_id)
            ->where('status', 'ativo')
            ->when($lista->horario_treino_id, function ($query, $horarioId) {
                $query->where('horario_treino_id', $horarioId);
            })
            ->orderBy('nome')
            ->get();
    }

    /**
     * Linhas da lista de presença: alunos esperados + check-ins extras/visitantes.
     */
    public function montarLinhasLista(ListaPresenca $lista): array
    {
        $lista->loadMissing(['filial', 'horarioTreino']);

        $esperados = $this->alunosEsperados($lista)->keyBy('id');
        $presencas = $lista->presencas()
            ->with(['aluno.filial', 'unidadeTreino', 'registradoPor', 'galeriaFoto'])
            ->get()
            ->keyBy('aluno_id');

        $ids = $esperados->keys()->merge($presencas->keys())->unique()->values();
        $linhas = [];

        foreach ($ids as $alunoId) {
            $presenca = $presencas->get($alunoId);
            $aluno = $esperados->get($alunoId) ?? $presenca?->aluno;
            if (!$aluno) {
                continue;
            }

            $esperado = $esperados->has($alunoId);
            $outraUnidade = (int) $aluno->filial_id !== (int) $lista->filial_id;

            $linhas[] = [
                'aluno' => $aluno,
                'presenca' => $presenca,
                'esperado' => $esperado,
                'visita' => $presenca && $outraUnidade,
                'fora_do_horario' => $presenca && !$esperado && !$outraUnidade,
                'presente' => (bool) $presenca,
                'unidade_aluno' => $aluno->filial?->nome ?? '-',
                'unidade_treino' => $presenca?->unidadeTreino?->nome ?? $lista->filial?->nome,
                'registrado_em' => $presenca?->registrado_em,
                'registrado_por' => $presenca?->registradoPor?->name,
                'origem' => $presenca?->origem,
                'galeria_foto_id' => $presenca?->galeria_foto_id,
                'observacao' => $presenca?->observacao,
            ];
        }

        usort($linhas, function (array $a, array $b) {
            return strcasecmp($a['aluno']->nome, $b['aluno']->nome);
        });

        return $linhas;
    }

    public function resumoLista(ListaPresenca $lista): array
    {
        $esperadosIds = $this->alunosEsperados($lista)->pluck('id');
        $presencas = $lista->presencas()
            ->with(['aluno', 'unidadeTreino', 'filialAluno'])
            ->get();

        $presentesIds = $presencas->pluck('aluno_id');
        $confirmadosEsperados = $esperadosIds->intersect($presentesIds)->count();

        $visitantes = $presencas->filter(function (Presenca $presenca) use ($lista) {
            return (int) $presenca->filial_aluno_id !== (int) $lista->filial_id;
        })->count();

        $foraHorario = $presencas->filter(function (Presenca $presenca) use ($lista, $esperadosIds) {
            return (int) $presenca->filial_aluno_id === (int) $lista->filial_id
                && !$esperadosIds->contains($presenca->aluno_id);
        })->count();

        $ultimos = $presencas
            ->sortByDesc(function (Presenca $presenca) {
                return sprintf('%010d-%010d', $presenca->registrado_em?->timestamp ?? 0, $presenca->id);
            })
            ->take(8)
            ->map(function (Presenca $presenca) use ($lista) {
                return [
                    'nome' => $presenca->aluno?->nome ?? 'Aluno',
                    'unidade' => $presenca->filialAluno?->nome,
                    'unidade_treino' => $presenca->unidadeTreino?->nome ?? $lista->filial?->nome,
                    'hora' => $this->formatarHoraLocal($presenca->registrado_em),
                    'origem' => $presenca->origem,
                    'visita' => (int) $presenca->filial_aluno_id !== (int) $lista->filial_id,
                ];
            })
            ->values()
            ->all();

        return [
            'esperados' => $esperadosIds->count(),
            'presentes' => $presencas->count(),
            'confirmados_esperados' => $confirmadosEsperados,
            'faltantes' => max(0, $esperadosIds->count() - $confirmadosEsperados),
            'visitantes' => $visitantes,
            'fora_horario' => $foraHorario,
            'ultimos' => $ultimos,
        ];
    }

    /**
     * Retorna o motivo pelo qual o aluno não pode fazer check-in ou null se estiver liberado.
     */
    public function motivoBloqueioCheckin(ListaPresenca $lista, Aluno $aluno): ?string
    {
        if ($lista->estaFechada()) {
            return 'Esta lista de presença foi fechada pelo professor.';
        }

        if (!$this->listaEhDeHoje($lista)) {
            return 'Este QR Code é válido somente em ' . $this->formatarDataLocal($lista->data)
                . '. Hoje é ' . $this->hoje()->format('d/m/Y') . '.';
        }

        if ($aluno->status !== 'ativo') {
            return 'Sua matrícula está ' . $aluno->status
                . '. Procure o professor para registrar sua presença manualmente.';
        }

        return null;
    }

    /**
     * Confirma a presença via QR. Se o aluno for de outra unidade, registra também
     * na lista da unidade de origem com a observação da unidade onde treinou.
     */
    public function registrarCheckin(ListaPresenca $lista, Aluno $aluno, User $user): array
    {
        return DB::transaction(function () use ($lista, $aluno, $user) {
            $lista = ListaPresenca::query()
                ->with(['filial', 'horarioTreino'])
                ->lockForUpdate()
                ->find($lista->id);

            if (!$lista) {
                return ['ok' => false, 'mensagem' => 'Lista de presença não encontrada.'];
            }

            if ($motivo = $this->motivoBloqueioCheckin($lista, $aluno)) {
                return ['ok' => false, 'mensagem' => $motivo];
            }

            $aluno->loadMissing(['filial', 'horarioTreino']);

            $filialAlunoId = (int) $aluno->filial_id;
            $filialListaId = (int) $lista->filial_id;
            $cruzada = $filialAlunoId !== $filialListaId;
            $nomeLista = $lista->filial?->nome ?? 'academia';

            $existente = Presenca::query()
                ->where('lista_presenca_id', $lista->id)
                ->where('aluno_id', $aluno->id)
                ->first();

            if ($existente) {
                return $this->resultadoCheckin($lista, $aluno, true, $cruzada, $nomeLista);
            }

            $agora = now();
            $nomeUnidadeAluno = $aluno->filial?->nome ?? 'unidade não informada';

            Presenca::query()->create([
                'lista_presenca_id' => $lista->id,
                'aluno_id' => $aluno->id,
                'filial_aluno_id' => $filialAlunoId,
                'unidade_treino_id' => $filialListaId,
                'origem' => self::ORIGEM_QR,
                'registrado_por_user_id' => $user->id,
                'registrado_em' => $agora,
                'observacao' => $cruzada ? 'Visitante da unidade ' . $nomeUnidadeAluno . '.' : null,
            ]);

            if ($cruzada) {
                // Cria/usa a lista da unidade do aluno para registrar o OK com observação.
                $listaOrigem = $this->obterListaParaCheckinUnidade(
                    $filialAlunoId,
                    $lista->data->toDateString(),
                    $aluno->horario_treino_id ? (int) $aluno->horario_treino_id : null
                );

                $observacaoOrigem = 'Treinou na unidade ' . $nomeLista . ' em ' . $this->formatarDataLocal($lista->data) . '.';

                $presencaOrigem = Presenca::query()
                    ->where('lista_presenca_id', $listaOrigem->id)
                    ->where('aluno_id', $aluno->id)
                    ->first();

                if (!$presencaOrigem) {
                    Presenca::query()->create([
                        'lista_presenca_id' => $listaOrigem->id,
                        'aluno_id' => $aluno->id,
                        'filial_aluno_id' => $filialAlunoId,
                        'unidade_treino_id' => $filialListaId,
                        'origem' => self::ORIGEM_QR,
                        'registrado_por_user_id' => $user->id,
                        'registrado_em' => $agora,
                        'observacao' => $observacaoOrigem,
                    ]);
                } elseif (
                    $presencaOrigem->origem === self::ORIGEM_MANUAL
                    && (int) $presencaOrigem->unidade_treino_id === $filialAlunoId
                ) {
                    // Se o professor já tinha marcado OK manualmente na unidade do aluno,
                    // acrescenta a observação de que naquele dia o aluno treinou em outra unidade.
                    $presencaOrigem->update([
                        'unidade_treino_id' => $filialListaId,
                        'observacao' => $observacaoOrigem,
                    ]);
                }
            }

            return $this->resultadoCheckin($lista, $aluno, false, $cruzada, $nomeLista);
        });
    }

    /**
     * Confirma a presença pelo QR Code fixo da unidade. A presença entra na lista de hoje
     * da unidade (criando automaticamente se ainda não existir) e, se o aluno for de outra
     * unidade, também na lista de hoje da unidade dele com observação.
     */
    public function registrarCheckinUnidade(Filial $filial, Aluno $aluno, User $user): array
    {
        return DB::transaction(function () use ($filial, $aluno, $user) {
            $filial = Filial::query()->lockForUpdate()->find($filial->id);
            if (!$filial) {
                return ['ok' => false, 'mensagem' => 'Unidade não encontrada.'];
            }

            if ($aluno->status !== 'ativo') {
                return [
                    'ok' => false,
                    'mensagem' => 'Sua matrícula está ' . $aluno->status
                        . '. Procure o professor para registrar sua presença manualmente.',
                ];
            }

            $aluno->loadMissing(['filial', 'horarioTreino']);
            $hoje = $this->hoje()->toDateString();
            $horarioId = $aluno->horario_treino_id ? (int) $aluno->horario_treino_id : null;

            $lista = $this->obterListaParaCheckinUnidade((int) $filial->id, $hoje, $horarioId);

            if ($lista->estaFechada()) {
                return [
                    'ok' => false,
                    'mensagem' => 'A lista de presença de hoje desta unidade está fechada. Procure o professor.',
                ];
            }

            return $this->registrarCheckin($lista, $aluno, $user);
        });
    }

    /**
     * Marca presenças automaticamente a partir de rostos reconhecidos em uma foto do treino.
     * Ignora alunos inativos, de outra unidade, sem consentimento/cadastro facial,
     * já presentes ou com lista fechada.
     */
    public function marcarPresencasPorFoto(GaleriaFoto $foto, array $matches, User $professor): array
    {
        $resultado = ['marcados' => [], 'ignorados' => 0, 'listas_fechadas' => 0];
        $dataYmd = optional($foto->data)->toDateString();
        if (!$dataYmd) {
            return $resultado;
        }

        return DB::transaction(function () use ($foto, $matches, $professor, $dataYmd) {
            $resultado = ['marcados' => [], 'ignorados' => 0, 'listas_fechadas' => 0];
            $vistos = [];

            foreach ($matches as $match) {
                if (!is_array($match)) {
                    continue;
                }
                $alunoId = (int) ($match['aluno_id'] ?? 0);
                if ($alunoId <= 0 || isset($vistos[$alunoId])) {
                    continue;
                }
                $vistos[$alunoId] = true;

                $aluno = Aluno::query()
                    ->withoutGlobalScope(FilterByFilialScope::class)
                    ->with(['filial', 'horarioTreino'])
                    ->find($alunoId);

                if (!$aluno || $aluno->status !== 'ativo' || (int) $aluno->filial_id !== (int) $foto->filial_id) {
                    $resultado['ignorados']++;
                    continue;
                }

                $faceAtiva = AlunoFace::query()
                    ->where('aluno_id', $aluno->id)
                    ->where('ativo', true)
                    ->whereNotNull('consentimento_aceito_em')
                    ->exists();
                if (!$faceAtiva) {
                    $resultado['ignorados']++;
                    continue;
                }

                $lista = $this->obterListaParaCheckinUnidade(
                    (int) $foto->filial_id,
                    $dataYmd,
                    $aluno->horario_treino_id ? (int) $aluno->horario_treino_id : null
                );
                if ($lista->estaFechada()) {
                    $resultado['listas_fechadas']++;
                    continue;
                }

                $existe = Presenca::query()
                    ->where('lista_presenca_id', $lista->id)
                    ->where('aluno_id', $aluno->id)
                    ->exists();
                if ($existe) {
                    $resultado['ignorados']++;
                    continue;
                }

                $distancia = isset($match['distancia']) && is_numeric($match['distancia'])
                    ? max(0, min(2, (float) $match['distancia']))
                    : null;

                Presenca::query()->create([
                    'lista_presenca_id' => $lista->id,
                    'aluno_id' => $aluno->id,
                    'filial_aluno_id' => $aluno->filial_id,
                    'unidade_treino_id' => $foto->filial_id,
                    'origem' => 'facial',
                    'registrado_por_user_id' => $professor->id,
                    'galeria_foto_id' => $foto->id,
                    'reconhecimento_distancia' => $distancia !== null ? round($distancia, 4) : null,
                    'registrado_em' => now(),
                    'observacao' => 'Presença reconhecida automaticamente em foto do treino.',
                ]);
                $resultado['marcados'][] = $aluno->nome;
            }

            return $resultado;
        });
    }

    private function resultadoCheckin(ListaPresenca $lista, Aluno $aluno, bool $jaConfirmada, bool $cruzada, string $nomeLista): array
    {
        $nomeUnidadeAluno = $aluno->filial?->nome ?? 'sua unidade';

        if ($jaConfirmada) {
            $mensagem = 'Sua presença já estava confirmada na lista da unidade ' . $nomeLista . '.';
        } elseif ($cruzada) {
            $mensagem = 'Presença confirmada na unidade ' . $nomeLista
                . '! Ela também foi registrada na sua lista da unidade ' . $nomeUnidadeAluno
                . ', com a observação de que você treinou na unidade ' . $nomeLista . '.';
        } else {
            $mensagem = 'Presença confirmada na unidade ' . $nomeLista . '!';
        }

        return [
            'ok' => true,
            'ja_confirmada' => $jaConfirmada,
            'cruzada' => $cruzada,
            'mensagem' => $mensagem,
            'unidade_treino' => $nomeLista,
        ];
    }

    /**
     * Marca/desmarca presença manualmente (botão OK do professor).
     */
    public function toggleManual(ListaPresenca $lista, Aluno $aluno, User $autor): array
    {
        return DB::transaction(function () use ($lista, $aluno, $autor) {
            $lista = ListaPresenca::query()
                ->with('filial')
                ->lockForUpdate()
                ->find($lista->id);

            if (!$lista) {
                return ['ok' => false, 'mensagem' => 'Lista de presença não encontrada.'];
            }

            if ($lista->estaFechada()) {
                return ['ok' => false, 'mensagem' => 'A lista está fechada. Reabra a lista para alterar presenças.'];
            }

            $existente = Presenca::query()
                ->where('lista_presenca_id', $lista->id)
                ->where('aluno_id', $aluno->id)
                ->first();

            if ($existente) {
                $existente->delete();

                return [
                    'ok' => true,
                    'acao' => 'desmarcada',
                    'mensagem' => 'Presença de ' . $aluno->nome . ' desmarcada.',
                ];
            }

            if ((int) $aluno->filial_id !== (int) $lista->filial_id) {
                return [
                    'ok' => false,
                    'mensagem' => 'Só é possível marcar manualmente alunos da unidade desta lista.',
                ];
            }

            Presenca::query()->create([
                'lista_presenca_id' => $lista->id,
                'aluno_id' => $aluno->id,
                'filial_aluno_id' => $aluno->filial_id,
                'unidade_treino_id' => $lista->filial_id,
                'origem' => self::ORIGEM_MANUAL,
                'registrado_por_user_id' => $autor->id,
                'registrado_em' => now(),
                'observacao' => null,
            ]);

            return [
                'ok' => true,
                'acao' => 'marcada',
                'mensagem' => 'Presença de ' . $aluno->nome . ' marcada como OK.',
            ];
        });
    }

    /**
     * Histórico de presenças do aluno, agrupando o registro local e o registro
     * espelhado na unidade de origem (check-in em outra unidade).
     */
    public function historicoAluno(Aluno $aluno, int $limit = 20, bool $apenasHoje = false): Collection
    {
        $query = Presenca::query()
            ->with(['listaPresenca.filial', 'listaPresenca.horarioTreino', 'unidadeTreino', 'registradoPor'])
            ->where('aluno_id', $aluno->id)
            ->orderByDesc('registrado_em')
            ->orderByDesc('id');

        if ($apenasHoje) {
            [$inicio, $fim] = $this->intervaloDoDiaUtc($this->hoje());
            $query->whereBetween('registrado_em', [$inicio, $fim]);
        }

        $presencas = $query->limit($apenasHoje ? 50 : max($limit * 4, 100))->get();

        $agrupadas = [];
        foreach ($presencas as $presenca) {
            $chave = ($presenca->registrado_em?->format('Y-m-d H:i:s') ?? 'sem-data')
                . '|' . ($presenca->unidade_treino_id ?? 0);

            if (!isset($agrupadas[$chave])) {
                $agrupadas[$chave] = $presenca;
                continue;
            }

            $atual = $agrupadas[$chave];
            $atualEhListaLocal = (int) $atual->listaPresenca?->filial_id === (int) $atual->unidade_treino_id;
            $novoEhListaLocal = (int) $presenca->listaPresenca?->filial_id === (int) $presenca->unidade_treino_id;

            if (!$atualEhListaLocal && $novoEhListaLocal) {
                $agrupadas[$chave] = $presenca;
            }
        }

        return collect(array_values($agrupadas))
            ->take($limit)
            ->map(function (Presenca $presenca) use ($aluno) {
                $filialAlunoId = $presenca->filial_aluno_id ?? $aluno->filial_id;
                $unidadeTreinoId = $presenca->unidade_treino_id ?? $presenca->listaPresenca?->filial_id;
                $outraUnidade = $filialAlunoId && $unidadeTreinoId
                    && (int) $filialAlunoId !== (int) $unidadeTreinoId;

                $nomeUnidadeTreino = $presenca->unidadeTreino?->nome
                    ?? $presenca->listaPresenca?->filial?->nome
                    ?? '-';

                return [
                    'id' => $presenca->id,
                    'lista_id' => $presenca->lista_presenca_id,
                    'data' => $presenca->listaPresenca?->data ?? $presenca->registrado_em,
                    'registrado_em' => $presenca->registrado_em,
                    'hora' => $this->formatarHoraLocal($presenca->registrado_em),
                    'unidade_treino' => $nomeUnidadeTreino,
                    'unidade_lista' => $presenca->listaPresenca?->filial?->nome ?? '-',
                    'horario' => $presenca->listaPresenca?->horarioTreino?->descricao ?: 'Todos os horários',
                    'origem' => $presenca->origem,
                    'registrado_por' => $presenca->registradoPor?->name,
                    'outra_unidade' => $outraUnidade,
                    'observacao' => $outraUnidade
                        ? 'Treinou na unidade ' . $nomeUnidadeTreino . ' (fora da unidade de cadastro).'
                        : $presenca->observacao,
                ];
            })
            ->values();
    }

}
