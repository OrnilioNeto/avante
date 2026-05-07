<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('graduacao_alunos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aluno_id')->constrained('alunos')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('faixa_anterior', 50)->nullable();
            $table->unsignedTinyInteger('grau_anterior')->nullable();
            $table->string('faixa_nova', 50);
            $table->unsignedTinyInteger('grau_novo');
            $table->date('graduado_em');
            $table->text('observacao')->nullable();
            $table->timestamps();

            $table->index(['aluno_id', 'graduado_em']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('graduacao_alunos');
    }
};
