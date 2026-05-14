<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">
                Gestión de Usuarios
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Control de cuentas, roles y accesos del sistema SGIPFP.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-[1500px] mx-auto px-6">

            @if(session('success'))
                <div class="mb-5 bg-green-50 border border-green-200 text-green-800 px-5 py-4 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 bg-red-50 border border-red-200 text-red-800 px-5 py-4 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                {{-- PANEL LATERAL --}}
                <aside class="lg:col-span-3 bg-[#12344D] text-white p-6 shadow-sm">

                    <h3 class="text-xl font-bold">
                        Usuarios
                    </h3>

                    <p class="text-sm text-slate-200 mt-2">
                        Administración institucional de accesos al sistema.
                    </p>

                    <div class="mt-8">
                        <p class="text-sm text-slate-300">
                            Total registrados
                        </p>

                        <p class="text-5xl font-bold mt-2">
                            {{ $usuarios->total() }}
                        </p>
                    </div>

                    <a href="{{ route('administrador.usuarios.create') }}"
                       class="mt-8 block w-full text-center bg-white text-[#12344D] px-4 py-3 text-sm font-bold hover:bg-slate-100 transition">
                        Nuevo Usuario
                    </a>

                </aside>

                {{-- CONTENIDO PRINCIPAL --}}
                <section class="lg:col-span-9 bg-white border border-slate-200 shadow-sm">

                    {{-- BUSCADOR --}}
                    <div class="p-5 border-b border-slate-200 bg-slate-50">

                        <form method="GET"
                              action="{{ route('administrador.usuarios.index') }}"
                              class="flex flex-col md:flex-row gap-3">

                            <input type="text"
                                   name="buscar"
                                   value="{{ $buscar }}"
                                   placeholder="Buscar por nombre o código"
                                   class="flex-1 border-slate-300 text-sm focus:border-[#12344D] focus:ring-[#12344D]">

                            <button type="submit"
                                    class="px-5 py-2.5 bg-[#12344D] text-white text-sm font-semibold hover:bg-[#0f2b3f]">
                                Buscar
                            </button>

                            <a href="{{ route('administrador.usuarios.index') }}"
                               class="px-5 py-2.5 bg-slate-200 text-slate-700 text-sm font-semibold hover:bg-slate-300 text-center">
                                Limpiar
                            </a>

                        </form>

                    </div>

                    {{-- TABLA --}}
                    <div class="overflow-x-auto">

                        <table class="w-full min-w-[1050px] text-sm">

                            <thead class="bg-[#0f2b3f] text-white">
                                <tr>
                                    <th class="px-5 py-4 text-left uppercase text-xs font-bold">Usuario</th>
                                    <th class="px-5 py-4 text-left uppercase text-xs font-bold">Código</th>
                                    <th class="px-5 py-4 text-left uppercase text-xs font-bold">Correo</th>
                                    <th class="px-5 py-4 text-center uppercase text-xs font-bold">Rol</th>
                                    <th class="px-5 py-4 text-center uppercase text-xs font-bold">Estado</th>
                                    <th class="px-5 py-4 text-center uppercase text-xs font-bold">Acciones</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-200">

                                @forelse($usuarios as $usuario)

                                    <tr class="hover:bg-[#f4f8fb] transition">

                                        <td class="px-5 py-4 border-l-4 border-transparent hover:border-[#12344D]">
                                            <div class="font-bold text-slate-900">
                                                {{ $usuario->name }}
                                            </div>
                                            <div class="text-xs text-slate-500 mt-1">
                                                ID #{{ $usuario->id }} · Registro {{ $usuario->created_at->format('d/m/Y') }}
                                            </div>
                                        </td>

                                        <td class="px-5 py-4 font-semibold text-slate-800">
                                            {{ $usuario->codigo }}
                                        </td>

                                        <td class="px-5 py-4 text-slate-600">
                                            {{ $usuario->email ?? 'Sin correo registrado' }}
                                        </td>

                                        <td class="px-5 py-4 text-center">
                                            @switch($usuario->rol)
                                                @case(1)
                                                    <span class="px-3 py-1 text-xs font-bold bg-slate-200 text-slate-800">
                                                        Usuario
                                                    </span>
                                                @break

                                                @case(2)
                                                    <span class="px-3 py-1 text-xs font-bold bg-blue-100 text-blue-800">
                                                        Coordinador
                                                    </span>
                                                @break

                                                @case(3)
                                                    <span class="px-3 py-1 text-xs font-bold bg-green-100 text-green-800">
                                                        Administrador
                                                    </span>
                                                @break
                                            @endswitch
                                        </td>

                                        <td class="px-5 py-4 text-center">
                                            @if($usuario->activo)
                                                <span class="px-3 py-1 text-xs font-bold bg-green-600 text-white">
                                                    Activo
                                                </span>
                                            @else
                                                <span class="px-3 py-1 text-xs font-bold bg-red-600 text-white">
                                                    Inactivo
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-5 py-4">
                                            <div class="flex items-center justify-center gap-2 whitespace-nowrap">

                                                <a href="{{ route('administrador.usuarios.show', $usuario) }}"
                                                   class="px-3 py-2 bg-slate-700 text-white text-xs font-semibold hover:bg-slate-800">
                                                    Ver
                                                </a>

                                                <a href="{{ route('administrador.usuarios.edit', $usuario) }}"
                                                   class="px-3 py-2 bg-[#12344D] text-white text-xs font-semibold hover:bg-[#0f2b3f]">
                                                    Editar
                                                </a>

                                                @if(auth()->id() !== $usuario->id)

                                                    <form action="{{ route('administrador.usuarios.estatus', $usuario) }}"
                                                          method="POST">
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit"
                                                                class="px-3 py-2 bg-amber-600 text-white text-xs font-semibold hover:bg-amber-700">
                                                            {{ $usuario->activo ? 'Desactivar' : 'Activar' }}
                                                        </button>
                                                    </form>

                                                    <form action="{{ route('administrador.usuarios.destroy', $usuario) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('¿Deseas eliminar este usuario?')">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                class="px-3 py-2 bg-red-700 text-white text-xs font-semibold hover:bg-red-800">
                                                            Eliminar
                                                        </button>
                                                    </form>

                                                @else

                                                    <span class="px-3 py-2 bg-slate-200 text-slate-600 text-xs font-semibold">
                                                        Sesión activa
                                                    </span>

                                                @endif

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
                    <div class="px-5 py-4 bg-slate-50 border-t border-slate-200 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                        <p class="text-sm text-slate-500">
                            Mostrando {{ $usuarios->firstItem() ?? 0 }} -
                            {{ $usuarios->lastItem() ?? 0 }}
                            de {{ $usuarios->total() }} registros
                        </p>

                        {{ $usuarios->links() }}

                    </div>

                </section>

            </div>

        </div>
    </div>

</x-app-layout>