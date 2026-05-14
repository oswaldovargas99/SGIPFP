<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-800">
                    Usuarios del sistema
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Consulta y administración de usuarios registrados en SGIPFP.
                </p>
            </div>

            <a href="{{ route('administrador.usuarios.create') }}"
               class="px-5 py-2.5 bg-slate-800 text-white text-xs font-semibold uppercase tracking-wide hover:bg-slate-700 transition">
                + Nuevo usuario
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-5 bg-white border-l-4 border-emerald-600 px-5 py-4 text-sm text-emerald-800 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white border border-slate-200 shadow-sm">

                <div class="px-6 py-5 border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">
                            Listado general
                        </h3>
                        <p class="text-sm text-slate-500">
                            Total de usuarios: {{ $usuarios->total() }}
                        </p>
                    </div>

                    <span class="text-xs font-semibold text-slate-500 uppercase">
                        Administración
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">

                        <thead>
                            <tr class="bg-slate-100 border-b border-slate-200 text-slate-700">
                                <th class="px-6 py-4 text-left font-semibold">ID</th>
                                <th class="px-6 py-4 text-left font-semibold">Código</th>
                                <th class="px-6 py-4 text-left font-semibold">Usuario</th>
                                <th class="px-6 py-4 text-left font-semibold">Correo</th>
                                <th class="px-6 py-4 text-center font-semibold">Rol</th>
                                <th class="px-6 py-4 text-center font-semibold">Estatus</th>
                                <th class="px-6 py-4 text-center font-semibold">Acciones</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse($usuarios as $usuario)
                                <tr class="hover:bg-slate-50">

                                    <td class="px-6 py-4 text-slate-700">
                                        {{ $usuario->id }}
                                    </td>

                                    <td class="px-6 py-4 font-semibold text-slate-800">
                                        {{ $usuario->codigo }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-slate-800">
                                            {{ $usuario->name }}
                                        </div>
                                        <div class="text-xs text-slate-400">
                                            Registro: {{ $usuario->created_at->format('d/m/Y') }}
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-slate-600">
                                        {{ $usuario->email ?? 'Sin correo registrado' }}
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        @switch($usuario->rol)
                                            @case(1)
                                                <span class="px-3 py-1 text-xs font-semibold bg-slate-100 text-slate-700">
                                                    Usuario
                                                </span>
                                            @break

                                            @case(2)
                                                <span class="px-3 py-1 text-xs font-semibold bg-blue-50 text-blue-700">
                                                    Coordinador
                                                </span>
                                            @break

                                            @case(3)
                                                <span class="px-3 py-1 text-xs font-semibold bg-indigo-50 text-indigo-700">
                                                    Administrador
                                                </span>
                                            @break
                                        @endswitch
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        @if($usuario->activo)
                                            <span class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700">
                                                <span class="w-2 h-2 bg-emerald-600 rounded-full"></span>
                                                Activo
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 text-xs font-semibold text-red-700">
                                                <span class="w-2 h-2 bg-red-600 rounded-full"></span>
                                                Inactivo
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-3 text-xs font-semibold">

                                            <a href="{{ route('administrador.usuarios.show', $usuario) }}"
                                               class="text-slate-600 hover:text-slate-900">
                                                Ver
                                            </a>

                                            <a href="{{ route('administrador.usuarios.edit', $usuario) }}"
                                               class="text-indigo-600 hover:text-indigo-900">
                                                Editar
                                            </a>

                                            <form action="{{ route('administrador.usuarios.estatus', $usuario) }}"
                                                  method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="text-amber-600 hover:text-amber-900">
                                                    {{ $usuario->activo ? 'Desactivar' : 'Activar' }}
                                                </button>
                                            </form>

                                            <form action="{{ route('administrador.usuarios.destroy', $usuario) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('¿Deseas eliminar este usuario?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="text-red-600 hover:text-red-900">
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