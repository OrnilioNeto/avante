<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Criar super admin, uma filial, um professor e alguns alunos
        $filial = \App\Models\Filial::firstOrCreate(
            ['nome' => 'Avante Centro'],
            ['status' => 'ativo']
        );

        \App\Models\User::updateOrCreate(
            ['email' => 'admin@avante.test'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('password'),
                'role' => 'super_admin',
                'filial_id' => null,
            ]
        );

        \App\Models\User::updateOrCreate(
            ['email' => 'prof@avante.test'],
            [
                'name' => 'Professor Exemplo',
                'password' => bcrypt('password'),
                'role' => 'professor',
                'filial_id' => $filial->id,
            ]
        );

        $faker = \Faker\Factory::create();
        for ($i = 0; $i < 5; $i++) {
            \App\Models\Aluno::create([
                'nome' => $faker->name(),
                'telefone' => $faker->phoneNumber(),
                'data_inicio' => now()->subDays(rand(0, 365)),
                'faixa' => 'branca',
                'grau' => rand(0, 9),
                'status' => 'ativo',
                'filial_id' => $filial->id,
            ]);
        }
    }
}
