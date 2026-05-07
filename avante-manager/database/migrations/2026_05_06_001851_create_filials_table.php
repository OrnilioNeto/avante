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
        // Criar tabela filiais com campos: nome (string), status (enum: ativo/inativo)
    public function up(): void
    {
        Schema::create('filials', function (Blueprint $table) {
            $table->id();
                $table->string('nome');
                $table->enum('status', ['ativo', 'inativo'])->default('ativo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('filials');
    }
};
