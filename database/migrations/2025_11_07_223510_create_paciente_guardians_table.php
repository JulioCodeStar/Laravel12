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
        Schema::create('paciente_guardians', function (Blueprint $table) {
            $table->id();   

            $table->foreignId('paciente_id')->constrained('pacientes')->onDelete('cascade');

            $table->string('nombres', 100);
            $table->string('apellidos', 100);
            $table->string('dni', 20);
            $table->string('vinculo', 50); // madre, padre, tutor legal, etc.

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paciente_guardians');
    }
};
