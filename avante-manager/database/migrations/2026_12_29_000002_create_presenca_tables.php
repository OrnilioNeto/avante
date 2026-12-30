<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Cria as listas de presença (uma por unidade/data/horário, com token do QR)
     * e os registros de presença dos alunos (incluindo check-ins em outras unidades).
     */
    public function up(): void
    {
        Schema::create('listas_presenca', function (Blueprint $table) {
            $table->id();
            $table->foreignId('filial_id')->constrained('filials')->cascadeOnDelete();
            $table->foreignId('horario_treino_id')->nullable()->constrained('horario_treinos')->nullOnDelete();
            $table->date('data');
            $table->string('token', 80)->unique();
            $table->foreignId('criada_por_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('automatica')->default(false);
            $table->timestamp('fechada_em')->nullable();
            $table->foreignId('fechada_por_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['filial_id', 'data']);
        });

        Schema::create('presencas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lista_presenca_id')->constrained('listas_presenca')->cascadeOnDelete();
            $table->foreignId('aluno_id')->constrained('alunos')->cascadeOnDelete();
            $table->foreignId('filial_aluno_id')->nullable()->constrained('filials')->nullOnDelete();
            $table->foreignId('unidade_treino_id')->nullable()->constrained('filials')->nullOnDelete();
            $table->string('origem', 20)->default('qr'); // qr | manual
            $table->foreignId('registrado_por_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('registrado_em')->nullable();
            $table->string('observacao', 500)->nullable();
            $table->timestamps();

            $table->unique(['lista_presenca_id', 'aluno_id']);
            $table->index(['aluno_id', 'registrado_em']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presencas');
        Schema::dropIfExists('listas_presenca');
    }
};
