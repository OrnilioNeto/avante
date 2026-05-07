<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('alunos') && Schema::hasColumn('alunos', 'data_mensalidade') && Schema::hasColumn('alunos', 'dia_mensalidade')) {
            DB::statement('UPDATE alunos SET dia_mensalidade = DAY(data_mensalidade) WHERE data_mensalidade IS NOT NULL AND dia_mensalidade IS NULL');
        }
    }

    public function down(): void
    {
        // no-op
    }
};
