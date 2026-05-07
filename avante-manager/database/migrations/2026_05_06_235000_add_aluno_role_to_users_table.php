<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add 'aluno' to users.role enum
        // Using raw SQL because altering ENUM types is DB-specific
        DB::statement("ALTER TABLE users MODIFY role ENUM('super_admin','professor','aluno') NOT NULL DEFAULT 'professor'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY role ENUM('super_admin','professor') NOT NULL DEFAULT 'professor'");
    }
};
