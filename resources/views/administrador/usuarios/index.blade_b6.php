<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">
                Gestión de Usuarios
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Administración de cuentas, roles y estatus del sistema SGIPFP.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-6">

            <div class="bg-white border-t-4 border-[#1f3b8f] shadow-sm mb-6 px-6 py-5">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-slate-900">
                            Usuarios registrados
                        </h3>
                        <p class="text-sm text-slate-500 mt-1">
                            Total general: {{ $usuarios->total() }} registros
                        </p>
                    </div>

                    <a href="{{ route('administrador.usuarios.create') }}"
                       class="px-5 py-3 bg-[#1f3b8f] text-white text-xs font-bold uppercase tracking-wider hover:bg-[#162d70] transition">
                        Nuevo Usuario
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="mb-6 bg-white border-l-4 border-[#0b7f55] px-5 py-4 text-sm text-[#0b7f55] shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm overflow-hidden">

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">

                        <thead class="bg-slate-100 border-b border-slate-200">
                            <tr>
                                <th class="px-5 py-4 text-left font-bold text-slate-700 uppercase text-xs">ID</th>
                                <th class="px-5 py-4 text-left font-bold text-slate-700 uppercase text-xs">Código</th>
                                <th class="px-5 py-4 text-left font-bold text-slate-700 uppercase text-xs">Nombre</th>
                                <th class="px-5 py-4 text-left font-bold text-slate-700 uppercase text-xs">Correo</th>
                                <th class="px-5 py-4 text-center font-bold text-slate-700 uppercase text-xs">Rol</th>
                                <th class="px-5 py-4 text-center font-bold text-slate-700 uppercase text-xs">Estatus</th>
                                <th class="px-5 py-4 text-center font-bold text-slate-700 uppercase text-xs">Acciones</th>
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

                                    <td class="px-5 py-4 text-slate-900 font-medium">
                                        {{ $usuario->name }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $usuario->email ?? 'Sin correo' }}
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        @switch($usuario->rol)
                                            @case(1)
                                                <span class="px-3 py-1 text-xs font-semibold bg-blue-50 text-[#1f3b8f]">
                                                    Usuario
                                                </span>
                                            @break

                                            @case(2)
                                                <span class="px-3 py-1 text-xs font-semibold bg-indigo-50 text-[#4836c7]">
                                                    Coordinador
                                                </span>
                                            @break

                                            @case(3)
                                                <span class="px-3 py-1 text-xs font-semibold bg-green-50 text-[#0b7f55]">
                                                    Administrador
                                                </span>
                                            @break
                                        @endswitch
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        @if($usuario->activo)
                                            <span class="text-xs font-bold text-[#0b7f55]">
                                                Activo
                                            </span>
                                        @else
                                            <span class="text-xs font-bold text-red-700">
                                                Inactivo
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-center gap-2">

                                            <a href="{{ route('administrador.usuarios.show', $usuario) }}"
                                               class="px-3 py-2 text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200">
                                                Ver
                                            </a>

                                            <a href="{{ route('administrador.usuarios.edit', $usuario) }}"
                                               class="px-3 py-2 text-xs font-semibold bg-blue-50 text-[#1f3b8f] hover:bg-blue-100">
                                                Editar
                                            </a>

                                            <form action="{{ route('administrador.usuarios.estatus', $usuario) }}"
                                                  method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="px-3 py-2 text-xs font-semibold bg-orange-50 text-orange-700 hover:bg-orange-100">
                                                    {{ $usuario->activo ? 'Desactivar' : 'Activar' }}
                                                </button>
                                            </form>

                                            <form action="{{ route('administrador.usuarios.destroy', $usuario) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('¿Deseas eliminar este usuario?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="px-3 py-2 text-xs font-semibold bg-red-50 text-red-700 hover:bg-red-100">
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

                <div class="px-6 py-4 border-t border-slate-200 bg-slate-50 flex items-center justify-between">
                    <p class="text-sm text-slate-500">
                        Mostrando {{ $usuarios->firstItem() ?? 0 }} -
                        {{ $usuarios->lastItem() ?? 0 }}
                        de {{ $usuarios->total() }} registros
                    </p>

                    <div>
                        {{ $usuarios->links() }}
                    </div>
                </div>

            </div>

        </div>
    </div>

</x-app-layout>