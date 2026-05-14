<x-app-layout>

    {{-- ========================================================= --}}
    {{-- HEADER --}}
    {{-- ========================================================= --}}

    <x-slot name="header">

        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

            <div>
                <h2 class="text-xl lg:text-2xl font-bold text-[#0f2744]">
                    Gestión de usuarios
                </h2>

                <p class="text-xs lg:text-sm text-slate-500 mt-1">
                    Administración y control de usuarios registrados en el sistema.
                </p>
            </div>

            <a href="{{ route('administrador.usuarios.create') }}"
               class="inline-flex items-center justify-center
                      px-4 py-2.5
                      bg-[#1d2b44]
                      text-white text-xs lg:text-sm font-semibold
                      rounded-xl hover:bg-[#162033]
                      transition">

                + Nuevo usuario

            </a>

        </div>

    </x-slot>

    {{-- ========================================================= --}}
    {{-- CONTENIDO --}}
    {{-- ========================================================= --}}

    <div class="py-5">

        <div class="max-w-[1600px] mx-auto px-4 lg:px-6">

            {{-- ========================================================= --}}
            {{-- ALERTAS CRUD --}}
            {{-- ========================================================= --}}

            @if(session('success_create'))

                <div class="mb-4 flex items-center gap-3
                            bg-green-50
                            border border-green-200
                            text-green-700
                            px-4 py-3
                            rounded-xl text-sm">

                    <span class="text-lg font-bold">✓</span>

                    <span>
                        {{ session('success_create') }}
                    </span>

                </div>

            @endif

            @if(session('success_update'))

                <div class="mb-4 flex items-center gap-3
                            bg-yellow-50
                            border border-yellow-200
                            text-yellow-700
                            px-4 py-3
                            rounded-xl text-sm">

                    <span class="text-lg font-bold">✎</span>

                    <span>
                        {{ session('success_update') }}
                    </span>

                </div>

            @endif

            @if(session('success_delete'))

                <div class="mb-4 flex items-center gap-3
                            bg-red-50
                            border border-red-200
                            text-red-700
                            px-4 py-3
                            rounded-xl text-sm">

                    <span class="text-lg font-bold">✕</span>

                    <span>
                        {{ session('success_delete') }}
                    </span>

                </div>

            @endif

            @if(session('success_status'))

                <div class="mb-4 flex items-center gap-3
                            bg-blue-50
                            border border-blue-200
                            text-blue-700
                            px-4 py-3
                            rounded-xl text-sm">

                    <span class="text-lg font-bold">ⓘ</span>

                    <span>
                        {{ session('success_status') }}
                    </span>

                </div>

            @endif

            @if(session('error'))

                <div class="mb-4 flex items-center gap-3
                            bg-red-50
                            border border-red-200
                            text-red-700
                            px-4 py-3
                            rounded-xl text-sm">

                    <span class="text-lg font-bold">⚠</span>

                    <span>
                        {{ session('error') }}
                    </span>

                </div>

            @endif

            {{-- ========================================================= --}}
            {{-- TARJETAS --}}
            {{-- ========================================================= --}}

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">

                <div class="bg-white border border-slate-200 rounded-2xl p-4">

                    <p class="text-xs lg:text-sm text-slate-500">
                        Usuarios registrados
                    </p>

                    <h3 class="text-3xl lg:text-4xl font-bold text-[#0f2744] mt-1">
                        {{ $usuarios->total() }}
                    </h3>

                </div>

                <div class="bg-white border border-slate-200 rounded-2xl p-4">

                    <p class="text-xs lg:text-sm text-slate-500">
                        Usuarios activos
                    </p>

                    <h3 class="text-3xl lg:text-4xl font-bold text-[#047857] mt-1">
                        {{ $usuarios->where('activo', true)->count() }}
                    </h3>

                </div>

                <div class="bg-white border border-slate-200 rounded-2xl p-4">

                    <p class="text-xs lg:text-sm text-slate-500">
                        Página actual
                    </p>

                    <h3 class="text-3xl lg:text-4xl font-bold text-[#0f2744] mt-1">
                        {{ $usuarios->currentPage() }}
                    </h3>

                </div>

            </div>

            {{-- ========================================================= --}}
            {{-- CONTENEDOR PRINCIPAL --}}
            {{-- ========================================================= --}}

            <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">

                {{-- ========================================================= --}}
                {{-- BUSCADOR --}}
                {{-- ========================================================= --}}

                <div class="p-4 border-b border-slate-200 bg-[#f8fafc]">

                    <form method="GET"
                          action="{{ route('administrador.usuarios.index') }}"
                          class="flex flex-col lg:flex-row gap-3">

                        <input type="text"
                               name="buscar"
                               value="{{ $buscar }}"
                               placeholder="Buscar usuario por nombre o código..."
                               class="flex-1 h-11 border border-slate-300
                                      rounded-xl px-4 text-sm
                                      focus:ring-2 focus:ring-[#1d2b44]
                                      focus:border-[#1d2b44]">

                        <button type="submit"
                                class="px-5 h-11 bg-[#1d2b44]
                                       text-white text-sm font-semibold
                                       rounded-xl hover:bg-[#162033]
                                       transition">

                            Buscar

                        </button>

                        <a href="{{ route('administrador.usuarios.index') }}"
                           class="px-5 h-11 bg-slate-100
                                  text-slate-700 text-sm font-semibold
                                  rounded-xl hover:bg-slate-200
                                  transition flex items-center justify-center">

                            Limpiar

                        </a>

                    </form>

                </div>

                {{-- ========================================================= --}}
                {{-- TABLA --}}
                {{-- ========================================================= --}}

                <div class="overflow-x-auto">

                    <table class="w-full min-w-[1050px] text-xs lg:text-sm">

                        <thead class="bg-[#f8fafc] border-b border-slate-200">

                            <tr>

                                <th class="px-3 py-3 text-center font-bold uppercase tracking-wide text-[#0f2744] w-[55px]">
                                    #
                                </th>

                                <th class="px-3 py-3 text-left font-bold uppercase tracking-wide text-[#0f2744]">
                                    Usuario
                                </th>

                                <th class="px-3 py-3 text-left font-bold uppercase tracking-wide text-[#0f2744]">
                                    Código
                                </th>

                                <th class="px-3 py-3 text-left font-bold uppercase tracking-wide text-[#0f2744]">
                                    Correo
                                </th>

                                <th class="px-3 py-3 text-center font-bold uppercase tracking-wide text-[#0f2744]">
                                    Rol
                                </th>

                                <th class="px-3 py-3 text-center font-bold uppercase tracking-wide text-[#0f2744]">
                                    Estatus
                                </th>

                                <th class="px-3 py-3 text-center font-bold uppercase tracking-wide text-[#0f2744]">
                                    Registro
                                </th>

                                <th class="px-3 py-3 text-center font-bold uppercase tracking-wide text-[#0f2744]">
                                    Acciones
                                </th>

                            </tr>

                        </thead>

                        <tbody class="divide-y divide-slate-200">

                            @forelse($usuarios as $index => $usuario)

                                <tr class="hover:bg-[#f8fafc] transition">

                                    {{-- CONTADOR --}}
                                    <td class="px-3 py-3 text-center">

                                        <span class="text-xs lg:text-sm font-semibold text-slate-500">

                                            {{ $usuarios->firstItem() + $index }}

                                        </span>

                                    </td>

                                    {{-- USUARIO --}}
                                    <td class="px-3 py-3">

                                        <p class="text-sm font-semibold text-[#0f2744] leading-tight whitespace-nowrap">
                                            {{ $usuario->name }}
                                        </p>

                                    </td>

                                    {{-- CÓDIGO --}}
                                    <td class="px-3 py-3">

                                        <span class="text-sm font-semibold text-[#0f2744] whitespace-nowrap">
                                            {{ $usuario->codigo }}
                                        </span>

                                    </td>

                                    {{-- CORREO --}}
                                    <td class="px-3 py-3">

                                        <span class="text-xs lg:text-sm text-slate-600 whitespace-nowrap">
                                            {{ $usuario->email ?? 'Sin correo registrado' }}
                                        </span>

                                    </td>

                                    {{-- ROL --}}
                                    <td class="px-3 py-3 text-center">

                                        @switch($usuario->rol)

                                            @case(1)

                                                <span class="px-3 py-1 bg-slate-100 text-slate-700 text-[11px] font-semibold rounded-full">
                                                    Usuario
                                                </span>

                                            @break

                                            @case(2)

                                                <span class="px-3 py-1 bg-blue-100 text-blue-700 text-[11px] font-semibold rounded-full">
                                                    Coordinador
                                                </span>

                                            @break

                                            @case(3)

                                                <span class="px-3 py-1 bg-green-100 text-green-700 text-[11px] font-semibold rounded-full">
                                                    Administrador
                                                </span>

                                            @break

                                        @endswitch

                                    </td>

                                    {{-- ESTATUS --}}
                                    <td class="px-3 py-3 text-center">

                                        @if($usuario->activo)

                                            <span class="inline-flex items-center gap-1.5 text-xs lg:text-sm font-semibold text-green-700">

                                                <span class="w-2 h-2 bg-green-600 rounded-full"></span>

                                                Activo

                                            </span>

                                        @else

                                            <span class="inline-flex items-center gap-1.5 text-xs lg:text-sm font-semibold text-red-600">

                                                <span class="w-2 h-2 bg-red-600 rounded-full"></span>

                                                Inactivo

                                            </span>

                                        @endif

                                    </td>

                                    {{-- FECHA --}}
                                    <td class="px-3 py-3 text-center">

                                        <span class="text-xs lg:text-sm text-slate-600 whitespace-nowrap">
                                            {{ $usuario->created_at->format('d/m/Y') }}
                                        </span>

                                    </td>

                                    {{-- ACCIONES --}}
                                    <td class="px-3 py-3">

                                        <div class="flex items-center justify-center gap-1.5 whitespace-nowrap">

                                            {{-- VER --}}
                                            <a href="{{ route('administrador.usuarios.show', $usuario) }}"
                                               class="px-3 py-1.5 text-[11px] font-semibold
                                                      text-emerald-700
                                                      bg-emerald-50
                                                      border border-emerald-200
                                                      rounded-lg
                                                      hover:bg-emerald-100
                                                      transition">

                                                Ver

                                            </a>

                                            {{-- EDITAR --}}
                                            <a href="{{ route('administrador.usuarios.edit', $usuario) }}"
                                               class="px-3 py-1.5 text-[11px] font-semibold
                                                      text-[#1d2b44]
                                                      bg-[#f8fafc]
                                                      border border-[#cbd5e1]
                                                      rounded-lg
                                                      hover:bg-[#eef2f7]
                                                      transition">

                                                Editar

                                            </a>

                                            @if(auth()->id() !== $usuario->id)

                                                {{-- ACTIVAR / DESACTIVAR --}}
                                                <form action="{{ route('administrador.usuarios.estatus', $usuario) }}"
                                                      method="POST">

                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="px-3 py-1.5 text-[11px] font-semibold
                                                                   text-blue-700
                                                                   bg-blue-50
                                                                   border border-blue-200
                                                                   rounded-lg
                                                                   hover:bg-blue-100
                                                                   transition">

                                                        {{ $usuario->activo ? 'Desactivar' : 'Activar' }}

                                                    </button>

                                                </form>

                                                {{-- ELIMINAR --}}
                                                <form action="{{ route('administrador.usuarios.destroy', $usuario) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('¿Deseas eliminar este usuario?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="px-3 py-1.5 text-[11px] font-semibold
                                                                   text-red-600
                                                                   bg-red-50
                                                                   border border-red-200
                                                                   rounded-lg
                                                                   hover:bg-red-100
                                                                   transition">

                                                        Eliminar

                                                    </button>

                                                </form>

                                            @else

                                                <span class="px-3 py-1.5 text-[11px] font-semibold
                                                             text-slate-500
                                                             bg-slate-100
                                                             border border-slate-200
                                                             rounded-lg">

                                                    Sesión activa

                                                </span>

                                            @endif

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="8"
                                        class="px-4 py-10 text-center text-slate-500 text-base">

                                        No existen usuarios registrados.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                {{-- ========================================================= --}}
                {{-- PAGINADOR --}}
                {{-- ========================================================= --}}

                <div class="px-4 py-4 bg-[#f8fafc] border-t border-slate-200">

                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                        <p class="text-xs lg:text-sm text-slate-500">

                            Mostrando {{ $usuarios->firstItem() ?? 0 }}
                            a {{ $usuarios->lastItem() ?? 0 }}
                            de {{ $usuarios->total() }} registros

                        </p>

                        {{ $usuarios->links() }}

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>