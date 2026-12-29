<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'cpf', 'data_nascimento', 'telefone', 'password', 'role', 'faixa', 'grau', 'filial_id', 'profile_photo'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => 'string',
            'data_nascimento' => 'date',
            'grau' => 'integer',
        ];
    }
    
        // Model User adaptado para Avante Jiu-Jitsu Manager
        // Adicionar campos: role (super_admin ou professor), filial_id (nullable)
        // Métodos helpers: isAdmin(), isProfessor()
    
        public function filial()
        {
            return $this->belongsTo(Filial::class, 'filial_id');
        }

        public function filiaisResponsaveis()
        {
            return $this->belongsToMany(Filial::class, 'filial_professor_responsavel', 'user_id', 'filial_id');
        }
    
        public function isAdmin(): bool
        {
            return $this->role === 'super_admin';
        }
    
        public function isProfessor(): bool
        {
            return $this->role === 'professor';
        }

        public function isAluno(): bool
        {
            return $this->role === 'aluno';
        }

        public function alunoVinculado(): ?Aluno
        {
            if (!$this->isAluno()) {
                return null;
            }

            $cpf = preg_replace('/\D+/', '', (string) $this->cpf);

            if ($cpf !== '') {
                $aluno = Aluno::whereRaw("REPLACE(REPLACE(REPLACE(REPLACE(cpf, '.', ''), '-', ''), '/', ''), ' ', '') = ?", [$cpf])
                    ->orderByDesc('id')
                    ->first();
                if ($aluno) {
                    return $aluno;
                }
            }

            if (!empty($this->email)) {
                $aluno = Aluno::whereRaw('LOWER(email) = ?', [mb_strtolower($this->email)])
                    ->orderByDesc('id')
                    ->first();
                if ($aluno) {
                    return $aluno;
                }
            }

            if ($cpf !== '') {
                $aluno = Aluno::whereRaw("REPLACE(REPLACE(REPLACE(REPLACE(responsavel_cpf, '.', ''), '-', ''), '/', ''), ' ', '') = ?", [$cpf])
                    ->orderByDesc('id')
                    ->first();
                if ($aluno) {
                    return $aluno;
                }
            }

            return null;
        }

        public function unidadeNomes(): string
        {
            if ($this->isProfessor()) {
                $nomes = $this->filiaisResponsaveis->pluck('nome');
                if ($this->filial) {
                    $nomes->push($this->filial->nome);
                }
                return $nomes->filter()->unique()->implode(', ');
            }

            if ($this->isAluno()) {
                if ($this->filial) {
                    return $this->filial->nome;
                }
                return $this->alunoVinculado()?->filial?->nome ?? '';
            }

            return $this->filial?->nome ?? '';
        }
}
