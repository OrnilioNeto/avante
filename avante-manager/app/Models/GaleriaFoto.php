<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GaleriaFoto extends Model
{
    protected $table = 'galeria_fotos';

    protected $fillable = [
        'filial_id',
        'data',
        'arquivo',
        'nome_original',
        'legenda',
        'enviado_por_user_id',
    ];

    protected $casts = [
        'data' => 'date',
    ];

    public function filial()
    {
        return $this->belongsTo(Filial::class, 'filial_id');
    }

    public function enviadoPor()
    {
        return $this->belongsTo(User::class, 'enviado_por_user_id');
    }
}
