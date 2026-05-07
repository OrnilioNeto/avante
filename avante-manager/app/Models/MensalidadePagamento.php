<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MensalidadePagamento extends Model
{
    protected $fillable = [
        'aluno_id',
        'user_id',
        'referencia_mes',
        'vencimento_em',
        'pago_em',
        'valor',
        'observacao',
    ];

    protected $casts = [
        'referencia_mes' => 'date',
        'vencimento_em' => 'date',
        'pago_em' => 'date',
        'valor' => 'decimal:2',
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
