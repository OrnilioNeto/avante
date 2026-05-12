<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Filial;
use App\Models\GraduacaoParametro;
use App\Models\MensalidadePagamento;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RelatorioAlunosController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function atrasados(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today();

        // Base query com filtros
        $query = Aluno::query()
            ->with(['filial', 'mensalidades', 'graduacoes'])
            ->where('status', 'ativo');

        // Filtro por professor se aplicável
        if ($user->isProfessor() && $user->filial_id) {
            $query->where('filial_id', $user->filial_id);
        }

        // Filtro por nome
        if ($request->filled('nome')) {
            $query->where('nome', 'like', '%' . $request->input('nome') . '%');
        }

        // Filtro por faixa
        if ($request->filled('faixa')) {
            $query->where('faixa', strtolower($request->input('faixa')));
        }

        // Filtro por filial (apenas admin)
        if ($user->isAdmin() && $request->filled('filial_id')) {
            $query->where('filial_id', $request->input('filial_id'));
        }

        // Filtro por tipo (kids/adultos) - baseado em modalidade
        if ($request->filled('tipo')) {
            $tipo = $request->input('tipo');
            if ($tipo === 'kids') {
                $query->whereJsonContains('modalidades', 'Kids');
            } elseif ($tipo === 'adultos') {
                $query->whereJsonDoesntContain('modalidades', 'Kids');
            }
        }

        $alunos = $query->get();

        // Filtrar apenas alunos com mensalidade atrasada
        $alunosAtrasados = $alunos->filter(function (Aluno $aluno) use ($today) {
            $status = $this->mensalidadeStatus($aluno, $today);
            return $status['class'] === 'late';
        })->map(function (Aluno $aluno) use ($today) {
            $monthsToNext = $this->monthsToNextGraduation($aluno->faixa, $aluno->grau);
            $base = $aluno->data_ultima_graduacao ?? $aluno->data_inicio;
            $proximaGraduacao = $base ? Carbon::parse($base)->copy()->addMonths($monthsToNext) : null;

            $mensalidadeStatus = $this->mensalidadeStatus($aluno, $today);

            return [
                'id' => $aluno->id,
                'nome' => $aluno->nome,
                'filial' => $aluno->filial?->nome,
                'telefone' => $aluno->telefone,
                'email' => $aluno->email,
                'faixa' => $aluno->faixa,
                'grau' => $aluno->grau,
                'modalidades' => $aluno->modalidades ?? [],
                'valor_mensalidade' => $aluno->valor_mensalidade,
                'dia_mensalidade' => $aluno->dia_mensalidade,
                'mensalidade_label' => $mensalidadeStatus['label'],
                'mensalidade_class' => $mensalidadeStatus['class'],
                'proximo_vencimento' => $mensalidadeStatus['next_due'],
                'data_ultima_graduacao' => $aluno->data_ultima_graduacao,
                'proxima_graduacao' => $proximaGraduacao,
                'data_inicio' => $aluno->data_inicio,
                'status' => $aluno->status,
                'ultimosPagamentos' => $aluno->mensalidades->sortByDesc('referencia_mes')->take(3),
                'ultimasGraduacoes' => $aluno->graduacoes->sortByDesc('graduado_em')->take(3),
            ];
        })->values();

        $filiais = $user->isAdmin() ? Filial::all() : collect();

        return view('relatorios.alunos-atrasados', [
            'alunos' => $alunosAtrasados,
            'filiais' => $filiais,
            'filters' => [
                'nome' => $request->input('nome'),
                'faixa' => $request->input('faixa'),
                'filial_id' => $request->input('filial_id'),
                'tipo' => $request->input('tipo'),
            ],
            'totalAtrasados' => $alunosAtrasados->count(),
            'isAdmin' => $user->isAdmin(),
        ]);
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
