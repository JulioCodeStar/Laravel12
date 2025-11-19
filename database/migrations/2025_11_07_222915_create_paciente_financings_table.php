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
        Schema::create('paciente_financings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('paciente_id')->constrained('pacientes')->onDelete('cascade');

            $table->boolean('autofinanciado')->default(true);
            $table->string('entidad', 150)->nullable(); // EsSalud, ONG, etc.
            $table->string('nombre_contacto', 150)->nullable();
            $table->string('telefono_contacto', 20)->nullable();
            $table->string('hospital', 150)->nullable(); // Solo si tipo Estado

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paciente_financings');
    }
};
