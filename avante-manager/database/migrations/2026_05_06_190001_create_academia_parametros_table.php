<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academia_parametros', function (Blueprint $table) {
            $table->id();
            $table->string('secao', 100);
            $table->string('titulo', 150);
            $table->string('tipo', 50)->default('texto');
            $table->unsignedTinyInteger('idade_min')->nullable();
            $table->unsignedTinyInteger('idade_max')->nullable();
            $table->longText('conteudo')->nullable();
            $table->unsignedInteger('ordem')->default(0);
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->index(['secao', 'ativo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academia_parametros');
    }
};
