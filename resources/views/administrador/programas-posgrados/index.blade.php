<x-app-layout>

    <x-slot name="header">

        <div class="flex items-center justify-between">

            <div>
                <h2 class="text-2xl font-bold text-[#0f2744]">
                    Gestión de Centros Universitarios
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Administración y control de centros universitarios registrados en el sistema.
                </p>
            </div>

            <a href="{{ route('administrador.centros-universitarios.create') }}"
               class="px-5 py-3 bg-[#1d2b44] text-white text-sm font-semibold rounded-xl hover:bg-[#162033] transition">
                + Nuevo Centro Universitario
            </a>

        </div>

    </x-slot>

    <div class="py-6">

        <div class="max-w-[1650px] mx-auto px-6">

            @if(session('success_create'))
                <div class="mb-5 flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-xl text-sm">
                    <span class="text-lg font-bold">✓</span>
                    <span>{{ session('success_create') }}</span>
                </div>
            @endif

            @if(session('success_update'))
                <div class="mb-5 flex items-center gap-3 bg-yellow-50 border border-yellow-200 text-yellow-700 px-5 py-4 rounded-xl text-sm">
                    <span class="text-lg font-bold">✎</span>
                    <span>{{ session('success_update') }}</span>
                </div>
            @endif

            @if(session('success_delete'))
                <div class="mb-5 flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl text-sm">
                    <span class="text-lg font-bold">✕</span>
                    <span>{{ session('success_delete') }}</span>
                </div>
            @endif

            @if(session('success_status'))
                <div class="mb-5 flex items-center gap-3 bg-blue-50 border border-blue-200 text-blue-700 px-5 py-4 rounded-xl text-sm">
                    <span class="text-lg font-bold">ⓘ</span>
                    <span>{{ session('success_status') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">

                <div class="bg-white border border-slate-200 rounded-2xl p-5">
                    <p class="text-sm text-slate-500">Centros registrados</p>
                    <h3 class="text-4xl font-bold text-[#0f2744] mt-2">
                        {{ $centrosUniversitarios->total() }}
                    </h3>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl p-5">
                    <p class="text-sm text-slate-500">Centros vigentes</p>
                    <h3 class="text-4xl font-bold text-[#047857] mt-2">
                        {{ $centrosUniversitarios->where('vigente', true)->count() }}
                    </h3>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl p-5">
                    <p class="text-sm text-slate-500">Página actual</p>
                    <h3 class="text-4xl font-bold text-[#0f2744] mt-2">
                        {{ $centrosUniversitarios->currentPage() }}
                    </h3>
                </div>

            </div>

            <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">

                <div class="p-5 border-b border-slate-200 bg-[#f8fafc]">

                    <form method="GET"
                          action="{{ route('administrador.centros-universitarios.index') }}"
                          class="flex flex-col lg:flex-row gap-3">

                        <input type="text"
                               name="buscar"
                               value="{{ $buscar }}"
                               placeholder="Buscar centro universitario por nombre, siglas, rector, municipio o estado..."
                               class="flex-1 h-12 border border-slate-300 rounded-xl px-4 text-sm focus:ring-2 focus:ring-[#1d2b44] focus:border-[#1d2b44]">

                        <button type="submit"
                                class="px-6 h-12 bg-[#1d2b44] text-white text-sm font-semibold rounded-xl hover:bg-[#162033] transition">
                            Buscar
                        </button>

                        <a href="{{ route('administrador.centros-universitarios.index') }}"
                           class="px-6 h-12 bg-slate-100 text-slate-700 text-sm font-semibold rounded-xl hover:bg-slate-200 transition flex items-center justify-center">
                            Limpiar
                        </a>

                    </form>

                </div>

                <div class="overflow-x-auto">

                    <table class="w-full min-w-[1450px] text-sm">

                        <thead class="bg-[#f8fafc] border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-4 text-center text-sm font-bold uppercase tracking-wide text-[#0f2744] w-[70px]">
                                    #
                                </th>

                                <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wide text-[#0f2744]">
                                    Centro Universitario
                                </th>

                                <th class="px-6 py-4 text-center text-sm font-bold uppercase tracking-wide text-[#0f2744]">
                                    Siglas
                                </th>

                                <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wide text-[#0f2744]">
                                    Tipo
                                </th>

                                <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wide text-[#0f2744]">
                                    Rector
                                </th>

                                <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wide text-[#0f2744]">
                                    Municipio
                                </th>

                                <th class="px-6 py-4 text-center text-sm font-bold uppercase tracking-wide text-[#0f2744]">
                                    Estatus
                                </th>

                                <th class="px-6 py-4 text-center text-sm font-bold uppercase tracking-wide text-[#0f2744]">
                                    Acciones
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-200">

                            @forelse($centrosUniversitarios as $index => $centroUniversitario)

                                <tr class="hover:bg-[#f8fafc] transition">

                                    <td class="px-6 py-4 text-center">
                                        <span class="text-sm font-semibold text-slate-500">
                                            {{ $centrosUniversitarios->firstItem() + $index }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <p class="text-base font-semibold text-[#0f2744] leading-tight">
                                            {{ $centroUniversitario->centro_universitario }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        <span class="px-4 py-1.5 bg-slate-100 text-slate-700 text-xs font-semibold rounded-full">
                                            {{ $centroUniversitario->siglas }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="text-sm text-slate-600">
                                            {{ $centroUniversitario->tipo_centro_universitario }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="text-sm text-slate-600">
                                            {{ $centroUniversitario->nombre_rector }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="text-sm text-slate-600">
                                            {{ $centroUniversitario->municipio }},
                                            {{ $centroUniversitario->estado }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        @if($centroUniversitario->vigente)
                                            <span class="inline-flex items-center gap-2 text-sm font-semibold text-green-700">
                                                <span class="w-2.5 h-2.5 bg-green-600 rounded-full"></span>
                                                Vigente
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-2 text-sm font-semibold text-red-600">
                                                <span class="w-2.5 h-2.5 bg-red-600 rounded-full"></span>
                                                No vigente
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">

                                        <div class="flex items-center justify-center gap-2 whitespace-nowrap">

                                            <a href="{{ route('administrador.centros-universitarios.show', $centroUniversitario) }}"
                                               class="px-4 py-2 text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-lg hover:bg-emerald-100 transition">
                                                Ver
                                            </a>

                                            <a href="{{ route('administrador.centros-universitarios.edit', $centroUniversitario) }}"
                                               class="px-4 py-2 text-xs font-semibold text-[#1d2b44] bg-[#f8fafc] border border-[#cbd5e1] rounded-lg hover:bg-[#eef2f7] transition">
                                                Editar
                                            </a>

                                            <form action="{{ route('administrador.centros-universitarios.estatus', $centroUniversitario) }}"
                                                  method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="px-4 py-2 text-xs font-semibold text-blue-700 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition">
                                                    {{ $centroUniversitario->vigente ? 'Desactivar' : 'Activar' }}
                                                </button>
                                            </form>

                                            <form action="{{ route('administrador.centros-universitarios.destroy', $centroUniversitario) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('¿Deseas eliminar este centro universitario?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="px-4 py-2 text-xs font-semibold text-red-600 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 transition">
                                                    Eliminar
                                                </button>
                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center text-slate-500 text-lg">
                                        No existen centros universitarios registrados.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="px-6 py-5 bg-[#f8fafc] border-t border-slate-200">

                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                        <p class="text-sm text-slate-500">
                            Mostrando {{ $centrosUniversitarios->firstItem() ?? 0 }}
                            a {{ $centrosUniversitarios->lastItem() ?? 0 }}
                            de {{ $centrosUniversitarios->total() }} registros
                        </p>

                        {{ $centrosUniversitarios->links() }}

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>