<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlunoGrauEspecial extends Model
{
    protected $table = 'aluno_graus_especiais';

    protected $fillable = [
        'aluno_id',
        'criterio_id',
        'nome_criterio',
        'cor',
        'concedido_em',
        'registrado_por_user_id',
        'observacao',
    ];

    protected $casts = [
        'concedido_em' => 'date',
    ];

    public function aluno()
    {
        return $this->belongsTo(Aluno::class);
    }

    public function criterio()
    {
        return $this->belongsTo(GrauEspecialCriterio::class, 'criterio_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'registrado_por_user_id');
    }
}
