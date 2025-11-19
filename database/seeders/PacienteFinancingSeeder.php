<?php

namespace Database\Seeders;

use App\Models\Pacientes\Paciente;
use App\Models\Pacientes\PacienteFinancing;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PacienteFinancingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $patients = Paciente::all();

        foreach ($patients as $p) {
            // Regular autofinanciado
            if ($p->tipo_paciente === 'Regular' && $p->mayor_edad) {
                PacienteFinancing::create([
                    'paciente_id' => $p->id,
                    'autofinanciado' => true,
                ]);
            }

            // Regular no autofinanciado (ejemplo)
            if ($p->tipo_paciente === 'Regular' && !$p->mayor_edad) {
                PacienteFinancing::create([
                    'paciente_id' => $p->id,
                    'autofinanciado' => false,
                    'entidad' => 'Fundación Ángeles del Perú',
                    'nombre_contacto' => 'Rosa Medina',
                    'telefono_contacto' => '987666111',
                ]);
            }

            // Estado ES SALUD
            if ($p->tipo_paciente === 'Estado | ES SALUD') {
                PacienteFinancing::create([
                    'paciente_id' => $p->id,
                    'autofinanciado' => false,
                    'entidad' => 'EsSalud',
                    'hospital' => 'Hospital Nacional Edgardo Rebagliati',
                ]);
            }

            // Estado MINSA
            if ($p->tipo_paciente === 'Estado | Minsa') {
                PacienteFinancing::create([
                    'paciente_id' => $p->id,
                    'autofinanciado' => false,
                    'entidad' => 'MINSA',
                    'hospital' => 'Hospital Regional de Piura',
                ]);
            }

            // Donaciones o Recomendados sin entidad
            if (in_array($p->tipo_paciente, ['Donación', 'Recomendado'])) {
                PacienteFinancing::create([
                    'paciente_id' => $p->id,
                    'autofinanciado' => false,
                    'entidad' => $p->tipo_paciente === 'Donación'
                        ? 'ONG Internacional Esperanza'
                        : 'Programa KYP Solidario',
                    'nombre_contacto' => 'Percy Maguiña',
                    'telefono_contacto' => '999888777',
                ]);
            }
        }
    }
}
