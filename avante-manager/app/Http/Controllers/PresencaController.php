<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\HorarioTreino;
use App\Models\ListaPresenca;
use App\Models\Scopes\FilterByFilialScope;
use App\Models\User;
use App\Support\PresencaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PresencaController extends Controller
{
    public function __construct(private PresencaService $presencaService)
    {
    }

    public function index(Request $request)
    {
        $user = $this->usuarioStaff();
        $filiais = $this->presencaService->filiaisPermitidas($user);
        $horarios = HorarioTreino::query()->where('ativo', true)->orderBy('descricao')->get();

        $query = ListaPresenca::query()
            ->with(['filial', 'horarioTreino', 'criadaPor'])
            ->withCount('presencas');

        if (!$user->isAdmin()) {
            $ids = $filiais->pluck('id')->all();
            if (empty($ids)) {
                $query->whereRaw('1 = 0');
            } else {
                $query->whereIn('filial_id', $ids);
            }
        }

        if ($request->filled('filial_id')) {
            $filialFiltro = (int) $request->input('filial_id');
            if ($this->presencaService->podeGerenciarFilial($user, $filialFiltro)) {
                $query->where('filial_id', $filialFiltro);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($request->filled('data')) {
            $query->whereDate('data', (string) $request->input('data'));
        }

        if ($request->input('status') === 'aberta') {
            $query->whereNull('fechada_em');
        } elseif ($request->input('status') === 'fechada') {
            $query->whereNotNull('fechada_em');
        }

        $listas = $query->orderByDesc('data')->orderByDesc('id')->limit(100)->get();

        return view('presencas.index', [
            'filiais' => $filiais,
            'horarios' => $horarios,
            'listas' => $listas,
            'hoje' => $this->presencaService->hoje(),
        ]);
    }

    public function store(Request $request)
    {
        $user = $this->usuarioStaff();

        $data = $request->validate([
            'filial_id' => ['required', 'integer', Rule::exists('filials', 'id')],
            'data' => ['required', 'date_format:Y-m-d'],
            'horario_treino_id' => ['nullable', 'integer', Rule::exists('horario_treinos', 'id')],
        ], [
            'filial_id.required' => 'Selecione a unidade.',
            'data.required' => 'Informe a data da lista.',
            'data.date_format' => 'Informe uma data válida.',
        ]);

        $filialId = (int) $data['filial_id'];
        if (!$this->presencaService->podeGerenciarFilial($user, $filialId)) {
            abort(403, 'Você não tem acesso a esta unidade.');
        }

        $horarioId = !empty($data['horario_treino_id']) ? (int) $data['horario_treino_id'] : null;

        $lista = $this->presencaService->obterOuCriarLista(
            $filialId,
            $data['data'],
            $horarioId,
            $user->id,
            false
        );

        $mensagem = $lista->wasRecentlyCreated
            ? 'Lista de presença criada e QR Code gerado.'
            : 'Já existia uma lista para esta unidade, data e horário. Ela foi aberta.';

        return redirect()->route('presencas.show', $lista)->with('success', $mensagem);
    }

    public function show(ListaPresenca $lista)
    {
        $user = $this->usuarioStaff();
        $this->garantirAcessoLista($user, $lista);

        $lista->load(['filial', 'horarioTreino', 'criadaPor', 'fechadaPor']);

        $linhas = $this->presencaService->montarLinhasLista($lista);
        $resumo = $this->presencaService->resumoLista($lista);
        $urlQr = $this->presencaService->urlQr($lista);
        $qrDataUri = $this->presencaService->qrDataUri($lista);
        $listaDeHoje = $this->presencaService->listaEhDeHoje($lista);
        $podeExibirQr = !$lista->estaFechada() && $listaDeHoje;

        return view('presencas.show', compact(
            'lista',
            'linhas',
            'resumo',
            'urlQr',
            'qrDataUri',
            'listaDeHoje',
            'podeExibirQr'
        ));
    }

    public function qr(ListaPresenca $lista)
    {
        $user = $this->usuarioStaff();
        $this->garantirAcessoLista($user, $lista);

        $lista->load(['filial', 'horarioTreino']);

        $resumo = $this->presencaService->resumoLista($lista);
        $urlQr = $this->presencaService->urlQr($lista);
        $qrDataUri = $this->presencaService->qrDataUri($lista);
        $listaDeHoje = $this->presencaService->listaEhDeHoje($lista);

        return view('presencas.qr', compact('lista', 'resumo', 'urlQr', 'qrDataUri', 'listaDeHoje'));
    }

    public function resumo(ListaPresenca $lista)
    {
        $user = $this->usuarioStaff();
        $this->garantirAcessoLista($user, $lista);

        $lista->load(['filial', 'horarioTreino']);
        $resumo = $this->presencaService->resumoLista($lista);
        $html = view('presencas.partials.ultimos', ['ultimos' => $resumo['ultimos']])->render();

        return response()->json([
            'esperados' => $resumo['esperados'],
            'presentes' => $resumo['presentes'],
            'confirmados_esperados' => $resumo['confirmados_esperados'],
            'faltantes' => $resumo['faltantes'],
            'visitantes' => $resumo['visitantes'],
            'fora_horario' => $resumo['fora_horario'],
            'fechada' => $lista->estaFechada(),
            'html' => $html,
        ]);
    }

    public function fechar(ListaPresenca $lista)
    {
        $user = $this->usuarioStaff();
        $this->garantirAcessoLista($user, $lista);

        if (!$lista->estaFechada()) {
            $lista->update([
                'fechada_em' => now(),
                'fechada_por_user_id' => $user->id,
            ]);
        }

        return back()->with('success', 'Lista fechada. O QR Code não aceitará novos check-ins.');
    }

    public function reabrir(ListaPresenca $lista)
    {
        $user = $this->usuarioStaff();
        $this->garantirAcessoLista($user, $lista);

        if ($lista->estaFechada()) {
            $lista->update([
                'fechada_em' => null,
                'fechada_por_user_id' => null,
            ]);
        }

        return back()->with('success', 'Lista reaberta.');
    }

    public function regenerarQr(ListaPresenca $lista)
    {
        $user = $this->usuarioStaff();
        $this->garantirAcessoLista($user, $lista);

        $lista->update(['token' => $this->presencaService->novoToken()]);

        return redirect()->route('presencas.show', $lista)
            ->with('success', 'Novo QR Code gerado. O QR anterior foi invalidado.');
    }

    public function toggleManual(Request $request, ListaPresenca $lista, string $alunoId)
    {
        $user = $this->usuarioStaff();
        $this->garantirAcessoLista($user, $lista);

        $aluno = Aluno::query()
            ->withoutGlobalScope(FilterByFilialScope::class)
            ->with('filial')
            ->find($alunoId);

        if (!$aluno) {
            abort(404);
        }

        $resultado = $this->presencaService->toggleManual($lista, $aluno, $user);

        if (empty($resultado['ok'])) {
            return back()->withErrors(['presenca' => $resultado['mensagem'] ?? 'Não foi possível alterar a presença.']);
        }

        return back()->with('success', $resultado['mensagem']);
    }

    /**
     * Endpoint JSON usado pela página do aluno para atualizar a presença em tempo real.
     */
    public function minhaPresenca()
    {
        $user = Auth::user();
        if (!$user || !$user->isAluno()) {
            abort(403);
        }

        $aluno = $user->alunoVinculado();
        if (!$aluno) {
            abort(404);
        }

        $presencaHoje = $this->presencaService->historicoAluno($aluno, 5, true);
        $presencaHistorico = $this->presencaService->historicoAluno($aluno, 15);
        $html = view('alunos.partials.presencas-aluno', [
            'presencaHoje' => $presencaHoje,
            'presencaHistorico' => $presencaHistorico,
        ])->render();

        return response()->json([
            'html' => $html,
            'chave' => md5($html),
            'tem_presenca_hoje' => $presencaHoje->isNotEmpty(),
        ]);
    }

    private function usuarioStaff(): User
    {
        $user = Auth::user();
        if (!$user || (!$user->isAdmin() && !$user->isProfessor())) {
            abort(403, 'Apenas administradores e professores podem gerenciar listas de presença.');
        }

        return $user;
    }

    private function garantirAcessoLista(User $user, ListaPresenca $lista): void
    {
        if (!$this->presencaService->podeGerenciarFilial($user, (int) $lista->filial_id)) {
            abort(403, 'Você não tem acesso à lista desta unidade.');
        }
    }
}
