<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Filial;
use App\Models\GraduacaoParametro;
use App\Models\MensalidadePagamento;
use App\Support\GraduacaoFaixas;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today();

        if ($user->isAluno()) {
            $aluno = Aluno::findByAccessCpf((string) $user->cpf);

            if (!$aluno) {
                abort(404, 'Não foi possível localizar os dados do aluno para este acesso.');
            }

            return redirect()->route('alunos.show', $aluno);
        }

        $alunosQuery = Aluno::query()->with(['filial', 'mensalidades']);
        if ($user->isProfessor() && $user->filial_id) {
            $alunosQuery->where('filial_id', $user->filial_id);
        }

        $alunos = $alunosQuery->get();
        $alunosCount = $alunos->count();
        $mensalidadeStatus = $alunos->map(function (Aluno $aluno) use ($today) {
            return $this->mensalidadeStatus($aluno, $today);
        });

        $pagamentosAtrasados = $mensalidadeStatus->where('class', 'late')->count();
        $pagamentosEmDia = $mensalidadeStatus->where('class', 'ok')->count();
        $pagamentosVencendoHoje = $mensalidadeStatus->where('class', 'warning')->count();

        $alunosPainel = $alunos->map(function (Aluno $aluno) use ($today) {
            $monthsToNext = $this->monthsToNextGraduation($aluno->faixa, $aluno->grau);
            $base = $aluno->data_ultima_graduacao ?? $aluno->data_inicio;
            $proximaGraduacao = $base ? Carbon::parse($base)->copy()->addMonths($monthsToNext) : null;

            $mensalidadeStatus = $this->mensalidadeStatus($aluno, $today);

            return [
                'id' => $aluno->id,
                'nome' => $aluno->nome,
                'filial' => $aluno->filial?->nome,
                'mensalidade_label' => $mensalidadeStatus['label'],
                'mensalidade_class' => $mensalidadeStatus['class'],
                'proximo_vencimento' => $mensalidadeStatus['next_due'],
                'dia_mensalidade' => $aluno->dia_mensalidade,
                'faixa' => $aluno->faixa,
                'grau' => $aluno->grau,
                'data_ultima_graduacao' => $aluno->data_ultima_graduacao,
                'proxima_graduacao' => $proximaGraduacao,
            ];
        })->sortBy('proxima_graduacao')->values();

        $proximasGraduacoes = $alunosPainel->filter(function ($item) use ($today) {
            return !empty($item['proxima_graduacao'])
                && Carbon::parse($item['proxima_graduacao'])->between($today, $today->copy()->addDays(45));
        })->count();

        return view('dashboard', [
            'role' => $user->role ?? null,
            'alunos_count' => $alunosCount,
            'pagamentos_em_dia' => $pagamentosEmDia,
            'pagamentos_atrasados' => $pagamentosAtrasados,
            'pagamentos_vencendo_hoje' => $pagamentosVencendoHoje,
            'filiais_count' => $user->isAdmin() ? Filial::count() : ($user->filial_id ? 1 : 0),
            'proximas_graduacoes' => $proximasGraduacoes,
            'alunos_painel' => $alunosPainel,
        ]);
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

    private function mensalidadeStatus(Aluno $aluno, Carbon $today): array
    {
        $day = (int) ($aluno->dia_mensalidade ?? 0);

        if ($day < 1 || $day > 31) {
            return ['label' => 'Sem vencimento', 'class' => 'neutral', 'next_due' => null];
        }

        $referenceMonth = $today->copy()->startOfMonth();
        $currentPayment = $aluno->mensalidades->first(function (MensalidadePagamento $pagamento) use ($referenceMonth) {
            return optional($pagamento->referencia_mes)->format('Y-m') === $referenceMonth->format('Y-m');
        });

        $dueDay = min($day, $today->daysInMonth);
        $nextDue = Carbon::create($today->year, $today->month, $dueDay)->startOfDay();

        if ($currentPayment) {
            $nextMonth = $today->copy()->addMonthNoOverflow()->startOfMonth();
            $nextMonthDue = Carbon::create($nextMonth->year, $nextMonth->month, min($day, $nextMonth->daysInMonth))->startOfDay();

            return ['label' => 'Pago', 'class' => 'ok', 'next_due' => $nextMonthDue];
        }

        if ($today->lt($nextDue)) {
            return ['label' => 'Em dia', 'class' => 'ok', 'next_due' => $nextDue];
        }

        if ($today->equalTo($nextDue)) {
            return ['label' => 'Vence hoje', 'class' => 'warning', 'next_due' => $nextDue];
        }

        return ['label' => 'Vencida', 'class' => 'late', 'next_due' => $nextDue];
    }
}
