<x-admin-layout title="Pacientes | OPYP System" :breadcrumbs="[
    [
        'name' => 'Dashboard',
        'href' => route('admin.dashboard'),
    ],
    [
        'name' => 'Pacientes',
        'href' => route('admin.pacientes.index'),
    ],
    [
        'name' => 'Crear Paciente',
    ],
]">

    <div class="max-w-7xl mx-auto py-6" x-data="pacienteForm()">

        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700 rounded-xl shadow-sm p-6">

            <div class="flex gap-2 mb-6">
                <flux:icon.user-circle />
                <h2 class="text-xl font-semibold text-zinc-800 dark:text-zinc-200 ">
                    Registrar Nuevo Paciente
                </h2>
            </div>

            <form action="{{ route('admin.pacientes.store') }}" method="POST" class="space-y-8">
                @csrf

                {{-- ===============================
                1. TIPO DE PACIENTE
            ================================= --}}
                <div>
                    <h3 class="text-lg font-medium mb-4">1. Tipo de Paciente</h3>

                    <flux:separator class="mb-5" />

                    <div class="grid md:grid-cols-3 gap-4">

                        {{-- Tipo de Paciente --}}
                        <div>
                            <label class="block text-sm font-medium mb-1">Tipo *</label>
                            <select name="tipo_paciente" x-model="tipo_paciente"
                                class="w-full rounded-lg border-zinc-300 dark:border-zinc-700">
                                <option value="">Seleccione…</option>
                                <option value="Regular">Regular</option>
                                <option value="Donación">Donación</option>
                                <option value="Recomendado">Recomendado</option>
                                <option value="Estado | ES SALUD">Estado | ES SALUD</option>
                                <option value="Estado | MINSA">Estado | MINSA</option>
                            </select>
                        </div>

                        {{-- Presenta Amputación --}}
                        <div>
                            <label class="block text-sm font-medium mb-1">¿Presenta Amputación? *</label>
                            <select name="presenta_amputacion" x-model="presenta_amputacion"
                                class="w-full rounded-lg border-zinc-300 dark:border-zinc-700">
                                <option value="1">Sí</option>
                                <option value="0">No</option>
                            </select>
                        </div>

                        {{-- Mayor Edad --}}
                        <div>
                            <label class="block text-sm font-medium mb-1">Mayor de Edad *</label>
                            <select name="mayor_edad" x-model="mayor_edad"
                                class="w-full rounded-lg border-zinc-300 dark:border-zinc-700">
                                <option value="1">Sí</option>
                                <option value="0">No</option>
                            </select>
                        </div>

                    </div>

                    {{-- 🔵 SI ES REGULAR → FINANCIAMIENTO --}}
                    <template x-if="tipo_paciente === 'Regular'">
                        <div class="grid md:grid-cols-3 gap-4 mt-4">

                            <div>
                                <label class="block text-sm font-medium mb-1">¿Autofinanciado? *</label>
                                <select name="autofinanciado" x-model="autofinanciado"
                                    class="w-full rounded-lg border-zinc-300 dark:border-zinc-700">
                                    <option value="1">Sí</option>
                                    <option value="0">No</option>
                                </select>
                            </div>

                            {{-- Si NO autofinanciado --}}
                            <template x-if="autofinanciado == 0">
                                <div class="md:col-span-2 grid grid-cols-2 gap-4">

                                    <div>
                                        <label class="block text-sm font-medium mb-1">Entidad</label>
                                        <input type="text" name="fin_entidad"
                                            class="w-full rounded-lg border-zinc-300 dark:border-zinc-700">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium mb-1">Nombre Contacto</label>
                                        <input type="text" name="fin_nombre_contacto"
                                            class="w-full rounded-lg border-zinc-300 dark:border-zinc-700">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium mb-1">Teléfono</label>
                                        <input type="text" name="fin_telefono_contacto"
                                            class="w-full rounded-lg border-zinc-300 dark:border-zinc-700">
                                    </div>

                                </div>
                            </template>

                        </div>
                    </template>

                    {{-- 🔵 SI ES ESTADO → HOSPITAL --}}
                    <template x-if="tipo_paciente === 'Estado | ES SALUD' || tipo_paciente === 'Estado | MINSA'">
                        <div class="grid md:grid-cols-2 gap-4 mt-4">

                            <div>
                                <flux:field>
                                    <flux:label>Hospital *</flux:label>
                                    <flux:input />
                                    <flux:error name="fin_hospital" />
                                </flux:field>
                                {{-- <label class="block text-sm font-medium mb-1"></label>
                                <input type="text" name="fin_hospital"
                                    class="w-full rounded-lg border-zinc-300 dark:border-zinc-700"> --}}
                            </div>

                        </div>
                    </template>

                </div>

                {{-- ===============================
                2. DATOS PERSONALES
            ================================= --}}
                <div>
                    <h3 class="text-lg font-medium mb-4">2. Datos Personales</h3>

                    <flux:separator class="mb-5" />

                    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-4">

                        <flux:field>
                            <flux:label badge="Required">Nombres</flux:label>
                            <flux:input type="text" name="nombres" value="{{ old('nombres') }}" />
                            <flux:error name="nombres" />
                        </flux:field>

                        <flux:field>
                            <flux:label badge="Required">Apellidos</flux:label>
                            <flux:input type="text" name="apellidos" value="{{ old('apellidos') }}" />
                            <flux:error name="apellidos" />
                        </flux:field>

                        <flux:field>
                            <flux:label badge="Required">Identificación</flux:label>
                            <flux:input type="text" name="dni" value="{{ old('dni') }}" />
                            <flux:error name="dni" />
                        </flux:field>

                        <flux:field>
                            <flux:label badge="Required">Edad</flux:label>
                            <flux:input type="number" name="edad" value="{{ old('edad') }}" />
                            <flux:error name="edad" />
                        </flux:field>

                        <flux:field>
                            <flux:label badge="Required">Género</flux:label>
                            <flux:select name="genero">
                                <option value="">Seleccione…</option>
                                <option value="Masculino">Masculino</option>
                                <option value="Femenino">Femenino</option>
                                <option value="Otro">Otro</option>
                            </flux:select>
                            <flux:error name="genero" />
                        </flux:field>

                        <flux:field>
                            <flux:label badge="Required">Teléfono</flux:label>
                            <flux:input type="text" name="contacto" value="{{ old('contacto') }}" />
                            <flux:error name="contacto" />
                        </flux:field>

                        <flux:field>
                            <flux:label badge="Required">Fecha Nacimiento</flux:label>
                            <flux:input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}" />
                            <flux:error name="fecha_nacimiento" />
                        </flux:field>

                        <flux:field>
                            <flux:label badge="Required">Sede *</flux:label>
                            <flux:select name="sede_atencion">
                                <option value="">Seleccione…</option>
                                <option value="LIMA">Lima</option>
                                <option value="AREQUIPA">Arequipa</option>
                                <option value="CHICLAYO">Chiclayo</option>
                                <option value="PIURA">Piura</option>
                            </flux:select>
                            <flux:error name="sede" />
                        </flux:field>

                    </div>

                    {{-- Dirección --}}
                    <div class="grid md:grid-cols-3 lg:grid-cols-4 gap-4 mt-4">
                        <flux:field>
                            <flux:label badge="Required">Dirección</flux:label>
                            <flux:input type="text" name="direccion" value="{{ old('direccion') }}" />
                            <flux:error name="direccion" />
                        </flux:field>

                        <flux:field>
                            <flux:label badge="Required">Distrito</flux:label>
                            <flux:input type="text" name="distrito" value="{{ old('distrito') }}" />
                            <flux:error name="distrito" />
                        </flux:field>

                        <flux:field>
                            <flux:label badge="Required">Departamento</flux:label>
                            <flux:input type="text" name="departamento" value="{{ old('departamento') }}" />
                            <flux:error name="departamento" />
                        </flux:field>

                        <flux:field>
                            <flux:label badge="Required">Nacionalidad</flux:label>
                            <flux:input type="text" name="nacionalidad" value="{{ old('nacionalidad') }}" />
                            <flux:error name="nacionalidad" />
                        </flux:field>

                    </div>

                    {{-- Nacionalidad y Correo --}}
                    <div class="grid md:grid-cols-2 gap-4 mt-4">
                        
                        <flux:field>
                            <flux:label>Correo</flux:label>
                            <flux:input type="email" name="correo" value="{{ old('correo') }}" />
                            <flux:error name="correo" />
                        </flux:field>
                    </div>

                    {{-- 🔵 Apoderado --}}
                    <template x-if="mayor_edad == 0">
                        <div class="mt-6 border-t pt-4">
                            <h4 class="text-md font-medium mb-2">Datos del Apoderado</h4>

                            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-4">

                                <flux:field>
                                    <flux:label>Nombres</flux:label>
                                    <flux:input type="text" name="apo_nombres" value="{{ old('apo_nombres') }}" />
                                    <flux:error name="apo_nombres" />
                                </flux:field>

                                <flux:field>
                                    <flux:label>Apellidos</flux:label>
                                    <flux:input type="text" name="apo_apellidos" value="{{ old('apo_apellidos') }}" />
                                    <flux:error name="apo_apellidos" />
                                </flux:field>

                                <flux:field>
                                    <flux:label>DNI</flux:label>
                                    <flux:input type="text" name="apo_dni" value="{{ old('apo_dni') }}" />
                                    <flux:error name="apo_dni" />
                                </flux:field>

                                <flux:field>
                                    <flux:label>Vínculo</flux:label>
                                    <flux:input type="text" name="apo_vinculo" value="{{ old('apo_vinculo') }}" />
                                    <flux:error name="apo_vinculo" />
                                </flux:field>

                            </div>
                        </div>
                    </template>
                </div>


                {{-- ===============================
                3. DATOS TÉCNICOS (Solo si amputado)
            ================================= --}}
                <template x-if="presenta_amputacion == 1">
                    <div>
                        <h3 class="text-lg font-medium mb-4">Datos Técnicos</h3>

                        <div class="grid md:grid-cols-3 gap-4">

                            <div>
                                <label class="text-sm">¿Usa Prótesis?</label>
                                <select name="usa_protesis"
                                    class="w-full rounded-lg border-zinc-300 dark:border-zinc-700">
                                    <option value="1">Sí</option>
                                    <option value="0">No</option>
                                </select>
                            </div>

                            <div>
                                <label class="text-sm">Enfermedad Preexistente</label>
                                <input type="text" name="enfermedad_preexistente"
                                    class="w-full rounded-lg border-zinc-300 dark:border-zinc-700">
                            </div>

                            <div>
                                <label class="text-sm">Tiempo de Amputación</label>
                                <select name="tiempo_amputacion"
                                    class="w-full rounded-lg border-zinc-300 dark:border-zinc-700">
                                    <option value="Sin amputacion">Sin amputación</option>
                                    <option value="0 - 4 meses">0 - 4 meses</option>
                                    <option value="4 - 8 meses">4 - 8 meses</option>
                                    <option value="8 - 12 meses">8 - 12 meses</option>
                                    <option value="1 - 3 años">1 - 3 años</option>
                                </select>
                            </div>

                            <div>
                                <label class="text-sm">Motivo de Amputación</label>
                                <select name="motivo_amputacion"
                                    class="w-full rounded-lg border-zinc-300 dark:border-zinc-700">
                                    <option value="">Seleccione…</option>
                                    <option value="Accidente">Accidente</option>
                                    <option value="Congénito">Congénito</option>
                                    <option value="Enfermedad">Enfermedad</option>
                                </select>
                            </div>

                        </div>

                    </div>
                </template>


                {{-- ===============================
                4. REFERENCIAS
            ================================= --}}
                <div>
                    <h3 class="text-lg font-medium mb-4">Referencias</h3>

                    <div class="grid md:grid-cols-2 gap-4">

                        <div>
                            <label class="text-sm">Vendedor / Recomendado</label>
                            <input type="text" name="vendedor_recomendado"
                                class="w-full rounded-lg border-zinc-300 dark:border-zinc-700">
                        </div>

                        <div>
                            <label class="text-sm">Canal de Referencia</label>
                            <input type="text" name="canal_referencia"
                                class="w-full rounded-lg border-zinc-300 dark:border-zinc-700">
                        </div>

                    </div>

                    <div class="mt-4">
                        <label class="text-sm">Observaciones</label>
                        <textarea name="observaciones" rows="3" class="w-full rounded-lg border-zinc-300 dark:border-zinc-700"></textarea>
                    </div>
                </div>


                {{-- ===============================
                BOTONES
            ================================= --}}
                <div class="flex justify-end gap-3 pt-4 border-t border-zinc-200 dark:border-zinc-700">

                    <a href="{{ route('admin.pacientes.index') }}"
                        class="px-4 py-2 rounded-lg border border-zinc-300 dark:border-zinc-700 hover:bg-zinc-100 dark:hover:bg-zinc-800">
                        Cancelar
                    </a>

                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                        Guardar Paciente
                    </button>

                </div>

            </form>
        </div>

    </div>
    {{-- Alpine.js state --}}
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('pacienteForm', () => ({
                tipo_paciente: '',
                presenta_amputacion: 1,
                mayor_edad: 1,
                autofinanciado: 1,
            }))
        })
    </script>

</x-admin-layout>
