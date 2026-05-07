<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
        // Sistema Avante Jiu-Jitsu
        // Criar tabela alunos com campos: nome, telefone, data_inicio, faixa, grau, status, filial_id
        // Cada aluno pertence a uma filial
    public function up(): void
    {
        Schema::create('alunos', function (Blueprint $table) {
            $table->id();
                $table->string('nome');
                $table->string('telefone')->nullable();
                $table->date('data_inicio');
                $table->string('faixa')->default('branca'); // branca, azul, roxa, marrom, preta
                $table->integer('grau')->default(0); // 0 a 9 graus
                $table->enum('status', ['ativo', 'inativo', 'pausado'])->default('ativo');
                $table->foreignId('filial_id')->constrained('filials')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alunos');
    }
};
