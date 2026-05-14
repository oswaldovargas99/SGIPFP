<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">

            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Gestión de Usuarios
            </h2>

            <a href="{{ route('administrador.usuarios.create') }}"
               class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition">
                Nuevo Usuario
            </a>

        </div>
    </x-slot>

    <div class="py-8">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))

                <div class="mb-6 bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>

            @endif

            <div class="bg-white overflow-hidden shadow-sm rounded-xl">

                <div class="overflow-x-auto">

                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-100">

                            <tr>

                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase">
                                    ID
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase">
                                    Código
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase">
                                    Nombre
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase">
                                    Correo
                                </th>

                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase">
                                    Rol
                                </th>

                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase">
                                    Estatus
                                </th>

                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase">
                                    Acciones
                                </th>

                            </tr>

                        </thead>

                        <tbody class="bg-white divide-y divide-gray-100">

                            @forelse($usuarios as $usuario)

                                <tr class="hover:bg-gray-50 transition">

                                    <td class="px-6 py-4">
                                        {{ $usuario->id }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $usuario->codigo }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $usuario->name }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $usuario->email }}
                                    </td>

                                    <td class="px-6 py-4 text-center">

                                        @switch($usuario->rol)

                                            @case(1)
                                                <span class="px-3 py-1 text-xs rounded-full bg-blue-100 text-blue-700">
                                                    Usuario
                                                </span>
                                            @break

                                            @case(2)
                                                <span class="px-3 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">
                                                    Coordinador
                                                </span>
                                            @break

                                            @case(3)
                                                <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                                    Administrador
                                                </span>
                                            @break

                                        @endswitch

                                    </td>

                                    <td class="px-6 py-4 text-center">

                                        @if($usuario->activo)

                                            <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                                Activo
                                            </span>

                                        @else

                                            <span class="px-3 py-1 text-xs rounded-full bg-red-100 text-red-700">
                                                Inactivo
                                            </span>

                                        @endif

                                    </td>

                                    <td class="px-6 py-4">

                                        <div class="flex items-center justify-center gap-2">

                                            <!-- VER -->
                                            <a href="{{ route('administrador.usuarios.show', $usuario) }}"
                                               class="px-3 py-2 text-xs rounded-lg bg-gray-100 hover:bg-gray-200">
                                                Ver
                                            </a>

                                            <!-- EDITAR -->
                                            <a href="{{ route('administrador.usuarios.edit', $usuario) }}"
                                               class="px-3 py-2 text-xs rounded-lg bg-indigo-100 text-indigo-700 hover:bg-indigo-200">
                                                Editar
                                            </a>

                                            <!-- ESTATUS -->
                                            <form action="{{ route('administrador.usuarios.estatus', $usuario) }}"
                                                  method="POST">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="px-3 py-2 text-xs rounded-lg bg-yellow-100 text-yellow-700 hover:bg-yellow-200">

                                                    {{ $usuario->activo ? 'Desactivar' : 'Activar' }}

                                                </button>

                                            </form>

                                            <!-- ELIMINAR -->
                                            <form action="{{ route('administrador.usuarios.destroy', $usuario) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('¿Deseas eliminar este usuario?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="px-3 py-2 text-xs rounded-lg bg-red-100 text-red-700 hover:bg-red-200">
                                                    Eliminar
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="7"
                                        class="px-6 py-8 text-center text-gray-500">

                                        No existen usuarios registrados.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="p-6">
                    {{ $usuarios->links() }}
                </div>

            </div>

        </div>

    </div>

</x-app-layout>