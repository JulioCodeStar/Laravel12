<?php

namespace App\Models\Pacientes;

use Illuminate\Database\Eloquent\Model;

class PacienteFinancing extends Model
{
    protected $fillable = [
        'paciente_id',
        'autofinanciado',
        'entidad',
        'nombre_contacto',
        'telefono_contacto',
        'hospital',
    ];

    // Relación inversa
    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }
}
