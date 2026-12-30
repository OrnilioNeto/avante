<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Filial;
use App\Models\GraduacaoAluno;
use App\Models\MensalidadePagamento;
use App\Models\Modalidade;
use App\Models\HorarioTreino;
use App\Models\GraduacaoParametro;
use App\Models\User;
use App\Support\GraduacaoFaixas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class AlunoController extends Controller
{
    public function index()
    {
        $this->ensureStaff();
        // Global Scope will filter by filial for professors
        $alunos = Aluno::with(['filial', 'horarioTreino'])->get();
        return view('alunos.index', compact('alunos'));
    }

    public function show(Aluno $aluno)
    {
        $user = Auth::user();
        if ($user?->isAluno() && !$this->userPodeAcessarAluno($user, $aluno)) {
            abort(403);
        }

        $aluno->load(['filial', 'horarioTreino', 'graduacoes.usuario', 'mensalidades.usuario', 'grausEspeciais.criterio', 'grausEspeciais.usuario']);

        $monthsToNext = $this->monthsToNextGraduation($aluno->faixa, $aluno->grau);
        $baseDate = $aluno->data_ultima_graduacao ?? $aluno->data_inicio;
        $proximaGraduacao = $baseDate ? Carbon::parse($baseDate)->copy()->addMonths($monthsToNext) : null;
        $mensalidadeStatus = $aluno->mensalidadeResumo();
        $alunoUser = $this->findAlunoUser($aluno);
        $professoresUnidade = $this->professoresDaUnidade($aluno);
        $criteriosEspeciais = \App\Models\GrauEspecialCriterio::orderBy('ordem')->orderBy('nome')->get();
        $grausEspeciais = $aluno->grausEspeciais;
        $grausEspeciaisPorCriterio = $grausEspeciais->keyBy('criterio_id');
        $criteriosDisponiveis = $criteriosEspeciais->where('ativo', true)->filter(function ($criterio) use ($grausEspeciaisPorCriterio) {
            return !$grausEspeciaisPorCriterio->has($criterio->id);
        })->values();
        $elegivelGraduacaoEspecial = $aluno->elegivelGraduacaoEspecial();
        $listrasEspeciais = $grausEspeciais
            ->sortBy(function ($grau) {
                return sprintf('%05d-%05d', optional($grau->criterio)->ordem ?? 999, $grau->id);
            })
            ->pluck('cor')
            ->take(6)
            ->values();

        $presencaService = app(\App\Support\PresencaService::class);
        $alunoViewOnly = (bool) $user?->isAluno();
        $presencaHoje = collect();
        $presencaHistorico = $presencaService->historicoAluno($aluno, $alunoViewOnly ? 15 : 20);
        $presencasParcialHtml = null;
        $presencaChave = null;

        $hojeGaleria = $presencaService->hoje()->toDateString();
        $galeriaFotos = $aluno->filial_id
            ? \App\Models\GaleriaFoto::query()
                ->with(['filial', 'enviadoPor'])
                ->where('filial_id', $aluno->filial_id)
                ->orderByDesc('data')
                ->orderByDesc('id')
                ->limit(80)
                ->get()
            : collect();

        $alunoFace = $aluno->alunoFace()->first();

        if ($alunoViewOnly) {
            $presencaHoje = $presencaService->historicoAluno($aluno, 5, true);
            $presencasParcialHtml = view('alunos.partials.presencas-aluno', [
                'presencaHoje' => $presencaHoje,
                'presencaHistorico' => $presencaHistorico,
            ])->render();
            $presencaChave = md5($presencasParcialHtml);
        }

        return view('alunos.show', compact(
            'aluno',
            'proximaGraduacao',
            'monthsToNext',
            'mensalidadeStatus',
            'alunoUser',
            'professoresUnidade',
            'criteriosEspeciais',
            'grausEspeciais',
            'grausEspeciaisPorCriterio',
            'criteriosDisponiveis',
            'elegivelGraduacaoEspecial',
            'listrasEspeciais',
            'presencaHoje',
            'presencaHistorico',
            'presencasParcialHtml',
            'presencaChave',
            'alunoViewOnly',
            'galeriaFotos',
            'hojeGaleria',
            'alunoFace'
        ));
    }

    private function professoresDaUnidade(Aluno $aluno)
    {
        if (!$aluno->filial_id) {
            return collect();
        }

        return User::where('role', 'professor')
            ->where(function ($query) use ($aluno) {
                $query->where('filial_id', $aluno->filial_id)
                    ->orWhereHas('filiaisResponsaveis', function ($q) use ($aluno) {
                        $q->where('filial_id', $aluno->filial_id);
                    });
            })
            ->orderBy('name')
            ->get();
    }

    public function updatePassword(Request $request, Aluno $aluno)
    {
        $user = Auth::user();

        if (!$user || (!$user->isAdmin() && !$user->isProfessor())) {
            abort(403);
        }

        if ($user->isProfessor() && (int) $user->filial_id !== (int) $aluno->filial_id) {
            abort(403);
        }

        $data = $request->validate([
            'password' => 'required|string|min:6|confirmed',
        ], [
            'password.required' => 'Informe a nova senha do aluno.',
            'password.min' => 'A senha deve ter pelo menos 6 caracteres.',
            'password.confirmed' => 'A confirmação da senha não confere.',
        ]);

        $alunoUser = $this->findAlunoUser($aluno);
        $loginCpf = $aluno->cpf ?: $aluno->responsavel_cpf;
        $loginCpf = $loginCpf ? preg_replace('/\D+/', '', $loginCpf) : null;
        $email = $aluno->email ?: ($loginCpf ? $loginCpf . '@aluno.local' : null);

        if (!$alunoUser) {
            if (!$email) {
                return back()->withErrors(['password' => 'O aluno não possui CPF nem e-mail cadastrado para criar o acesso.']);
            }

            $emailEmUso = User::where('email', $email)->exists();
            if ($emailEmUso) {
                return back()->withErrors(['password' => 'Já existe outro usuário com o e-mail deste aluno. Não foi possível criar o acesso.']);
            }

            User::create([
                'name' => $aluno->nome,
                'email' => $email,
                'cpf' => $loginCpf,
                'data_nascimento' => $aluno->data_nascimento,
                'telefone' => $aluno->telefone,
                'faixa' => $aluno->faixa,
                'grau' => $aluno->grau,
                'password' => $data['password'],
                'role' => 'aluno',
                'filial_id' => $aluno->filial_id,
            ]);

            return back()->with('success', 'Conta de acesso do aluno criada e senha definida com sucesso.');
        }

        $alunoUser->update(['password' => $data['password']]);

        return back()->with('success', 'Senha do aluno alterada com sucesso.');
    }

    private function userPodeAcessarAluno(User $user, Aluno $aluno): bool
    {
        if (!$user->isAluno()) {
            return true;
        }

        if (!empty($user->email) && !empty($aluno->email) && mb_strtolower($user->email) === mb_strtolower($aluno->email)) {
            return true;
        }

        $cpfUsuario = preg_replace('/\D+/', '', (string) $user->cpf);
        if ($cpfUsuario === '') {
            return false;
        }

        foreach ([$aluno->cpf, $aluno->responsavel_cpf] as $cpf) {
            $cpfAluno = preg_replace('/\D+/', '', (string) $cpf);
            if ($cpfAluno !== '' && $cpfAluno === $cpfUsuario) {
                return true;
            }
        }

        return false;
    }

    private function findAlunoUser(Aluno $aluno): ?User
    {
        $cpfAluno = $aluno->cpf ? preg_replace('/\D+/', '', $aluno->cpf) : null;

        if (!empty($cpfAluno)) {
            $user = User::where('role', 'aluno')->whereRaw("REPLACE(REPLACE(REPLACE(REPLACE(cpf, '.', ''), '-', ''), '/', ''), ' ', '') = ?", [$cpfAluno])->first();
            if ($user) {
                return $user;
            }
        }

        if (!empty($aluno->email)) {
            $user = User::where('role', 'aluno')->where('email', $aluno->email)->first();
            if ($user) {
                return $user;
            }
        }

        $cpfResponsavel = $aluno->responsavel_cpf ? preg_replace('/\D+/', '', $aluno->responsavel_cpf) : null;
        if (!empty($cpfResponsavel)) {
            return User::where('role', 'aluno')->whereRaw("REPLACE(REPLACE(REPLACE(REPLACE(cpf, '.', ''), '-', ''), '/', ''), ' ', '') = ?", [$cpfResponsavel])->first();
        }

        return null;
    }

    public function storeGraduacao(Request $request, Aluno $aluno)
    {
        $user = Auth::user();

        if (!$user || (!$user->isAdmin() && !$user->isProfessor())) {
            abort(403);
        }

        $request->merge([
            'faixa_nova' => GraduacaoFaixas::normalizar($request->input('faixa_nova')) ?? $request->input('faixa_nova'),
        ]);

        $data = $request->validate([
            'faixa_nova' => ['required', 'string', 'max:50', Rule::in(GraduacaoFaixas::valores())],
            'grau_novo' => 'required|integer|min:0|max:20',
            'graduado_em' => 'required|date',
            'observacao' => 'nullable|string|max:2000',
        ]);

        DB::transaction(function () use ($aluno, $user, $data) {
            GraduacaoAluno::create([
                'aluno_id' => $aluno->id,
                'user_id' => $user->id,
                'faixa_anterior' => $aluno->faixa,
                'grau_anterior' => $aluno->grau,
                'faixa_nova' => $data['faixa_nova'],
                'grau_novo' => $data['grau_novo'],
                'graduado_em' => $data['graduado_em'],
                'observacao' => $data['observacao'] ?? null,
            ]);

            $aluno->update([
                'faixa' => GraduacaoFaixas::normalizar($data['faixa_nova']) ?? strtolower(trim($data['faixa_nova'])),
                'grau' => $data['grau_novo'],
                'data_ultima_graduacao' => $data['graduado_em'],
            ]);
        });

        return redirect()->route('alunos.show', $aluno)->with('success', 'Graduação registrada com sucesso.');
    }

    public function storeMensalidade(Request $request, Aluno $aluno)
    {
        $user = Auth::user();

        if (!$user || (!$user->isAdmin() && !$user->isProfessor())) {
            abort(403);
        }

        $data = $request->validate([
            'referencia_mes' => 'required|date_format:Y-m',
            'pago_em' => 'required|date',
            'valor' => 'nullable|numeric|min:0',
            'observacao' => 'nullable|string|max:2000',
        ]);

        $reference = Carbon::createFromFormat('Y-m', $data['referencia_mes'])->startOfMonth();
        $dueDay = min((int) $aluno->dia_mensalidade, $reference->daysInMonth);
        $vencimento = Carbon::create($reference->year, $reference->month, $dueDay)->startOfDay();

        DB::transaction(function () use ($aluno, $user, $data, $reference, $vencimento) {
            MensalidadePagamento::updateOrCreate(
                [
                    'aluno_id' => $aluno->id,
                    'referencia_mes' => $reference->toDateString(),
                ],
                [
                    'user_id' => $user->id,
                    'vencimento_em' => $vencimento->toDateString(),
                    'pago_em' => $data['pago_em'],
                    'valor' => $data['valor'] ?? $aluno->valor_mensalidade,
                    'observacao' => $data['observacao'] ?? null,
                ]
            );
        });

        return redirect()->route('alunos.show', $aluno)->with('success', 'Pagamento registrado com sucesso.');
    }

    public function create()
    {
        $this->ensureStaff();
        $filiais = Filial::orderBy('nome')->get();
        $modalidades = Modalidade::where('ativo', true)->orderBy('nome')->get();
        $horarios = HorarioTreino::where('ativo', true)->orderBy('descricao')->get();

        return view('alunos.create', compact('filiais', 'modalidades', 'horarios'));
    }

    public function store(Request $request)
    {
        $this->ensureStaff();
        $data = $this->validateAluno($request);

        if (Auth::user()?->isProfessor()) {
            $data['filial_id'] = Auth::user()->filial_id;
        }

        Aluno::create($data);
        return redirect()->route('alunos.index');
    }

    public function edit(Aluno $aluno)
    {
        $this->ensureStaff();
        $filiais = Filial::orderBy('nome')->get();
        $modalidades = Modalidade::where('ativo', true)->orderBy('nome')->get();
        $horarios = HorarioTreino::where('ativo', true)->orderBy('descricao')->get();

        return view('alunos.edit', compact('aluno', 'filiais', 'modalidades', 'horarios'));
    }

    public function update(Request $request, Aluno $aluno)
    {
        $this->ensureStaff();
        $request->merge([
            'faixa' => GraduacaoFaixas::normalizar($request->input('faixa')) ?? $request->input('faixa'),
        ]);
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'data_nascimento' => 'required|date',
            'telefone' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'data_inicio' => 'required|date',
            'modalidades' => 'required|array|min:1',
            'modalidades.*' => 'string|max:100',
            'faixa' => ['required', 'string', 'max:50', Rule::in(GraduacaoFaixas::valores())],
            'grau' => 'required|integer|min:0|max:20',
            'dia_mensalidade' => 'required|integer|min:1|max:31',
            'valor_mensalidade' => 'required|numeric|min:0',
            'data_ultima_graduacao' => 'nullable|date',
            'horario_treino_id' => 'required|exists:horario_treinos,id',
            'tem_responsavel' => 'nullable|boolean',
            'responsavel_nome' => 'nullable|string|max:255',
            'responsavel_cpf' => 'nullable|string|max:20',
            'responsavel_telefone' => 'nullable|string|max:50',
            'responsavel_telefone2' => 'nullable|string|max:50',
            'status' => 'required|in:ativo,inativo,pausado',
            'filial_id' => 'nullable|exists:filials,id',
        ]);

        // CPF is locked after creation. Preserve the original value on update.
        $data['cpf'] = $aluno->cpf;

        $data['tem_responsavel'] = $request->boolean('tem_responsavel');

        if (!$data['tem_responsavel']) {
            $data['responsavel_nome'] = null;
            $data['responsavel_cpf'] = null;
            $data['responsavel_telefone'] = null;
            $data['responsavel_telefone2'] = null;
        }

        if (Auth::user()?->isProfessor()) {
            $data['filial_id'] = Auth::user()->filial_id;
        }

        $aluno->update($data);
        return redirect()->route('alunos.index');
    }

    public function toggleStatus(Aluno $aluno): \Illuminate\Http\RedirectResponse
    {
        $user = Auth::user();

        if (!$user || (!$user->isAdmin() && !$user->isProfessor())) {
            abort(403);
        }

        $novoStatus = $aluno->status === 'ativo' ? 'inativo' : 'ativo';
        $aluno->update(['status' => $novoStatus]);

        return back()->with(
            'success',
            $novoStatus === 'ativo'
                ? 'Aluno reativado com sucesso.'
                : 'Aluno desativado com sucesso.'
        );
    }

    public function destroy(Aluno $aluno)
    {
        $this->ensureStaff();
        $aluno->delete();
        return redirect()->route('alunos.index');
    }

    private function ensureStaff(): void
    {
        $user = Auth::user();
        if (!$user || (!$user->isAdmin() && !$user->isProfessor())) {
            abort(403);
        }
    }

    private function validateAluno(Request $request): array
    {
        $request->merge([
            'faixa' => GraduacaoFaixas::normalizar($request->input('faixa')) ?? $request->input('faixa'),
        ]);
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'data_nascimento' => 'required|date',
            'telefone' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'cpf' => 'nullable|string|max:20|unique:alunos,cpf',
            'data_inicio' => 'required|date',
            'modalidades' => 'required|array|min:1',
            'modalidades.*' => 'string|max:100',
            'faixa' => ['required', 'string', 'max:50', Rule::in(GraduacaoFaixas::valores())],
            'grau' => 'required|integer|min:0|max:20',
            'dia_mensalidade' => 'required|integer|min:1|max:31',
            'valor_mensalidade' => 'required|numeric|min:0',
            'data_ultima_graduacao' => 'nullable|date',
            'horario_treino_id' => 'required|exists:horario_treinos,id',
            'tem_responsavel' => 'nullable|boolean',
            'responsavel_nome' => 'nullable|string|max:255',
            'responsavel_cpf' => 'nullable|string|max:20',
            'responsavel_telefone' => 'nullable|string|max:50',
            'responsavel_telefone2' => 'nullable|string|max:50',
            'status' => 'required|in:ativo,inativo,pausado',
            'filial_id' => 'nullable|exists:filials,id',
        ]);

        $data['tem_responsavel'] = $request->boolean('tem_responsavel');

        if (!$data['tem_responsavel']) {
            $data['responsavel_nome'] = null;
            $data['responsavel_cpf'] = null;
            $data['responsavel_telefone'] = null;
            $data['responsavel_telefone2'] = null;
        }

        return $data;
    }

    private function monthsToNextGraduation(?string $faixa, ?int $grau): int
    {
        if (empty($faixa)) {
            return 6;
        }

        $param = GraduacaoParametro::where('faixa', GraduacaoFaixas::normalizar($faixa) ?? strtolower(trim((string) $faixa)))
            ->where('grau', $grau ?? 0)
            ->where('ativo', true)
            ->first();

        return $param?->meses_para_proxima_graduacao ?? 6;
    }

}
