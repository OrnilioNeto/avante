<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Fotos dos treinos: cada foto pertence a uma unidade e a uma data,
     * para aparecer no carrossel da página dos alunos daquela unidade.
     */
    public function up(): void
    {
        Schema::create('galeria_fotos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('filial_id')->constrained('filials')->cascadeOnDelete();
            $table->date('data');
            $table->string('arquivo');
            $table->string('nome_original')->nullable();
            $table->string('legenda')->nullable();
            $table->foreignId('enviado_por_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['filial_id', 'data']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galeria_fotos');
    }
};
