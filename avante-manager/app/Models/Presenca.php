<?php

namespace App\Models;

use App\Models\Scopes\FilterByFilialScope;
use Illuminate\Database\Eloquent\Model;

class Presenca extends Model
{
    protected $table = 'presencas';

    protected $fillable = [
        'lista_presenca_id',
        'aluno_id',
        'filial_aluno_id',
        'unidade_treino_id',
        'origem',
        'registrado_por_user_id',
        'galeria_foto_id',
        'reconhecimento_distancia',
        'registrado_em',
        'observacao',
    ];

    protected $casts = [
        'registrado_em' => 'datetime',
        'reconhecimento_distancia' => 'float',
    ];

    public function listaPresenca()
    {
        return $this->belongsTo(ListaPresenca::class, 'lista_presenca_id');
    }

    /**
     * O aluno pode pertencer a outra unidade (visitante), por isso removemos o filtro global.
     */
    public function aluno()
    {
        return $this->belongsTo(Aluno::class, 'aluno_id')
            ->withoutGlobalScope(FilterByFilialScope::class);
    }

    public function filialAluno()
    {
        return $this->belongsTo(Filial::class, 'filial_aluno_id');
    }

    public function unidadeTreino()
    {
        return $this->belongsTo(Filial::class, 'unidade_treino_id');
    }

    public function registradoPor()
    {
        return $this->belongsTo(User::class, 'registrado_por_user_id');
    }

    public function galeriaFoto()
    {
        return $this->belongsTo(GaleriaFoto::class, 'galeria_foto_id');
    }
}
