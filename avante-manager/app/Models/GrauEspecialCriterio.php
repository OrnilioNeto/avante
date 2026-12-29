<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GrauEspecialCriterio extends Model
{
    protected $table = 'grau_especial_criterios';

    protected $fillable = [
        'nome',
        'cor',
        'ordem',
        'ativo',
    ];

    protected $casts = [
        'ordem' => 'integer',
        'ativo' => 'boolean',
    ];

    public function registros()
    {
        return $this->hasMany(AlunoGrauEspecial::class, 'criterio_id');
    }
}
