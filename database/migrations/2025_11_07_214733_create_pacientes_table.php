<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pacientes', function (Blueprint $table) {
            $table->id();

            $table->string('cod_paciente', 20)->unique();

            // Tipo de Paciente
            $table->enum('tipo_paciente', [
                'Regular',
                'Donación',
                'Recomendado',
                'Estado | ES SALUD',
                'Estado | Minsa',
            ]);

            $table->boolean('presenta_amputacion')->default(false);
            $table->boolean('mayor_edad')->default(true);

            // Datos personales
            $table->string('nombres', 100);
            $table->string('apellidos', 100);
            $table->string('dni', 20)->nullable();
            $table->integer('edad')->nullable();
            $table->enum('genero', ['Masculino', 'Femenino'])->nullable();
            $table->string('contacto', 20)->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->string('sede', 20)->nullable();
            $table->string('direccion', 255)->nullable();
            $table->string('departamento', 100)->nullable();
            $table->string('nacionalidad', 100)->nullable();
            $table->string('correo', 150)->nullable();
            $table->string('telefono_emergencia', 20)->nullable();
            $table->string('contacto_emergencia', 150)->nullable();

            // Datos técnicos
            $table->boolean('usa_protesis')->default(true);
            $table->string('enfermedad_preexistente', 100)->nullable();
            $table->string('tiempo_amputacion', 100)->nullable();
            $table->enum('motivo_amputacion', ['Congénito', 'Enfermedad', 'Accidente'])->nullable();

            // Referencias
            $table->string('vendedor_recomendado', 100)->nullable();
            $table->string('canal_referencia', 100)->nullable();

            // Datos adicionales
            $table->text('observaciones')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pacientes');
    }
};
