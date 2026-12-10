<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#0F1F5C] leading-tight">
            {{ __('Panel de Administración') }}
        </h2>
    </x-slot>

    <div class="max-w-[960px] mx-auto py-6 px-4 sm:px-0" x-data="{ 
        tab: '{{ request('tab', 'alumnos') }}', 
        openDelete: false,
        openPersonal: false,
        openEditPadron: false,
        openPassword: false,
        actionUrl: '',
        deleteItemName: '',
        passwordUrl: '',
        passwordUser: '',
        padronForm: { matricula: '', curp: '', nombre_completo: '', correo_institucional: '', carrera_id: '' },
        editarPadron(registro, url) {
            this.padronForm = {
                matricula: registro.matricula,
                curp: registro.curp,
                nombre_completo: registro.nombre_completo,
                correo_institucional: registro.correo_institucional,
                carrera_id: registro.carrera_id ?? ''
            };
            this.actionUrl = url;
            this.openEditPadron = true;
        },
        abrirPassword(nombre, url) {
            this.passwordUser = nombre;
            this.passwordUrl = url;
            this.openPassword = true;
        }
    }">

        @if (session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-800 rounded-xl text-sm font-medium shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-xl text-sm shadow-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="block mb-6 mx-auto border-b border-[#CFE0FF] pb-4 max-w-[400px] text-center">
            <h3 class="block w-full px-4 py-1 text-slate-800 font-bold text-lg">
                Vista General del Sistema
            </h3>
            <p class="text-[#3A4A8C] text-sm mt-1">Gestiona la información global de alumnos, profesores y padrón.</p>
        </div>

        <div class="flex bg-[#CFE0FF]/40 p-1 rounded-xl mb-6">
            <button 
                @click="tab = 'alumnos'" 
                :class="{ 'bg-[#1D3FD1] text-white shadow-sm': tab === 'alumnos', 'text-[#3A4A8C] hover:text-[#0F1F5C]': tab !== 'alumnos' }"
                class="flex-1 px-4 py-2 text-sm font-semibold rounded-lg transition-all">
                Alumnos ({{ count($alumnos) }})
            </button>
            <button 
                @click="tab = 'maestros'" 
                :class="{ 'bg-[#1D3FD1] text-white shadow-sm': tab === 'maestros', 'text-[#3A4A8C] hover:text-[#0F1F5C]': tab !== 'maestros' }"
                class="flex-1 px-4 py-2 text-sm font-semibold rounded-lg transition-all">
                Maestros ({{ count($maestros) }})
            </button>
            <button 
                @click="tab = 'padron'" 
                :class="{ 'bg-[#1D3FD1] text-white shadow-sm': tab === 'padron', 'text-[#3A4A8C] hover:text-[#0F1F5C]': tab !== 'padron' }"
                class="flex-1 px-4 py-2 text-sm font-semibold rounded-lg transition-all">
                Soporte ({{ $padron->total() }})
            </button>
        </div>

        <!-- ALUMNOS -->
        <div x-show="tab === 'alumnos'" x-cloak class="relative flex flex-col w-full h-full text-slate-700 bg-white shadow-md rounded-xl bg-clip-border border border-[#CFE0FF]/50">
            <div class="relative mx-6 mt-6 overflow-hidden text-slate-700 bg-white rounded-none bg-clip-border">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-[#0F1F5C]">Directorio de Alumnos</h3>
                        <p class="text-[#3A4A8C] text-sm">Lista general de estudiantes registrados</p>
                    </div>
                    <div class="flex flex-col gap-2 shrink-0 sm:flex-row">
                        <a href="{{ route('alumnos.create') }}"
                           class="flex select-none items-center gap-2 rounded-lg bg-[#1D3FD1] py-2.5 px-4 text-xs font-semibold text-white shadow-md transition-all hover:bg-[#1631A8]">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4">
                                <path d="M6.25 6.375a4.125 4.125 0 118.25 0 4.125 4.125 0 01-8.25 0zM3.25 19.125a7.125 7.125 0 0114.25 0v.003l-.001.119a.75.75 0 01-.363.63 13.067 13.067 0 01-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 01-.364-.63l-.001-.122zM19.75 7.5a.75.75 0 00-1.5 0v2.25H16a.75.75 0 000 1.5h2.25v2.25a.75.75 0 001.5 0v-2.25H22a.75.75 0 000-1.5h-2.25V7.5z"/>
                            </svg>
                            Agregar Alumno
                        </a>
                    </div>
                </div>
            </div>

            <div class="p-0 overflow-x-auto mt-4">
                <table class="w-full text-left table-auto min-w-max">
                    <thead class="bg-[#EAF2FF] border-b border-[#CFE0FF] text-xs text-[#0F1F5C] uppercase">
                        <tr>
                            <th class="p-4">Alumno</th>
                            <th class="p-4">Matrícula</th>
                            <th class="p-4">Registro</th>
                            <th class="p-4 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($alumnos as $alumno)
                            <tr class="hover:bg-[#EAF2FF]/50 transition-colors">
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-[#CFE0FF] text-[#1D3FD1] font-bold flex items-center justify-center text-sm">
                                            {{ strtoupper(substr($alumno->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-semibold text-[#0F1F5C]">{{ $alumno->name }}</p>
                                            <p class="text-xs text-[#3A4A8C]">{{ $alumno->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4">
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-[#EAF2FF] text-[#1D3FD1]">
                                        {{ $alumno->matricula ?? 'N/A' }}
                                    </span>
                                </td>
                                <td class="p-4 text-sm text-[#3A4A8C]">
                                    {{ $alumno->created_at ? $alumno->created_at->format('d/m/Y') : 'N/A' }}
                                </td>
                                <td class="p-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('alumnos.edit', $alumno->id) }}" class="p-2 text-[#3A4A8C] hover:text-[#1D3FD1] hover:bg-[#EAF2FF] rounded-lg transition-all">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        </a>
                                        <button type="button" 
                                            @click="openDelete = true; actionUrl = '{{ route('alumnos.destroy', $alumno->id) }}'; deleteItemName = '{{ $alumno->name }}'"
                                            class="p-2 text-red-500 hover:text-red-700 hover:bg-red-50 rounded-lg transition-all">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-6 text-center text-[#3A4A8C] text-sm">No hay alumnos registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- MAESTROS -->
        <div x-show="tab === 'maestros'" x-cloak class="relative flex flex-col w-full h-full text-slate-700 bg-white shadow-md rounded-xl bg-clip-border border border-[#CFE0FF]/50">
            <div class="relative mx-6 mt-6 overflow-hidden text-slate-700 bg-white rounded-none bg-clip-border">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-[#0F1F5C]">Directorio de Profesores</h3>
                        <p class="text-[#3A4A8C] text-sm">Lista general de Maestros y personal registrado</p>
                    </div>
                    <div class="flex flex-col gap-2 shrink-0 sm:flex-row">
                        <button type="button" @click="openPersonal = true"
                            class="flex select-none items-center gap-2 rounded-lg bg-[#1D3FD1] py-2.5 px-4 text-xs font-semibold text-white shadow-md transition-all hover:bg-[#1631A8]">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4">
                                <path d="M6.25 6.375a4.125 4.125 0 118.25 0 4.125 4.125 0 01-8.25 0zM3.25 19.125a7.125 7.125 0 0114.25 0v.003l-.001.119a.75.75 0 01-.363.63 13.067 13.067 0 01-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 01-.364-.63l-.001-.122zM19.75 7.5a.75.75 0 00-1.5 0v2.25H16a.75.75 0 000 1.5h2.25v2.25a.75.75 0 001.5 0v-2.25H22a.75.75 0 000-1.5h-2.25V7.5z"/>
                            </svg>
                            Agregar Personal
                        </button>
                    </div>
                </div>
            </div>

            <div class="p-0 overflow-x-auto mt-4">
                <table class="w-full text-left table-auto min-w-max">
                    <thead class="bg-[#EAF2FF] border-b border-[#CFE0FF] text-xs text-[#0F1F5C] uppercase">
                        <tr>
                            <th class="p-4">Profesor</th>
                            <th class="p-4">Rol</th>
                            <th class="p-4">Registro</th>
                            <th class="p-4 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($maestros as $maestro)
                            <tr class="hover:bg-[#EAF2FF]/50 transition-colors">
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-[#CFE0FF] text-[#1D3FD1] font-bold flex items-center justify-center text-sm">
                                            {{ strtoupper(substr($maestro->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-semibold text-[#0F1F5C]">{{ $maestro->name }}</p>
                                            <p class="text-xs text-[#3A4A8C]">{{ $maestro->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4">
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-[#EAF2FF] text-[#1D3FD1]">
                                        {{ ucfirst($maestro->role ?? 'maestro') }}
                                    </span>
                                </td>
                                <td class="p-4 text-sm text-[#3A4A8C]">
                                    {{ $maestro->created_at ? $maestro->created_at->format('d/m/Y') : 'N/A' }}
                                </td>
                                <td class="p-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('alumnos.edit', $maestro->id) }}" class="p-2 text-[#3A4A8C] hover:text-[#1D3FD1] hover:bg-[#EAF2FF] rounded-lg transition-all">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        </a>
                                        <button type="button" 
                                            @click="openDelete = true; actionUrl = '{{ route('alumnos.destroy', $maestro->id) }}'; deleteItemName = '{{ $maestro->name }}'"
                                            class="p-2 text-red-500 hover:text-red-700 hover:bg-red-50 rounded-lg transition-all">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-6 text-center text-[#3A4A8C] text-sm">No hay profesores registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- SOPORTE -->
        <div x-show="tab === 'padron'" x-cloak class="space-y-6">
            <div class="bg-white p-6 shadow-md rounded-xl border border-[#CFE0FF]/50">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                    <div>
                        <h3 class="text-lg font-bold text-[#0F1F5C]">Importar Alumnos desde Excel / CSV</h3>
                        <p class="text-xs text-[#3A4A8C]">Descarga el machote para respetar el orden exacto de las columnas.</p>
                    </div>
                    <a href="{{ route('admin.padron.machote') }}"
                       class="inline-flex items-center gap-2 rounded-lg bg-[#EAF2FF] border border-[#CFE0FF] py-2 px-4 text-xs font-semibold text-[#1D3FD1] hover:bg-[#CFE0FF]/60 transition-all">
                        Descargar Machote (.xlsx)
                    </a>
                </div>

                <form action="{{ route('admin.padron.import') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-[#0F1F5C] mb-1">Carrera (opcional para aplicar a todo el archivo)</label>
                        <select name="carrera_id"
                            class="block w-full rounded-lg border-[#CFE0FF] shadow-sm text-sm text-[#0F1F5C] focus:border-[#1D3FD1] focus:ring-[#1D3FD1]">
                            <option value="">-- Usar el carrera_id indicado dentro del Excel --</option>
                            @foreach ($carreras as $carrera)
                                <option value="{{ $carrera->id }}">
                                    {{ $carrera->nombre }} ({{ $carrera->codigo ?? $carrera->id }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center">
                        <input type="file" name="archivo_excel" accept=".xlsx,.xls,.csv" required
                            class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#EAF2FF] file:text-[#1D3FD1] hover:file:bg-[#CFE0FF]" />
                        <button type="submit"
                                class="shrink-0 rounded-lg bg-[#1D3FD1] py-2.5 px-5 text-xs font-semibold text-white shadow-md hover:bg-[#1631A8] transition-all">
                            Subir Alumnado
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white shadow-md rounded-xl border border-[#CFE0FF]/50 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left table-auto min-w-max text-sm">
                        <thead class="bg-[#EAF2FF] border-b border-[#CFE0FF] text-xs text-[#0F1F5C] uppercase">
                            <tr>
                                <th class="p-4">Matrícula</th>
                                <th class="p-4">Nombre</th>
                                <th class="p-4">CURP</th>
                                <th class="p-4">Correo</th>
                                <th class="p-4">Carrera</th>
                                <th class="p-4">Estado</th>
                                <th class="p-4 text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($padron as $item)
                                <tr class="hover:bg-[#EAF2FF]/50">
                                    <td class="p-4 font-mono text-xs">{{ $item->matricula }}</td>
                                    <td class="p-4 font-semibold text-[#0F1F5C]">{{ $item->nombre_completo }}</td>
                                    <td class="p-4 font-mono text-xs">{{ $item->curp }}</td>
                                    <td class="p-4 text-xs text-[#3A4A8C]">{{ $item->correo_institucional }}</td>
                                    <td class="p-4 text-xs text-[#3A4A8C]">{{ $item->carrera->nombre ?? 'Sin asignar' }}</td>
                                    <td class="p-4">
                                        @if ($item->cuenta_activada)
                                            <span class="px-2.5 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded-full">Activada</span>
                                        @else
                                            <span class="px-2.5 py-1 text-xs font-semibold bg-yellow-100 text-yellow-800 rounded-full">Pendiente</span>
                                        @endif
                                    </td>
                                    <td class="p-4 text-center">
                                        @if (!$item->cuenta_activada)
                                            <button type="button"
                                                @click='editarPadron(@json($item), "{{ route('admin.padron.update', $item->id) }}")'
                                                class="text-xs font-semibold text-[#1D3FD1] hover:underline">
                                                Editar
                                            </button>
                                        @else
                                            <button type="button"
                                                @click='abrirPassword(@json($item->nombre_completo), "{{ route('admin.padron.password', $item->id) }}")'
                                                class="text-xs font-semibold text-amber-600 hover:text-amber-800 hover:underline">
                                                Cambiar Contraseña
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-6 text-center text-[#3A4A8C] text-sm">No hay alumnos registrados en el Soporte.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-slate-100">
                    {{ $padron->appends(['tab' => 'padron'])->links() }}
                </div>
            </div>
        </div>

        
        <div x-show="openDelete" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900 bg-opacity-50 p-4">
            <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6 border border-[#CFE0FF]">
                <h3 class="text-lg font-bold text-[#0F1F5C] mb-2">Confirmar Eliminación</h3>
                <p class="text-sm text-[#3A4A8C] mb-6">
                    ¿Estás seguro de que deseas eliminar a <span class="font-bold text-[#0F1F5C]" x-text="deleteItemName"></span>? Esta acción no se puede deshacer.
                </p>
                <div class="flex justify-end gap-3">
                    <button @click="openDelete = false" type="button" class="px-4 py-2 text-sm text-[#3A4A8C] bg-[#EAF2FF] rounded-lg hover:bg-[#CFE0FF] transition-all">
                        Cancelar
                    </button>
                    <form :action="actionUrl" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 text-sm text-white bg-red-600 rounded-lg hover:bg-red-700 transition-all">
                            Sí, Eliminar
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div x-show="openPersonal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900 bg-opacity-50 p-4">
            <div @click.away="openPersonal = false" class="bg-white rounded-xl shadow-xl w-full max-w-md p-6 border border-[#CFE0FF] space-y-4">
                <div class="flex justify-between items-center border-b border-[#CFE0FF] pb-3">
                    <h3 class="text-lg font-bold text-[#0F1F5C]">Registrar Maestro o Administrador</h3>
                    <button type="button" @click="openPersonal = false" class="text-[#3A4A8C] hover:text-[#0F1F5C] text-xl leading-none">&times;</button>
                </div>

                <form action="{{ route('admin.personal.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3A4A8C]">Nombre Completo</label>
                        <input type="text" name="name" required placeholder="Ej. Dr. Carlos Méndez"
                            class="mt-1 block w-full rounded-lg border-[#CFE0FF] shadow-sm text-sm text-[#0F1F5C] focus:border-[#1D3FD1] focus:ring-[#1D3FD1]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3A4A8C]">Correo Institucional</label>
                        <input type="email" name="email" required placeholder="carlos.mendez@cuautitlan.unam.mx"
                            class="mt-1 block w-full rounded-lg border-[#CFE0FF] shadow-sm text-sm text-[#0F1F5C] focus:border-[#1D3FD1] focus:ring-[#1D3FD1]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3A4A8C]">Rol en el Sistema</label>
                        <select name="role" required
                            class="mt-1 block w-full rounded-lg border-[#CFE0FF] shadow-sm text-sm text-[#0F1F5C] focus:border-[#1D3FD1] focus:ring-[#1D3FD1]">
                            <option value="maestro">Maestro</option>
                            <option value="admin">Administrador</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3A4A8C]">
                            Contraseña <span class="normal-case font-normal text-slate-400">(opcional: si se deja vacía se genera una temporal)</span>
                        </label>
                        <input type="text" name="password" minlength="8" placeholder="Mínimo 8 caracteres o dejar vacío"
                            class="mt-1 block w-full rounded-lg border-[#CFE0FF] shadow-sm text-sm text-[#0F1F5C] focus:border-[#1D3FD1] focus:ring-[#1D3FD1]">
                    </div>

                    <div class="flex justify-end gap-3 pt-3 border-t border-[#CFE0FF]">
                        <button type="button" @click="openPersonal = false"
                            class="px-4 py-2 text-sm font-semibold text-[#3A4A8C] bg-[#EAF2FF] rounded-lg hover:bg-[#CFE0FF] transition-all">
                            Cancelar
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-semibold text-white bg-[#1D3FD1] rounded-lg hover:bg-[#1631A8] transition-all">
                            Crear Cuenta
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div x-show="openEditPadron" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900 bg-opacity-50 p-4">
            <div @click.away="openEditPadron = false" class="bg-white rounded-xl shadow-xl w-full max-w-lg p-6 border border-[#CFE0FF] space-y-4">
                <div class="flex justify-between items-center border-b border-[#CFE0FF] pb-3">
                    <h3 class="text-lg font-bold text-[#0F1F5C]">Editar Registro del Alumno</h3>
                    <button type="button" @click="openEditPadron = false" class="text-[#3A4A8C] hover:text-[#0F1F5C] text-xl leading-none">&times;</button>
                </div>

                <form :action="actionUrl" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3A4A8C]">Matrícula</label>
                        <input type="text" name="matricula" x-model="padronForm.matricula" required
                            class="mt-1 block w-full rounded-lg border-[#CFE0FF] shadow-sm text-sm text-[#0F1F5C] focus:border-[#1D3FD1] focus:ring-[#1D3FD1]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3A4A8C]">Nombre Completo</label>
                        <input type="text" name="nombre_completo" x-model="padronForm.nombre_completo" required
                            class="mt-1 block w-full rounded-lg border-[#CFE0FF] shadow-sm text-sm text-[#0F1F5C] focus:border-[#1D3FD1] focus:ring-[#1D3FD1]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3A4A8C]">CURP (18 caracteres)</label>
                        <input type="text" name="curp" x-model="padronForm.curp" maxlength="18" required
                            class="mt-1 block w-full rounded-lg border-[#CFE0FF] shadow-sm text-sm uppercase text-[#0F1F5C] focus:border-[#1D3FD1] focus:ring-[#1D3FD1]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3A4A8C]">Correo Institucional</label>
                        <input type="email" name="correo_institucional" x-model="padronForm.correo_institucional" required
                            class="mt-1 block w-full rounded-lg border-[#CFE0FF] shadow-sm text-sm text-[#0F1F5C] focus:border-[#1D3FD1] focus:ring-[#1D3FD1]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3A4A8C]">Carrera</label>
                        <select name="carrera_id" x-model="padronForm.carrera_id"
                            class="mt-1 block w-full rounded-lg border-[#CFE0FF] shadow-sm text-sm text-[#0F1F5C] focus:border-[#1D3FD1] focus:ring-[#1D3FD1]">
                            <option value="">-- Selecciona una carrera --</option>
                            @foreach ($carreras as $carrera)
                                <option value="{{ $carrera->id }}">
                                    {{ $carrera->nombre }} ({{ $carrera->codigo ?? $carrera->id }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex justify-end gap-3 pt-3 border-t border-[#CFE0FF]">
                        <button type="button" @click="openEditPadron = false"
                            class="px-4 py-2 text-sm font-semibold text-[#3A4A8C] bg-[#EAF2FF] rounded-lg hover:bg-[#CFE0FF] transition-all">
                            Cancelar
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-semibold text-white bg-[#1D3FD1] rounded-lg hover:bg-[#1631A8] transition-all">
                            Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div x-show="openPassword" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900 bg-opacity-50 p-4">
            <div @click.away="openPassword = false" class="bg-white rounded-xl shadow-xl w-full max-w-md p-6 border border-[#CFE0FF] space-y-4">
                <div class="flex justify-between items-center border-b border-[#CFE0FF] pb-3">
                    <h3 class="text-lg font-bold text-[#0F1F5C]">Restablecer Contraseña</h3>
                    <button type="button" @click="openPassword = false" class="text-[#3A4A8C] hover:text-[#0F1F5C] text-xl leading-none">&times;</button>
                </div>

                <p class="text-sm text-[#3A4A8C]">
                    Asignar nueva contraseña de acceso para <span class="font-bold text-[#0F1F5C]" x-text="passwordUser"></span>:
                </p>

                <form :action="passwordUrl" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3A4A8C]">Nueva Contraseña</label>
                        <input type="password" name="password" minlength="8" required placeholder="Mínimo 8 caracteres"
                            class="mt-1 block w-full rounded-lg border-[#CFE0FF] shadow-sm text-sm text-[#0F1F5C] focus:border-[#1D3FD1] focus:ring-[#1D3FD1]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-[#3A4A8C]">Confirmar Nueva Contraseña</label>
                        <input type="password" name="password_confirmation" minlength="8" required placeholder="Repite la contraseña"
                            class="mt-1 block w-full rounded-lg border-[#CFE0FF] shadow-sm text-sm text-[#0F1F5C] focus:border-[#1D3FD1] focus:ring-[#1D3FD1]">
                    </div>

                    <div class="flex justify-end gap-3 pt-3 border-t border-[#CFE0FF]">
                        <button type="button" @click="openPassword = false"
                            class="px-4 py-2 text-sm font-semibold text-[#3A4A8C] bg-[#EAF2FF] rounded-lg hover:bg-[#CFE0FF] transition-all">
                            Cancelar
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-semibold text-white bg-amber-600 rounded-lg hover:bg-amber-700 transition-all">
                            Actualizar Contraseña
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>