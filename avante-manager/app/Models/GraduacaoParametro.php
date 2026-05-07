<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GraduacaoParametro extends Model
{
    protected $fillable = [
        'faixa',
        'grau',
        'meses_para_proxima_graduacao',
        'ativo',
    ];

    protected $casts = [
        'grau' => 'integer',
        'meses_para_proxima_graduacao' => 'integer',
        'ativo' => 'boolean',
    ];
}
