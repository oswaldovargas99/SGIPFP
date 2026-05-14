<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">

            <div>
                <h2 class="text-2xl font-bold text-[#0f2744]">
                    Detalle del Centro Universitario
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Información general, ubicación y estatus del centro universitario.
                </p>
            </div>

            <a href="{{ route('administrador.centros-universitarios.index') }}"
               class="px-5 py-3 bg-[#1d2b44] text-white text-sm font-semibold rounded-xl hover:bg-[#162033] transition">
                Regresar
            </a>

        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-[1200px] mx-auto px-6">

            <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">

                <div class="px-6 py-5 bg-[#f8fafc] border-b border-slate-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-[#0f2744]">
                                Información del Centro Universitario
                            </h3>

                            <p class="text-sm text-slate-500 mt-1">
                                Consulta detallada del registro seleccionado.
                            </p>
                        </div>

                        <div>
                            @if($centroUniversitario->vigente)
                                <span class="px-4 py-2 bg-green-100 text-green-700 text-xs font-semibold rounded-full">
                                    Vigente
                                </span>
                            @else
                                <span class="px-4 py-2 bg-red-100 text-red-700 text-xs font-semibold rounded-full">
                                    No vigente
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="p-6">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                        <div class="space-y-6">

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    ID del Centro Universitario
                                </p>
                                <p class="text-lg font-semibold text-[#0f2744] mt-1">
                                    #{{ $centroUniversitario->id }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Centro Universitario
                                </p>
                                <p class="text-lg font-semibold text-[#0f2744] mt-1">
                                    {{ $centroUniversitario->centro_universitario }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Siglas
                                </p>
                                <p class="text-lg font-semibold text-[#0f2744] mt-1">
                                    {{ $centroUniversitario->siglas }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Tipo de Centro
                                </p>
                                <p class="text-base text-slate-700 mt-1">
                                    {{ $centroUniversitario->tipo_centro_universitario }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Nombre del Rector
                                </p>
                                <p class="text-base text-slate-700 mt-1">
                                    {{ $centroUniversitario->nombre_rector }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Sitio web
                                </p>
                                <p class="text-base text-slate-700 mt-1">
                                    {{ $centroUniversitario->sitio_web ?? 'Sin sitio web registrado' }}
                                </p>
                            </div>

                        </div>

                        <div class="space-y-6">

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Dirección
                                </p>
                                <p class="text-base text-slate-700 mt-1">
                                    {{ $centroUniversitario->direccion }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Teléfonos
                                </p>
                                <p class="text-base text-slate-700 mt-1">
                                    {{ $centroUniversitario->telefonos }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Colonia
                                </p>
                                <p class="text-base text-slate-700 mt-1">
                                    {{ $centroUniversitario->colonia }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Código Postal
                                </p>
                                <p class="text-base text-slate-700 mt-1">
                                    {{ $centroUniversitario->codigo_postal }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Municipio / Estado / País
                                </p>
                                <p class="text-base text-slate-700 mt-1">
                                    {{ $centroUniversitario->municipio }},
                                    {{ $centroUniversitario->estado }},
                                    {{ $centroUniversitario->pais }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Última actualización
                                </p>
                                <p class="text-base text-slate-700 mt-1">
                                    {{ $centroUniversitario->updated_at->format('d/m/Y H:i') }}
                                </p>
                            </div>

                        </div>

                    </div>

                </div>

                <div class="px-6 py-5 bg-[#f8fafc] border-t border-slate-200">
                    <div class="flex items-center justify-end gap-3">

                        <a href="{{ route('administrador.centros-universitarios.index') }}"
                           class="px-5 py-3 bg-slate-100 text-slate-700 text-sm font-semibold rounded-xl hover:bg-slate-200 transition">
                            Regresar
                        </a>

                        <a href="{{ route('administrador.centros-universitarios.edit', $centroUniversitario) }}"
                           class="px-5 py-3 bg-[#1d2b44] text-white text-sm font-semibold rounded-xl hover:bg-[#162033] transition">
                            Editar Centro Universitario
                        </a>

                    </div>
                </div>

            </div>

        </div>
    </div>

</x-app-layout>