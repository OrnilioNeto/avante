<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('cpf', 20)->nullable()->after('email');
            $table->date('data_nascimento')->nullable()->after('cpf');
            $table->string('telefone', 50)->nullable()->after('data_nascimento');
            $table->string('faixa')->nullable()->after('role');
            $table->unsignedInteger('grau')->default(0)->after('faixa');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['cpf', 'data_nascimento', 'telefone', 'faixa', 'grau']);
        });
    }
};
