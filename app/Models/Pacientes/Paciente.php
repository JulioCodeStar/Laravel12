<?php

namespace App\Models\Pacientes;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    protected $fillable = [
        'cod_paciente',
        'tipo_paciente',
        'presenta_amputacion',
        'mayor_edad',
        'nombres',
        'apellidos',
        'dni',
        'edad',
        'genero',
        'contacto',
        'fecha_nacimiento',
        'sede',
        'direccion',
        'departamento',
        'nacionalidad',
        'correo',
        'telefono_emergencia',
        'contacto_emergencia',
        'usa_protesis',
        'enfermedad_preexistente',
        'tiempo_amputacion',
        'motivo_amputacion',
        'vendedor_recomendado',
        'canal_referencia',
        'observaciones',
    ];

    // Relaciones
    public function guardian()
    {
        return $this->hasOne(PacienteGuardian::class);
    }

    public function financing()
    {
        return $this->hasOne(PacienteFinancing::class);
    }

    // public function quotations()
    // {
    //     return $this->hasMany(Quotation::class);
    // }

    // Generación automática de código: P00001, P00002...
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($patient) {
            if (empty($patient->cod_paciente)) {
                $last = static::orderBy('id', 'desc')->first();
                $nextNumber = $last ? ((int) substr($last->cod_paciente, 1)) + 1 : 1;
                $patient->cod_paciente = 'P' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
            }
        });
    }
}
