<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademiaParametro extends Model
{
    protected $fillable = [
        'secao',
        'titulo',
        'tipo',
        'idade_min',
        'idade_max',
        'conteudo',
        'ordem',
        'ativo',
    ];

    protected $casts = [
        'idade_min' => 'integer',
        'idade_max' => 'integer',
        'ordem' => 'integer',
        'ativo' => 'boolean',
    ];
}
