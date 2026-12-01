<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Padrón Institucional de Alumnos
        </h2>
    </x-slot>

    <div class="py-8" x-data="{
        openEdit: false,
        actionUrl: '',
        form: {
            matricula: '',
            curp: '',
            nombre_completo: '',
            correo_institucional: '',
            carrera_id: ''
        },
        editar(registro, url) {
            this.form = {
                matricula: registro.matricula,
                curp: registro.curp,
                nombre_completo: registro.nombre_completo,
                correo_institucional: registro.correo_institucional,
                carrera_id: registro.carrera_id ?? ''
            };
            this.actionUrl = url;
            this.openEdit = true;
        }
    }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white p-6 shadow sm:rounded-lg">
                <h3 class="text-lg font-medium text-gray-900 mb-2">Importar alumnos desde Excel / CSV</h3>
                <p class="text-sm text-gray-600 mb-4">
                    La primera fila debe contener exactamente los encabezados: 
                    <code class="bg-gray-100 px-1 rounded">matricula</code>, 
                    <code class="bg-gray-100 px-1 rounded">curp</code>, 
                    <code class="bg-gray-100 px-1 rounded">nombre_completo</code>, 
                    <code class="bg-gray-100 px-1 rounded">correo_institucional</code>, 
                    <code class="bg-gray-100 px-1 rounded">carrera_id</code>.
                </p>

                <form action="{{ route('admin.padron.import') }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-4 items-start sm:items-center">
                    @csrf
                    <input type="file" name="archivo_excel" accept=".xlsx,.xls,.csv" required
                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" />
                    
                    <x-button type="submit">
                        Subir Padrón
                    </x-button>
                </form>
            </div>

            <div class="bg-white p-6 shadow sm:rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left font-medium text-gray-500">Matrícula</th>
                            <th class="px-4 py-2 text-left font-medium text-gray-500">Nombre</th>
                            <th class="px-4 py-2 text-left font-medium text-gray-500">CURP</th>
                            <th class="px-4 py-2 text-left font-medium text-gray-500">Correo</th>
                            <th class="px-4 py-2 text-left font-medium text-gray-500">Estado</th>
                            <th class="px-4 py-2 text-right font-medium text-gray-500">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($padron as $item)
                            <tr>
                                <td class="px-4 py-2 font-mono">{{ $item->matricula }}</td>
                                <td class="px-4 py-2">{{ $item->nombre_completo }}</td>
                                <td class="px-4 py-2 font-mono">{{ $item->curp }}</td>
                                <td class="px-4 py-2">{{ $item->correo_institucional }}</td>
                                <td class="px-4 py-2">
                                    @if ($item->cuenta_activada)
                                        <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded-full">Activada</span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-semibold bg-yellow-100 text-yellow-800 rounded-full">Pendiente</span>
                                    @endif
                                </td>
                                <td class="px-4 py-2 whitespace-nowrap text-right font-medium">
                                    @if (!$item->cuenta_activada)
                                        <button type="button"
                                            @click='editar(@json($item), "{{ route('admin.padron.update', $item->id) }}")'
                                            class="text-indigo-600 hover:text-indigo-900 font-semibold">
                                            Editar
                                        </button>
                                    @else
                                        <span class="text-gray-400 text-xs">Bloqueado</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-4 text-center text-gray-500">No hay alumnos registrados en el padrón.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $padron->links() }}
                </div>
            </div>

        </div>

        <div x-show="openEdit" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">
            <div @click.away="openEdit = false" class="bg-white rounded-lg shadow-xl max-w-lg w-full p-6 space-y-4">
                <div class="flex justify-between items-center border-b pb-3">
                    <h3 class="text-lg font-semibold text-gray-900">Editar Registro del Padrón</h3>
                    <button type="button" @click="openEdit = false" class="text-gray-400 hover:text-gray-600 text-xl leading-none">&times;</button>
                </div>

                <form :action="actionUrl" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Matrícula</label>
                        <input type="text" name="matricula" x-model="form.matricula" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nombre Completo</label>
                        <input type="text" name="nombre_completo" x-model="form.nombre_completo" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">CURP (18 caracteres)</label>
                        <input type="text" name="curp" x-model="form.curp" maxlength="18" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm uppercase focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Correo Institucional</label>
                        <input type="email" name="correo_institucional" x-model="form.correo_institucional" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Carrera</label>
                        <select name="carrera_id" x-model="form.carrera_id"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">-- Sin asignar --</option>
                            @foreach ($carreras as $carrera)
                                <option value="{{ $carrera->id }}">{{ $carrera->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex justify-end gap-3 pt-3 border-t">
                        <button type="button" @click="openEdit = false"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200">
                            Cancelar
                        </button>
                        <x-button type="submit">
                            Guardar Cambios
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>