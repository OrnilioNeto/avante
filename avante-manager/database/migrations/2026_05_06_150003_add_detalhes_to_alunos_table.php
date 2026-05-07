<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alunos', function (Blueprint $table) {
            $table->date('data_nascimento')->nullable()->after('nome');
            $table->string('email')->nullable()->after('telefone');
            $table->json('modalidades')->nullable()->after('data_inicio');
            $table->date('data_mensalidade')->nullable()->after('grau');
            $table->decimal('valor_mensalidade', 10, 2)->default(60.00)->after('data_mensalidade');
            $table->date('data_ultima_graduacao')->nullable()->after('valor_mensalidade');
            $table->foreignId('horario_treino_id')->nullable()->after('data_ultima_graduacao')->constrained('horario_treinos')->nullOnDelete();
            $table->boolean('tem_responsavel')->default(false)->after('horario_treino_id');
            $table->string('responsavel_nome')->nullable()->after('tem_responsavel');
            $table->string('responsavel_cpf', 20)->nullable()->after('responsavel_nome');
            $table->string('responsavel_telefone', 50)->nullable()->after('responsavel_cpf');
            $table->string('responsavel_telefone2', 50)->nullable()->after('responsavel_telefone');
        });
    }

    public function down(): void
    {
        Schema::table('alunos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('horario_treino_id');
            $table->dropColumn([
                'data_nascimento',
                'email',
                'modalidades',
                'data_mensalidade',
                'valor_mensalidade',
                'data_ultima_graduacao',
                'tem_responsavel',
                'responsavel_nome',
                'responsavel_cpf',
                'responsavel_telefone',
                'responsavel_telefone2',
            ]);
        });
    }
};
