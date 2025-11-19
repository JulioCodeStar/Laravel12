<?php

namespace Database\Seeders;

use App\Models\Pacientes\Paciente;
use App\Models\Pacientes\PacienteGuardian;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PacienteGuardianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Solo los pacientes menores de edad
        $minors = Paciente::where('mayor_edad', false)->get();

        foreach ($minors as $patient) {
            PacienteGuardian::create([
                'paciente_id' => $patient->id,
                'nombres' => 'María Luisa',
                'apellidos' => 'Díaz Vargas',
                'dni' => '45891236',
                'vinculo' => 'Madre',
            ]);
        }
    }
}
