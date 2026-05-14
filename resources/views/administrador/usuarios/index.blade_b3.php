<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>
                <h2 class="text-2xl font-bold text-slate-800 tracking-tight">
                    Administración de Usuarios
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Gestión institucional de cuentas, accesos y permisos del sistema SGIPFP.
                </p>
            </div>

            <a href="{{ route('administrador.usuarios.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3
                      bg-indigo-600 hover:bg-indigo-700
                      text-white text-sm font-semibold
                      shadow-sm transition-all duration-200">

                <span class="text-lg leading-none">+</span>
                Nuevo Usuario

            </a>

        </div>
    </x-slot>

    <div class="py-8">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))

                <div class="mb-6 border border-emerald-200 bg-emerald-50 px-5 py-4">
                    <div class="flex items-center gap-3">

                        <div class="w-2 h-10 bg-emerald-600"></div>

                        <div>
                            <p class="text-sm font-semibold text-emerald-800">
                                Operación realizada correctamente
                            </p>

                            <p class="text-sm text-emerald-700">
                                {{ session('success') }}
                            </p>
                        </div>

                    </div>
                </div>

            @endif

            <!-- RESUMEN -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-6">

                <div class="bg-white border border-slate-200 p-5 shadow-sm">
                    <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold">
                        Usuarios registrados
                    </p>

                    <h3 class="text-3xl font-bold text-slate-800 mt-3">
                        {{ $usuarios->total() }}
                    </h3>
                </div>

                <div class="bg-white border border-slate-200 p-5 shadow-sm">
                    <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold">
                        Estado del módulo
                    </p>

                    <h3 class="text-lg font-bold text-emerald-600 mt-3">
                        Operativo
                    </h3>
                </div>

                <div class="bg-white border border-slate-200 p-5 shadow-sm">
                    <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold">
                        Seguridad
                    </p>

                    <h3 class="text-lg font-bold text-slate-800 mt-3">
                        Middleware + Roles
                    </h3>
                </div>

                <div class="bg-white border border-slate-200 p-5 shadow-sm">
                    <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold">
                        Control
                    </p>

                    <h3 class="text-lg font-bold text-slate-800 mt-3">
                        Acceso Institucional
                    </h3>
                </div>

            </div>

            <!-- TABLA -->
            <div class="bg-white border border-slate-200 shadow-sm overflow-hidden">

                <div class="px-6 py-5 border-b border-slate-200 bg-slate-50">

                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">

                        <div>
                            <h3 class="text-lg font-bold text-slate-800">
                                Listado General de Usuarios
                            </h3>

                            <p class="text-sm text-slate-500 mt-1">
                                Consulta y administración de usuarios activos e inactivos.
                            </p>
                        </div>

                    </div>

                </div>

                <div class="overflow-x-auto">

                    <table class="min-w-full">

                        <thead class="bg-slate-800">

                            <tr>

                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-white">
                                    ID
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-white">
                                    Usuario
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-white">
                                    Correo
                                </th>

                                <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-white">
                                    Rol
                                </th>

                                <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-white">
                                    Estatus
                                </th>

                                <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-white">
                                    Acciones
                                </th>

                            </tr>

                        </thead>

                        <tbody class="divide-y divide-slate-100 bg-white">

                            @forelse($usuarios as $usuario)

                                <tr class="hover:bg-slate-50 transition duration-150">

                                    <td class="px-6 py-5">

                                        <div class="text-sm font-bold text-slate-700">
                                            #{{ $usuario->id }}
                                        </div>

                                    </td>

                                    <td class="px-6 py-5">

                                        <div class="font-semibold text-slate-800">
                                            {{ $usuario->name }}
                                        </div>

                                        <div class="text-xs text-slate-400 mt-1">
                                            Código: {{ $usuario->codigo }}
                                        </div>

                                    </td>

                                    <td class="px-6 py-5 text-sm text-slate-600">
                                        {{ $usuario->email ?? 'Sin correo registrado' }}
                                    </td>

                                    <td class="px-6 py-5 text-center">

                                        @switch($usuario->rol)

                                            @case(1)
                                                <span class="inline-flex px-3 py-1 text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-100">
                                                    Usuario
                                                </span>
                                            @break

                                            @case(2)
                                                <span class="inline-flex px-3 py-1 text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-100">
                                                    Coordinador
                                                </span>
                                            @break

                                            @case(3)
                                                <span class="inline-flex px-3 py-1 text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                                    Administrador
                                                </span>
                                            @break

                                        @endswitch

                                    </td>

                                    <td class="px-6 py-5 text-center">

                                        @if($usuario->activo)

                                            <span class="inline-flex items-center gap-2 text-xs font-semibold text-emerald-700">

                                                <span class="w-2 h-2 bg-emerald-600 rounded-full"></span>

                                                Activo

                                            </span>

                                        @else

                                            <span class="inline-flex items-center gap-2 text-xs font-semibold text-red-700">

                                                <span class="w-2 h-2 bg-red-600 rounded-full"></span>

                                                Inactivo

                                            </span>

                                        @endif

                                    </td>

                                    <td class="px-6 py-5">

                                        <div class="flex items-center justify-center gap-2 flex-wrap">

                                            <a href="{{ route('administrador.usuarios.show', $usuario) }}"
                                               class="px-3 py-2 text-xs font-semibold border border-slate-300 text-slate-700 hover:bg-slate-100 transition">
                                                Ver
                                            </a>

                                            <a href="{{ route('administrador.usuarios.edit', $usuario) }}"
                                               class="px-3 py-2 text-xs font-semibold border border-indigo-300 text-indigo-700 hover:bg-indigo-50 transition">
                                                Editar
                                            </a>

                                            <form action="{{ route('administrador.usuarios.estatus', $usuario) }}"
                                                  method="POST">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="px-3 py-2 text-xs font-semibold border border-amber-300 text-amber-700 hover:bg-amber-50 transition">

                                                    {{ $usuario->activo ? 'Desactivar' : 'Activar' }}

                                                </button>

                                            </form>

                                            <form action="{{ route('administrador.usuarios.destroy', $usuario) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('¿Deseas eliminar este usuario?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="px-3 py-2 text-xs font-semibold border border-red-300 text-red-700 hover:bg-red-50 transition">

                                                    Eliminar

                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="6"
                                        class="px-6 py-12 text-center text-slate-500">

                                        No existen usuarios registrados.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="px-6 py-5 border-t border-slate-200 bg-slate-50">

                    {{ $usuarios->links() }}

                </div>

            </div>

        </div>

    </div>

</x-app-layout>