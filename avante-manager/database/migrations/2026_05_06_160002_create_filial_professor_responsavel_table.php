<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('filial_professor_responsavel', function (Blueprint $table) {
            $table->id();
            $table->foreignId('filial_id')->constrained('filials')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['filial_id', 'user_id'], 'filial_prof_resp_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('filial_professor_responsavel');
    }
};
