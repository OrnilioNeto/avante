<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('alunos') && Schema::hasColumn('alunos', 'data_mensalidade') && Schema::hasColumn('alunos', 'dia_mensalidade')) {
            DB::table('alunos')
                ->whereNotNull('data_mensalidade')
                ->whereNull('dia_mensalidade')
                ->orderBy('id')
                ->chunkById(200, function ($alunos) {
                    foreach ($alunos as $aluno) {
                        DB::table('alunos')
                            ->where('id', $aluno->id)
                            ->update(['dia_mensalidade' => (int) Carbon::parse($aluno->data_mensalidade)->day]);
                    }
                });
        }
    }

    public function down(): void
    {
        // no-op
    }
};
