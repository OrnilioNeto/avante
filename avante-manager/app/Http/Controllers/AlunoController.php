<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Filial;
use App\Models\GraduacaoAluno;
use App\Models\MensalidadePagamento;
use App\Models\Modalidade;
use App\Models\HorarioTreino;
use App\Models\GraduacaoParametro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AlunoController extends Controller
{
    public function index()
    {
        // Global Scope will filter by filial for professors
        $alunos = Aluno::with(['filial', 'horarioTreino'])->get();
        return view('alunos.index', compact('alunos'));
    }

    public function show(Aluno $aluno)
    {
        $aluno->load(['filial', 'horarioTreino', 'graduacoes.usuario', 'mensalidades.usuario']);

        $monthsToNext = $this->monthsToNextGraduation($aluno->faixa, $aluno->grau);
        $baseDate = $aluno->data_ultima_graduacao ?? $aluno->data_inicio;
        $proximaGraduacao = $baseDate ? Carbon::parse($baseDate)->copy()->addMonths($monthsToNext) : null;
        $mensalidadeStatus = $this->mensalidadeStatus((int) ($aluno->dia_mensalidade ?? 0));

        return view('alunos.show', compact('aluno', 'proximaGraduacao', 'monthsToNext', 'mensalidadeStatus'));
    }

    public function storeGraduacao(Request $request, Aluno $aluno)
    {
        $user = Auth::user();

        if (!$user || (!$user->isAdmin() && !$user->isProfessor())) {
            abort(403);
        }

        $data = $request->validate([
            'faixa_nova' => 'required|string|max:50',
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
                'faixa' => strtolower(trim($data['faixa_nova'])),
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
        $filiais = Filial::orderBy('nome')->get();
        $modalidades = Modalidade::where('ativo', true)->orderBy('nome')->get();
        $horarios = HorarioTreino::where('ativo', true)->orderBy('descricao')->get();

        return view('alunos.create', compact('filiais', 'modalidades', 'horarios'));
    }

    public function store(Request $request)
    {
        $data = $this->validateAluno($request);

        if (Auth::user()?->isProfessor()) {
            $data['filial_id'] = Auth::user()->filial_id;
        }

        Aluno::create($data);
        return redirect()->route('alunos.index');
    }

    public function edit(Aluno $aluno)
    {
        $filiais = Filial::orderBy('nome')->get();
        $modalidades = Modalidade::where('ativo', true)->orderBy('nome')->get();
        $horarios = HorarioTreino::where('ativo', true)->orderBy('descricao')->get();

        return view('alunos.edit', compact('aluno', 'filiais', 'modalidades', 'horarios'));
    }

    public function update(Request $request, Aluno $aluno)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'data_nascimento' => 'required|date',
            'telefone' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'data_inicio' => 'required|date',
            'modalidades' => 'required|array|min:1',
            'modalidades.*' => 'string|max:100',
            'faixa' => 'required|string|max:50',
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

    public function destroy(Aluno $aluno)
    {
        $aluno->delete();
        return redirect()->route('alunos.index');
    }

    private function validateAluno(Request $request): array
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'data_nascimento' => 'required|date',
            'telefone' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'cpf' => 'nullable|string|max:20|unique:alunos,cpf',
            'data_inicio' => 'required|date',
            'modalidades' => 'required|array|min:1',
            'modalidades.*' => 'string|max:100',
            'faixa' => 'required|string|max:50',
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

        $param = GraduacaoParametro::where('faixa', strtolower(trim($faixa)))
            ->where('grau', $grau ?? 0)
            ->where('ativo', true)
            ->first();

        return $param?->meses_para_proxima_graduacao ?? 6;
    }

        private function mensalidadeStatus(int $day): array
        {
            if ($day < 1 || $day > 31) {
                return ['label' => 'Sem vencimento', 'class' => 'neutral', 'next_due' => null];
            }

            $today = Carbon::today();
            $nextDue = Carbon::create($today->year, $today->month, min($day, $today->daysInMonth))->startOfDay();

            if ($today->lt($nextDue)) {
                return ['label' => 'Em dia', 'class' => 'ok', 'next_due' => $nextDue];
            }

            if ($today->equalTo($nextDue)) {
                return ['label' => 'Vence hoje', 'class' => 'warning', 'next_due' => $nextDue];
            }

            return ['label' => 'Vencida', 'class' => 'late', 'next_due' => $nextDue];
        }
}
