<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Usuarios
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Administración de cuentas de acceso al sistema SGIPFP.
                </p>
            </div>

            <a href="{{ route('administrador.usuarios.create') }}"
               class="bg-slate-900 text-white px-5 py-2.5 text-xs font-bold uppercase tracking-wide hover:bg-slate-700 transition">
                + Registrar usuario
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-5 bg-white border-l-4 border-green-600 px-5 py-4 text-green-800 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white border border-slate-200 shadow-sm">

                <div class="px-6 py-5 border-b border-slate-200 bg-white">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div>
                            <h3 class="font-bold text-slate-800">
                                Directorio de usuarios
                            </h3>
                            <p class="text-sm text-slate-500">
                                Total registrados: {{ $usuarios->total() }}
                            </p>
                        </div>

                        <div class="w-full md:w-80">
                            <input type="text"
                                   placeholder="Buscar por nombre, código o correo..."
                                   class="w-full border-slate-300 text-sm focus:border-slate-700 focus:ring-slate-700">
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-4 text-left font-bold text-slate-600 uppercase text-xs">Usuario</th>
                                <th class="px-6 py-4 text-left font-bold text-slate-600 uppercase text-xs">Código</th>
                                <th class="px-6 py-4 text-left font-bold text-slate-600 uppercase text-xs">Correo</th>
                                <th class="px-6 py-4 text-center font-bold text-slate-600 uppercase text-xs">Rol</th>
                                <th class="px-6 py-4 text-center font-bold text-slate-600 uppercase text-xs">Estatus</th>
                                <th class="px-6 py-4 text-right font-bold text-slate-600 uppercase text-xs">Acciones</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse($usuarios as $usuario)
                                <tr class="hover:bg-slate-50 transition">

                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 bg-slate-800 text-white flex items-center justify-center font-bold uppercase">
                                                {{ substr($usuario->name, 0, 1) }}
                                            </div>

                                            <div>
                                                <p class="font-semibold text-slate-800">
                                                    {{ $usuario->name }}
                                                </p>
                                                <p class="text-xs text-slate-400">
                                                    ID #{{ $usuario->id }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 font-semibold text-slate-700">
                                        {{ $usuario->codigo }}
                                    </td>

                                    <td class="px-6 py-4 text-slate-600">
                                        {{ $usuario->email ?? 'Sin correo' }}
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
                                            <span class="text-xs font-bold text-green-700">
                                                ● Activo
                                            </span>
                                        @else
                                            <span class="text-xs font-bold text-red-700">
                                                ● Inactivo
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-end gap-2">

                                            <a href="{{ route('administrador.usuarios.show', $usuario) }}"
                                               class="px-3 py-1.5 text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200">
                                                Ver
                                            </a>

                                            <a href="{{ route('administrador.usuarios.edit', $usuario) }}"
                                               class="px-3 py-1.5 text-xs font-semibold bg-indigo-100 text-indigo-700 hover:bg-indigo-200">
                                                Editar
                                            </a>

                                            <form action="{{ route('administrador.usuarios.estatus', $usuario) }}"
                                                  method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="px-3 py-1.5 text-xs font-semibold bg-amber-100 text-amber-700 hover:bg-amber-200">
                                                    {{ $usuario->activo ? 'Desactivar' : 'Activar' }}
                                                </button>
                                            </form>

                                            <form action="{{ route('administrador.usuarios.destroy', $usuario) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('¿Deseas eliminar este usuario?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="px-3 py-1.5 text-xs font-semibold bg-red-100 text-red-700 hover:bg-red-200">
                                                    Eliminar
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                                        No existen usuarios registrados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- PAGINADOR --}}
                <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                        <div class="text-sm text-slate-500">
                            Mostrando
                            <span class="font-semibold text-slate-700">{{ $usuarios->firstItem() }}</span>
                            a
                            <span class="font-semibold text-slate-700">{{ $usuarios->lastItem() }}</span>
                            de
                            <span class="font-semibold text-slate-700">{{ $usuarios->total() }}</span>
                            registros
                        </div>

                        <div>
                            {{ $usuarios->links() }}
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>

</x-app-layout>