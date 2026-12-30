<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\FilterByFilialScope;
use App\Support\GraduacaoFaixas;

class Aluno extends Model
{
    // Apply automatic filter: if user is professor, limit alunos to user's filial
    protected static function booted()
    {
        static::addGlobalScope(new FilterByFilialScope());
    }

    // Model Aluno - Avante Jiu-Jitsu Manager
    // Campos: nome, telefone, data_inicio, faixa, grau, status, filial_id
    // Relacionamento: Aluno pertence a uma filial
    
    protected $fillable = [
        'nome',
        'data_nascimento',
        'telefone',
        'email',
        'cpf',
        'data_inicio',
        'modalidades',
        'faixa',
        'grau',
        'dia_mensalidade',
        'valor_mensalidade',
        'data_ultima_graduacao',
        'horario_treino_id',
        'tem_responsavel',
        'responsavel_nome',
        'responsavel_cpf',
        'responsavel_telefone',
        'responsavel_telefone2',
        'status',
        'filial_id',
    ];
    
    protected $casts = [
        'data_nascimento' => 'date',
        'data_inicio' => 'date',
        'dia_mensalidade' => 'integer',
        'data_ultima_graduacao' => 'date',
        'modalidades' => 'array',
        'tem_responsavel' => 'boolean',
        'valor_mensalidade' => 'decimal:2',
        'status' => 'string',
    ];
    
    // Relacionamento: Aluno pertence a uma filial
    public function filial()
    {
        return $this->belongsTo(Filial::class, 'filial_id');
    }

    public function horarioTreino()
    {
        return $this->belongsTo(HorarioTreino::class, 'horario_treino_id');
    }

    public function graduacoes()
    {
        return $this->hasMany(GraduacaoAluno::class)->orderByDesc('graduado_em')->orderByDesc('id');
    }

    public function mensalidades()
    {
        return $this->hasMany(MensalidadePagamento::class)->orderByDesc('referencia_mes')->orderByDesc('id');
    }

    public function grausEspeciais()
    {
        return $this->hasMany(AlunoGrauEspecial::class)->orderByDesc('concedido_em')->orderByDesc('id');
    }

    public function presencas()
    {
        return $this->hasMany(Presenca::class)->orderByDesc('registrado_em')->orderByDesc('id');
    }

    public function alunoFace()
    {
        return $this->hasOne(AlunoFace::class, 'aluno_id');
    }

    public function elegivelGraduacaoEspecial(): bool
    {
        $faixa = GraduacaoFaixas::normalizar($this->faixa);
        $grupos = config('graduacoes.grupos', []);
        $faixasInfantis = $grupos['Infantil (4 a 15 anos)'] ?? [];
        if ($faixa && in_array($faixa, $faixasInfantis, true)) {
            return true;
        }

        if ($this->data_nascimento) {
            return $this->data_nascimento->age <= 17;
        }

        return false;
    }

    public static function findByAccessCpf(string $cpf): ?self
    {
        $digits = preg_replace('/\D+/', '', $cpf);

        if (empty($digits)) {
            return null;
        }

        return static::query()
            ->where(function ($query) use ($digits) {
                $query->whereRaw("REPLACE(REPLACE(REPLACE(REPLACE(cpf, '.', ''), '-', ''), '/', ''), ' ', '') = ?", [$digits])
                    ->orWhereRaw("REPLACE(REPLACE(REPLACE(REPLACE(responsavel_cpf, '.', ''), '-', ''), '/', ''), ' ', '') = ?", [$digits]);
            })
            ->orderByDesc('id')
            ->first();
    }

    public function mensalidadeResumo(?Carbon $today = null): array
    {
        $today = ($today?->copy() ?? Carbon::today())->startOfDay();
        $day = (int) ($this->dia_mensalidade ?? 0);

        if ($day < 1 || $day > 31) {
            return [
                'label' => 'Sem vencimento',
                'class' => 'neutral',
                'next_due' => null,
                'days_left' => null,
                'alert' => false,
            ];
        }

        $referenceMonth = $today->copy()->startOfMonth();
        $hasCurrentMonthPayment = $this->mensalidades()
            ->whereDate('referencia_mes', $referenceMonth->toDateString())
            ->whereNotNull('pago_em')
            ->exists();

        $dueDay = min($day, $today->daysInMonth);
        $nextDue = Carbon::create($today->year, $today->month, $dueDay)->startOfDay();

        if ($hasCurrentMonthPayment) {
            $nextMonth = $today->copy()->addMonthNoOverflow()->startOfMonth();
            $nextMonthDue = Carbon::create($nextMonth->year, $nextMonth->month, min($day, $nextMonth->daysInMonth))->startOfDay();

            return [
                'label' => 'Pago',
                'class' => 'ok',
                'next_due' => $nextMonthDue,
                'days_left' => $today->diffInDays($nextMonthDue, false),
                'alert' => false,
            ];
        }

        if ($today->lt($nextDue)) {
            $daysLeft = $today->diffInDays($nextDue, false);

            if ($daysLeft <= 7) {
                return [
                    'label' => 'Vence em ' . $daysLeft . ' dia' . ($daysLeft === 1 ? '' : 's'),
                    'class' => 'warning',
                    'next_due' => $nextDue,
                    'days_left' => $daysLeft,
                    'alert' => true,
                ];
            }

            return [
                'label' => 'Em dia',
                'class' => 'ok',
                'next_due' => $nextDue,
                'days_left' => $daysLeft,
                'alert' => false,
            ];
        }

        if ($today->equalTo($nextDue)) {
            return [
                'label' => 'Vence hoje',
                'class' => 'warning',
                'next_due' => $nextDue,
                'days_left' => 0,
                'alert' => true,
            ];
        }

        $daysOverdue = $nextDue->diffInDays($today, false);

        return [
            'label' => 'Vencida há ' . $daysOverdue . ' dia' . ($daysOverdue === 1 ? '' : 's'),
            'class' => 'late',
            'next_due' => $nextDue,
            'days_left' => -$daysOverdue,
            'alert' => true,
        ];
    }
}

