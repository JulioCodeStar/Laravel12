<flux:dropdown>
    <flux:button icon:trailing="chevron-down">Acciones</flux:button>

    <flux:menu>
        <flux:menu.item href="{{ route('admin.pacientes.edit', $paciente) }}">Editar</flux:menu.item>
        <flux:menu.item>Ver Ficha</flux:menu.item>

        <flux:menu.separator />

        <flux:menu.submenu heading="Evaluación">
            <flux:menu.radio.group>
                <flux:menu.radio checked>Name</flux:menu.radio>
                <flux:menu.radio>Date</flux:menu.radio>
                <flux:menu.radio>Popularity</flux:menu.radio>
            </flux:menu.radio.group>
        </flux:menu.submenu>

        <flux:menu.submenu heading="Medidas">
            <flux:menu.checkbox checked>Draft</flux:menu.checkbox>
            <flux:menu.checkbox checked>Published</flux:menu.checkbox>
            <flux:menu.checkbox>Archived</flux:menu.checkbox>
        </flux:menu.submenu>

        <flux:menu.separator />

        <flux:menu.item variant="danger" icon="trash">Eliminar</flux:menu.item>
    </flux:menu>
</flux:dropdown>



