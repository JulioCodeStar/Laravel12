<?php

namespace App\Livewire\Admin;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Pacientes\Paciente;
use Illuminate\Database\Eloquent\Builder;

class PacienteTable extends DataTableComponent
{
    // protected $model = Paciente::class;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setDefaultSort('cod_paciente', 'desc');
    }

    public function columns(): array
    {
        return [
            Column::make("Código", "cod_paciente")
                ->sortable()
                ->searchable()
                ->format(function ($value, $row, Column $column) {
                    return view('components.flux.badge', [
                        'value' => $value,   // 👈 aquí ya viene cod_paciente
                        'color' => 'lime',
                    ]);
                })
                ->html(),
            // Ocultas pero searchable
            Column::make("Nombres", "nombres")
                ->searchable()
                ->hideIf(true),

            Column::make("Apellidos", "apellidos")
                ->searchable()
                ->hideIf(true),

            // Columna visual
            Column::make("Nombres Completos")
                ->label(function ($row) {
                    return mb_strtoupper($row->nombres . ' ' . $row->apellidos);
                })
                ->sortable(function (Builder $query, string $direction) {
                    $query->orderBy('nombres', $direction)
                        ->orderBy('apellidos', $direction);
                }),

            Column::make("DNI", "dni"),
            Column::make("Contacto", "contacto"),
            Column::make("Sede", "sede")
                ->format(function ($value, $row, Column $column) {
                    return view('components.flux.badge', [
                        'value' => $value,   // 👈 aquí ya viene cod_paciente
                        'color' => 'blue',
                    ]);
                }),
            Column::make("Acciones")
                ->label(function ($row) {
                    return view('admin.pacientes.actions', ['paciente' => $row]);
                }),
        ];
    }

    public function builder(): Builder
    {
        return Paciente::query()
            ->select('pacientes.*');
    }
}
