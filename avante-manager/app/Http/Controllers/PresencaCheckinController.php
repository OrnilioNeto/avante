<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Filial;
use App\Models\ListaPresenca;
use App\Models\Presenca;
use App\Support\PresencaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PresencaCheckinController extends Controller
{
    public function __construct(private PresencaService $presencaService)
    {
    }

    /**
     * Página aberta após o aluno escanear o QR Code fixo da unidade
     * (ou um QR antigo por lista, mantido por compatibilidade).
     */
    public function show(Request $request, string $token)
    {
        $contexto = $this->resolverToken($token);
        if (!$contexto) {
            return response()->view('presencas.qr-invalido', [
                'motivo' => 'QR Code inválido ou substituído por um novo.',
            ], 404);
        }

        $user = Auth::user();

        if (!$user->isAluno()) {
            $filial = $contexto['tipo'] === 'unidade' ? $contexto['filial'] : $contexto['lista']->filial;
            $podeGerenciar = $user->isAdmin()
                || ($user->isProfessor() && $this->presencaService->podeGerenciarFilial($user, (int) $filial->id));

            return view('presencas.checkin', $this->dadosView(
                $contexto,
                $token,
                $user,
                null,
                null,
                false,
                null,
                $podeGerenciar
            ));
        }

        $aluno = $user->alunoVinculado();
        if (!$aluno) {
            return view('presencas.checkin', $this->dadosView(
                $contexto,
                $token,
                $user,
                null,
                null,
                false,
                'Não encontramos um cadastro de aluno vinculado à sua conta. Procure o professor da sua unidade.',
                false
            ));
        }

        $aluno->loadMissing(['filial', 'horarioTreino']);

        if ($contexto['tipo'] === 'unidade') {
            $filial = $contexto['filial'];
            $hoje = $this->presencaService->hoje();

            $lista = $this->presencaService->localizarListaParaCheckinUnidade(
                (int) $filial->id,
                $hoje->toDateString(),
                $aluno->horario_treino_id ? (int) $aluno->horario_treino_id : null
            );

            $existente = $lista
                ? Presenca::query()
                    ->where('lista_presenca_id', $lista->id)
                    ->where('aluno_id', $aluno->id)
                    ->first()
                : null;

            $erro = null;
            if (!$existente) {
                if ($aluno->status !== 'ativo') {
                    $erro = 'Sua matrícula está ' . $aluno->status
                        . '. Procure o professor para registrar sua presença manualmente.';
                } elseif ($lista && $lista->estaFechada()) {
                    $erro = 'A lista de presença de hoje desta unidade está fechada. Procure o professor.';
                } else {
                    $erro = session('presenca_erro');
                }
            }

            $cruzada = (int) $aluno->filial_id !== (int) $filial->id;

            return view('presencas.checkin', $this->dadosView(
                $contexto,
                $token,
                $user,
                $aluno,
                $existente,
                $cruzada,
                $erro,
                false,
                $lista
            ));
        }

        // Compatibilidade com QR por lista (token salvo em listas_presenca.token)
        $lista = $contexto['lista'];
        $existente = Presenca::query()
            ->where('lista_presenca_id', $lista->id)
            ->where('aluno_id', $aluno->id)
            ->first();

        $erro = null;
        if (!$existente) {
            $erro = $this->presencaService->motivoBloqueioCheckin($lista, $aluno)
                ?? session('presenca_erro');
        }

        $cruzada = (int) $aluno->filial_id !== (int) $lista->filial_id;

        return view('presencas.checkin', $this->dadosView(
            $contexto,
            $token,
            $user,
            $aluno,
            $existente,
            $cruzada,
            $erro,
            false
        ));
    }

    /**
     * Confirma a presença após o clique do aluno no botão de confirmação.
     */
    public function confirmar(Request $request, string $token)
    {
        $contexto = $this->resolverToken($token);
        if (!$contexto) {
            return response()->view('presencas.qr-invalido', [
                'motivo' => 'QR Code inválido ou substituído por um novo.',
            ], 404);
        }

        $user = Auth::user();
        if (!$user->isAluno()) {
            return redirect()->route('presencas.qr', ['token' => $token]);
        }

        $aluno = $user->alunoVinculado();
        if (!$aluno) {
            return redirect()->route('presencas.qr', ['token' => $token]);
        }

        $resultado = $contexto['tipo'] === 'unidade'
            ? $this->presencaService->registrarCheckinUnidade($contexto['filial'], $aluno, $user)
            : $this->presencaService->registrarCheckin($contexto['lista'], $aluno, $user);

        if (empty($resultado['ok'])) {
            return redirect()->route('presencas.qr', ['token' => $token])
                ->with('presenca_erro', $resultado['mensagem'] ?? 'Não foi possível confirmar a presença.');
        }

        return redirect()
            ->to(route('alunos.show', $aluno) . '#presencas')
            ->with('presenca_sucesso', $resultado['mensagem']);
    }

    /**
     * @return array{tipo: string, filial?: Filial, lista?: ListaPresenca}|null
     */
    private function resolverToken(string $token): ?array
    {
        $filial = Filial::query()->where('qr_token', $token)->first();
        if ($filial) {
            return ['tipo' => 'unidade', 'filial' => $filial];
        }

        $lista = ListaPresenca::query()
            ->with(['filial', 'horarioTreino'])
            ->where('token', $token)
            ->first();

        if ($lista) {
            return ['tipo' => 'lista', 'lista' => $lista];
        }

        return null;
    }

    private function dadosView(
        array $contexto,
        string $token,
        $user,
        ?Aluno $aluno,
        ?Presenca $existente,
        bool $cruzada,
        ?string $erro,
        bool $podeGerenciar,
        ?ListaPresenca $listaAlvo = null
    ): array {
        if ($contexto['tipo'] === 'unidade') {
            $filial = $contexto['filial'];
            $lista = $listaAlvo;
            $filialCtx = $filial;
            $unidadeNome = $filial->nome;
            $dataLabel = 'Hoje • ' . $this->presencaService->hoje()->format('d/m/Y');
            $horarioLabel = $aluno?->horarioTreino?->descricao;
        } else {
            $lista = $contexto['lista'];
            $filialCtx = $lista->filial;
            $unidadeNome = $lista->filial?->nome ?: 'Academia';
            $dataLabel = optional($lista->data)->format('d/m/Y') ?: '-';
            $horarioLabel = $lista->horarioTreino?->descricao ?: 'Todos os horários';
        }

        return [
            'tipo' => $contexto['tipo'],
            'token' => $token,
            'filial' => $filialCtx,
            'lista' => $lista,
            'aluno' => $aluno,
            'existente' => $existente,
            'cruzada' => $cruzada,
            'erro' => $erro,
            'staff' => $user && !$user->isAluno(),
            'podeGerenciar' => $podeGerenciar,
            'unidade_nome' => $unidadeNome,
            'data_label' => $dataLabel,
            'horario_label' => $horarioLabel,
        ];
    }
}
