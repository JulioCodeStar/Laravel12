<?php

namespace App\Models\Pacientes;

use Illuminate\Database\Eloquent\Model;

class PacienteGuardian extends Model
{
    protected $fillable = [
        'paciente_id',
        'nombres',
        'apellidos',
        'dni',
        'vinculo',
    ];

    // Relación inversa
    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }
}
