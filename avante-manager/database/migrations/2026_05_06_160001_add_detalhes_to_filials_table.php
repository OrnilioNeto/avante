<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('filials', function (Blueprint $table) {
            $table->boolean('is_filial')->default(true)->after('nome');
            $table->string('rua')->nullable()->after('status');
            $table->string('numero', 20)->nullable()->after('rua');
            $table->string('bairro')->nullable()->after('numero');
            $table->string('cidade')->nullable()->after('bairro');
            $table->string('cep', 20)->nullable()->after('cidade');
            $table->string('telefone', 50)->nullable()->after('cep');
        });
    }

    public function down(): void
    {
        Schema::table('filials', function (Blueprint $table) {
            $table->dropColumn(['is_filial', 'rua', 'numero', 'bairro', 'cidade', 'cep', 'telefone']);
        });
    }
};
