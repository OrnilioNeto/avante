<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mensalidade_pagamentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aluno_id')->constrained('alunos')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('referencia_mes');
            $table->date('vencimento_em');
            $table->date('pago_em')->nullable();
            $table->decimal('valor', 10, 2)->nullable();
            $table->text('observacao')->nullable();
            $table->timestamps();

            $table->unique(['aluno_id', 'referencia_mes'], 'mensalidade_aluno_referencia_unique');
            $table->index(['aluno_id', 'referencia_mes']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mensalidade_pagamentos');
    }
};
