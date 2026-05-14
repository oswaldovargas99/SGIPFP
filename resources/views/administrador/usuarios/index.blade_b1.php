<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Gestión de Usuarios
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Administración de cuentas, roles y estatus del sistema SGIPFP.
                </p>
            </div>

            <a href="{{ route('administrador.usuarios.create') }}"
               class="inline-flex items-center gap-2 px-5 py-3 bg-indigo-600 text-white text-xs font-bold uppercase tracking-wider rounded-md hover:bg-indigo-700 transition shadow-sm">
                <span>+</span>
                Nuevo Usuario
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 border-l-4 border-green-600 bg-green-50 text-green-800 px-5 py-4 rounded-md shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white border border-slate-200 rounded-lg p-5 shadow-sm">
                    <p class="text-xs uppercase text-slate-500 font-semibold">Total usuarios</p>
                    <p class="text-3xl font-bold text-slate-800 mt-2">{{ $usuarios->total() }}</p>
                </div>

                <div class="bg-white border border-slate-200 rounded-lg p-5 shadow-sm">
                    <p class="text-xs uppercase text-slate-500 font-semibold">Módulo</p>
                    <p class="text-lg font-bold text-slate-800 mt-2">Administración</p>
                </div>

                <div class="bg-white border border-slate-200 rounded-lg p-5 shadow-sm">
                    <p class="text-xs uppercase text-slate-500 font-semibold">Acceso</p>
                    <p class="text-lg font-bold text-slate-800 mt-2">Roles</p>
                </div>

                <div class="bg-white border border-slate-200 rounded-lg p-5 shadow-sm">
                    <p class="text-xs uppercase text-slate-500 font-semibold">Estado</p>
                    <p class="text-lg font-bold text-slate-800 mt-2">Activo / Inactivo</p>
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-lg shadow-sm overflow-hidden">

                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50">
                    <h3 class="text-base font-bold text-slate-800">
                        Listado de usuarios registrados
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">

                        <thead class="bg-slate-800 text-white">
                            <tr>
                                <th class="px-5 py-4 text-left font-semibold">ID</th>
                                <th class="px-5 py-4 text-left font-semibold">Código</th>
                                <th class="px-5 py-4 text-left font-semibold">Nombre</th>
                                <th class="px-5 py-4 text-left font-semibold">Correo</th>
                                <th class="px-5 py-4 text-center font-semibold">Rol</th>
                                <th class="px-5 py-4 text-center font-semibold">Estatus</th>
                                <th class="px-5 py-4 text-center font-semibold">Acciones</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @forelse($usuarios as $usuario)
                                <tr class="hover:bg-slate-50 transition">

                                    <td class="px-5 py-4 font-semibold text-slate-700">
                                        {{ $usuario->id }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-700">
                                        {{ $usuario->codigo }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <div class="font-semibold text-slate-800">
                                            {{ $usuario->name }}
                                        </div>
                                        <div class="text-xs text-slate-400">
                                            Registrado: {{ $usuario->created_at->format('d/m/Y') }}
                                        </div>
                                    </td>

                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $usuario->email ?? 'Sin correo' }}
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        @switch($usuario->rol)
                                            @case(1)
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                                    Usuario
                                                </span>
                                            @break

                                            @case(2)
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                                    Coordinador
                                                </span>
                                            @break

                                            @case(3)
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                                    Administrador
                                                </span>
                                            @break
                                        @endswitch
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        @if($usuario->activo)
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                                Activo
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                                Inactivo
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-center gap-2 flex-wrap">

                                            <a href="{{ route('administrador.usuarios.show', $usuario) }}"
                                               class="px-3 py-2 rounded-md bg-slate-100 text-slate-700 text-xs font-semibold hover:bg-slate-200">
                                                Ver
                                            </a>

                                            <a href="{{ route('administrador.usuarios.edit', $usuario) }}"
                                               class="px-3 py-2 rounded-md bg-indigo-100 text-indigo-700 text-xs font-semibold hover:bg-indigo-200">
                                                Editar
                                            </a>

                                            <form action="{{ route('administrador.usuarios.estatus', $usuario) }}"
                                                  method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="px-3 py-2 rounded-md bg-amber-100 text-amber-700 text-xs font-semibold hover:bg-amber-200">
                                                    {{ $usuario->activo ? 'Desactivar' : 'Activar' }}
                                                </button>
                                            </form>

                                            <form action="{{ route('administrador.usuarios.destroy', $usuario) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('¿Deseas eliminar este usuario?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="px-3 py-2 rounded-md bg-red-100 text-red-700 text-xs font-semibold hover:bg-red-200">
                                                    Eliminar
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center text-slate-500">
                                        No existen usuarios registrados.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">
                    {{ $usuarios->links() }}
                </div>

            </div>

        </div>
    </div>

</x-app-layout>