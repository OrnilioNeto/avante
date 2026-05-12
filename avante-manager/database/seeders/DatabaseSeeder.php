<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ⚠️ IMPORTANTE: Defina ADMIN_PASSWORD no seu .env ou .env.production antes de executar
        $adminPassword = env('ADMIN_PASSWORD');
        
        if (!$adminPassword) {
            $this->command->warn('⚠️  AVISO: ADMIN_PASSWORD não definida no .env!');
            $this->command->warn('   Defina uma senha forte em seu arquivo .env/.env.production');
            $this->command->warn('   Exemplo: ADMIN_PASSWORD=SenhaForte@123456');
            $adminPassword = 'ChangeMe@123456'; // Fallback para dev apenas
        }

        \App\Models\User::updateOrCreate(
            ['email' => 'admin@avante.test'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make($adminPassword),
                'role' => 'super_admin',
                'filial_id' => null,
            ]
        );
        
        $this->command->info('✅ Super Admin criado/atualizado com sucesso');
    }
}
