<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grau_especial_criterios', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 100)->unique();
            $table->string('cor', 7)->default('#f1c232');
            $table->unsignedInteger('ordem')->default(0);
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });

        Schema::create('aluno_graus_especiais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aluno_id')->constrained('alunos')->cascadeOnDelete();
            $table->foreignId('criterio_id')->nullable()->constrained('grau_especial_criterios')->nullOnDelete();
            $table->string('nome_criterio', 100);
            $table->string('cor', 7);
            $table->date('concedido_em');
            $table->foreignId('registrado_por_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('observacao')->nullable();
            $table->timestamps();

            $table->unique(['aluno_id', 'criterio_id'], 'aluno_grau_especial_unique');
        });

        $now = now();
        DB::table('grau_especial_criterios')->insert([
            [
                'nome' => 'Relacionamento e Respeito',
                'cor' => '#f1c232',
                'ordem' => 1,
                'ativo' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nome' => 'Comportamento e Disciplina',
                'cor' => '#2f80ed',
                'ordem' => 2,
                'ativo' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nome' => 'Escola, Presença e Organização',
                'cor' => '#f97316',
                'ordem' => 3,
                'ativo' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nome' => 'Bons Hábitos e Comprometimento',
                'cor' => '#2f9e44',
                'ordem' => 4,
                'ativo' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('aluno_graus_especiais');
        Schema::dropIfExists('grau_especial_criterios');
    }
};
