<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GraduacaoAluno extends Model
{
    protected $fillable = [
        'aluno_id',
        'user_id',
        'faixa_anterior',
        'grau_anterior',
        'faixa_nova',
        'grau_novo',
        'graduado_em',
        'observacao',
    ];

    protected $casts = [
        'grau_anterior' => 'integer',
        'grau_novo' => 'integer',
        'graduado_em' => 'date',
    ];

    public function aluno()
    {
        return $this->belongsTo(Aluno::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
