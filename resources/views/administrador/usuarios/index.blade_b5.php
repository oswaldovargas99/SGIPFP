<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-800">
                    Gestión de Usuarios
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Administración de usuarios, roles y estatus de acceso al sistema.
                </p>
            </div>

            <a href="{{ route('administrador.usuarios.create') }}"
               class="px-5 py-2.5 bg-[#12344D] text-white text-xs font-semibold uppercase tracking-wide hover:bg-[#0f2a3d] transition">
                Nuevo Usuario
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-[1500px] mx-auto px-6">

            @if(session('success'))
                <div class="mb-5 bg-white border-l-4 border-green-600 px-5 py-4 text-sm text-green-800 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white border border-slate-200 shadow-sm">

                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">
                            Listado de usuarios registrados
                        </h3>
                        <p class="text-sm text-slate-500">
                            Total de registros: {{ $usuarios->total() }}
                        </p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">

                        <thead class="bg-[#12344D] text-white">
                            <tr>
                                <th class="px-5 py-4 text-left font-semibold uppercase text-xs">ID</th>
                                <th class="px-5 py-4 text-left font-semibold uppercase text-xs">Código</th>
                                <th class="px-5 py-4 text-left font-semibold uppercase text-xs">Nombre</th>
                                <th class="px-5 py-4 text-left font-semibold uppercase text-xs">Correo</th>
                                <th class="px-5 py-4 text-center font-semibold uppercase text-xs">Rol</th>
                                <th class="px-5 py-4 text-center font-semibold uppercase text-xs">Estatus</th>
                                <th class="px-5 py-4 text-center font-semibold uppercase text-xs">Registro</th>
                                <th class="px-5 py-4 text-center font-semibold uppercase text-xs">Acciones</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse($usuarios as $usuario)
                                <tr class="hover:bg-slate-50 transition">

                                    <td class="px-5 py-4 text-slate-700">
                                        {{ $usuario->id }}
                                    </td>

                                    <td class="px-5 py-4 font-semibold text-slate-800">
                                        {{ $usuario->codigo }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-800">
                                        {{ $usuario->name }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $usuario->email ?? 'Sin correo' }}
                                    </td>

                                    <td class="px-5 py-4 text-center">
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

                                    <td class="px-5 py-4 text-center">
                                        @if($usuario->activo)
                                            <span class="text-xs font-semibold text-green-700">
                                                Activo
                                            </span>
                                        @else
                                            <span class="text-xs font-semibold text-red-700">
                                                Inactivo
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4 text-center text-slate-600">
                                        {{ $usuario->created_at->format('d/m/Y') }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-center gap-2">

                                            <a href="{{ route('administrador.usuarios.show', $usuario) }}"
                                               class="px-3 py-1.5 text-xs font-semibold border border-slate-300 text-slate-700 hover:bg-slate-100">
                                                Ver
                                            </a>

                                            <a href="{{ route('administrador.usuarios.edit', $usuario) }}"
                                               class="px-3 py-1.5 text-xs font-semibold border border-blue-300 text-blue-700 hover:bg-blue-50">
                                                Editar
                                            </a>

                                            <form action="{{ route('administrador.usuarios.estatus', $usuario) }}"
                                                  method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="px-3 py-1.5 text-xs font-semibold border border-amber-300 text-amber-700 hover:bg-amber-50">
                                                    {{ $usuario->activo ? 'Desactivar' : 'Activar' }}
                                                </button>
                                            </form>

                                            <form action="{{ route('administrador.usuarios.destroy', $usuario) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('¿Deseas eliminar este usuario?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="px-3 py-1.5 text-xs font-semibold border border-red-300 text-red-700 hover:bg-red-50">
                                                    Eliminar
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-10 text-center text-slate-500">
                                        No existen usuarios registrados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <div class="px-6 py-4 border-t border-slate-200 bg-slate-50 flex items-center justify-between">
                    <div class="text-sm text-slate-500">
                        Mostrando {{ $usuarios->firstItem() }} - {{ $usuarios->lastItem() }}
                        de {{ $usuarios->total() }} registros
                    </div>

                    <div>
                        {{ $usuarios->links() }}
                    </div>
                </div>

            </div>

        </div>
    </div>

</x-app-layout>