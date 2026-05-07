<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('graduacao_parametros', function (Blueprint $table) {
            $table->id();
            $table->string('faixa', 50);
            $table->unsignedInteger('grau')->default(0);
            $table->unsignedInteger('meses_para_proxima_graduacao')->default(6);
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->unique(['faixa', 'grau'], 'graduacao_faixa_grau_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('graduacao_parametros');
    }
};
