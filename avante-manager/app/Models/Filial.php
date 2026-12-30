<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Filial extends Model
{
    protected $fillable = [
        'nome',
        'qr_token',
        'is_filial',
        'status',
        'rua',
        'numero',
        'bairro',
        'cidade',
        'cep',
        'telefone',
    ];

    protected $casts = [
        'is_filial' => 'boolean',
    ];
    
    public function professores()
    {
        return $this->hasMany(User::class, 'filial_id')->where('role', 'professor');
    }

    public function professoresResponsaveis()
    {
        return $this->belongsToMany(User::class, 'filial_professor_responsavel', 'filial_id', 'user_id')
            ->where('role', 'professor');
    }
    
    public function alunos()
    {
        return $this->hasMany(Aluno::class, 'filial_id');
    }
}
