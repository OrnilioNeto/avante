<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListaPresenca extends Model
{
    protected $table = 'listas_presenca';

    protected $fillable = [
        'filial_id',
        'horario_treino_id',
        'data',
        'token',
        'criada_por_user_id',
        'automatica',
        'fechada_em',
        'fechada_por_user_id',
    ];

    protected $casts = [
        'data' => 'date',
        'automatica' => 'boolean',
        'fechada_em' => 'datetime',
    ];

    public function filial()
    {
        return $this->belongsTo(Filial::class, 'filial_id');
    }

    public function horarioTreino()
    {
        return $this->belongsTo(HorarioTreino::class, 'horario_treino_id');
    }

    public function criadaPor()
    {
        return $this->belongsTo(User::class, 'criada_por_user_id');
    }

    public function fechadaPor()
    {
        return $this->belongsTo(User::class, 'fechada_por_user_id');
    }

    public function presencas()
    {
        return $this->hasMany(Presenca::class, 'lista_presenca_id');
    }

    public function estaFechada(): bool
    {
        return $this->fechada_em !== null;
    }
}
