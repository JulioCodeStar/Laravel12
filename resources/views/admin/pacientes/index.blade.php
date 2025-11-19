<x-admin-layout 
title="Pacientes | OPYP System"
:breadcrumbs="[
    [
        'name' => 'Dashboard',
        'href' => route('admin.dashboard'),
    ],
    [
        'name' => 'Pacientes',
    ]
]">
    
    <x-slot name="action">
        <flux:button href="{{route('admin.pacientes.create')}}" color="green" icon="plus" variant="primary">Nuevo Paciente</flux:button>
    </x-slot>

    @livewire('admin.paciente-table')

</x-admin-layout>
