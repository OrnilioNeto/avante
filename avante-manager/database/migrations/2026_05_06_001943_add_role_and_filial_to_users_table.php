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
        // Adicionar campos role (super_admin ou professor) e filial_id (nullable, pois super_admin não tem filial)
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
                $table->enum('role', ['super_admin', 'professor'])->default('professor');
                $table->foreignId('filial_id')->nullable()->constrained('filials')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
                $table->dropForeign(['filial_id']);
                $table->dropColumn(['role', 'filial_id']);
        });
    }
};
