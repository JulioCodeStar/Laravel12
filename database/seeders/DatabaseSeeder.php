<?php

namespace Database\Seeders;

use App\Models\Pacientes\Paciente;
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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Julio Vargas',
            'email' => 'jvdark2020@gmail.com',
            'password' => bcrypt('Root1234'),
        ]);

        $this->call([
            PacienteSeeder::class,
            PacienteGuardianSeeder::class,
            PacienteFinancingSeeder::class,
        ]);
    }
}
