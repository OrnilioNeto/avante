<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\FilterByFilialScope;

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
}

