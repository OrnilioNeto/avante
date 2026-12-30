<?php

namespace App\Models;

use App\Models\Scopes\FilterByFilialScope;
use Illuminate\Database\Eloquent\Model;

class AlunoFace extends Model
{
    protected $table = 'alunos_faces';

    protected $fillable = [
        'aluno_id',
        'descriptor',
        'foto_arquivo',
        'ativo',
        'consentimento_aceito_em',
        'registrado_por_user_id',
    ];

    protected $casts = [
        'descriptor' => 'array',
        'ativo' => 'boolean',
        'consentimento_aceito_em' => 'datetime',
    ];

    /**
     * Relação sem o filtro global de filial para permitir consultas de reconhecimento
     * por professores responsáveis por mais de uma unidade.
     */
    public function aluno()
    {
        return $this->belongsTo(Aluno::class, 'aluno_id')
            ->withoutGlobalScope(FilterByFilialScope::class);
    }

    public function registradoPor()
    {
        return $this->belongsTo(User::class, 'registrado_por_user_id');
    }
}
