<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Reconhecimento facial no navegador:
     * - alunos_faces guarda a assinatura facial (descriptor) e a foto de referência do aluno;
     * - presencas recebe a foto da galeria que originou a marcação automática.
     */
    public function up(): void
    {
        Schema::create('alunos_faces', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aluno_id')->unique()->constrained('alunos')->cascadeOnDelete();
            $table->text('descriptor');
            $table->string('foto_arquivo')->nullable();
            $table->boolean('ativo')->default(true);
            $table->timestamp('consentimento_aceito_em')->nullable();
            $table->foreignId('registrado_por_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::table('presencas', function (Blueprint $table) {
            $table->unsignedBigInteger('galeria_foto_id')->nullable()->after('registrado_por_user_id');
            $table->decimal('reconhecimento_distancia', 5, 4)->nullable()->after('galeria_foto_id');
            $table->index('galeria_foto_id');
        });
    }

    public function down(): void
    {
        Schema::table('presencas', function (Blueprint $table) {
            $table->dropIndex(['galeria_foto_id']);
            $table->dropColumn(['galeria_foto_id', 'reconhecimento_distancia']);
        });

        Schema::dropIfExists('alunos_faces');
    }
};
