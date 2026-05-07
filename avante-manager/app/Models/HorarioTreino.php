<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HorarioTreino extends Model
{
    protected $fillable = ['descricao', 'ativo'];

    protected $casts = [
        'ativo' => 'boolean',
    ];
}
