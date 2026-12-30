<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * QR Code fixo da unidade (impresso e colado na parede).
     * O token permanece o mesmo entre dias/listas; só muda se for regenerado manualmente.
     */
    public function up(): void
    {
        Schema::table('filials', function (Blueprint $table) {
            $table->string('qr_token', 80)->nullable()->unique()->after('nome');
        });

        foreach (DB::table('filials')->whereNull('qr_token')->pluck('id') as $id) {
            do {
                $token = Str::random(48);
            } while (DB::table('filials')->where('qr_token', $token)->exists());

            DB::table('filials')->where('id', $id)->update(['qr_token' => $token]);
        }
    }

    public function down(): void
    {
        Schema::table('filials', function (Blueprint $table) {
            $table->dropUnique(['qr_token']);
            $table->dropColumn('qr_token');
        });
    }
};
