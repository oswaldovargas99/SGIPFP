<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

            <div>
                <h2 class="text-xl lg:text-2xl font-bold text-[#0f2744]">
                    Detalle de la orientación
                </h2>

                <p class="text-xs lg:text-sm text-slate-500 mt-1">
                    Información general del registro seleccionado.
                </p>
            </div>

            <a href="{{ route('administrador.catalogos.orientaciones.index') }}"
               class="px-4 py-2.5 bg-[#1d2b44] text-white text-xs lg:text-sm font-semibold
                      rounded-xl hover:bg-[#162033] transition">
                Regresar
            </a>

        </div>
    </x-slot>

    <div class="py-5">
        <div class="max-w-[1100px] mx-auto px-4 lg:px-6">

            <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">

                <div class="px-5 py-4 bg-[#f8fafc] border-b border-slate-200">

                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                        <div>
                            <h3 class="text-base lg:text-lg font-bold text-[#0f2744]">
                                Información de la orientación
                            </h3>

                            <p class="text-xs lg:text-sm text-slate-500 mt-1">
                                Consulta detallada del catálogo de orientaciones.
                            </p>
                        </div>

                        <div>
                            @if($orientacion->vigente)
                                <span class="px-3 py-1.5 bg-green-100 text-green-700 text-[11px] font-semibold rounded-full">
                                    Vigente
                                </span>
                            @else
                                <span class="px-3 py-1.5 bg-red-100 text-red-700 text-[11px] font-semibold rounded-full">
                                    No vigente
                                </span>
                            @endif
                        </div>

                    </div>

                </div>

                <div class="p-5 lg:p-6">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">

                        <div class="space-y-5">

                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">
                                    ID de la orientación
                                </p>

                                <p class="text-base lg:text-lg font-semibold text-[#0f2744] mt-1">
                                    #{{ $orientacion->id }}
                                </p>
                            </div>

                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">
                                    Nombre
                                </p>

                                <p class="text-base lg:text-lg font-semibold text-[#0f2744] mt-1">
                                    {{ $orientacion->nombre }}
                                </p>
                            </div>

                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">
                                    Descripción
                                </p>

                                <p class="text-sm lg:text-base text-slate-700 mt-1 leading-relaxed">
                                    {{ $orientacion->descripcion ?? 'Sin descripción registrada' }}
                                </p>
                            </div>

                        </div>

                        <div class="space-y-5">

                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">
                                    Estatus
                                </p>

                                <div class="mt-2">
                                    @if($orientacion->vigente)
                                        <span class="inline-flex items-center gap-1.5 text-xs lg:text-sm font-semibold text-green-700">
                                            <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                            Vigente
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 text-xs lg:text-sm font-semibold text-red-600">
                                            <span class="w-2 h-2 bg-red-600 rounded-full"></span>
                                            No vigente
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">
                                    Fecha de registro
                                </p>

                                <p class="text-sm lg:text-base text-slate-700 mt-1">
                                    {{ $orientacion->created_at
                                        ? $orientacion->created_at->format('d/m/Y H:i')
                                        : 'Sin fecha registrada' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">
                                    Última actualización
                                </p>

                                <p class="text-sm lg:text-base text-slate-700 mt-1">
                                    {{ $orientacion->updated_at
                                        ? $orientacion->updated_at->format('d/m/Y H:i')
                                        : 'Sin actualización registrada' }}
                                </p>
                            </div>

                        </div>

                    </div>

                </div>

                <div class="px-5 py-4 bg-[#f8fafc] border-t border-slate-200">

                    <div class="flex flex-col sm:flex-row items-center justify-end gap-3">

                        <a href="{{ route('administrador.catalogos.orientaciones.index') }}"
                           class="w-full sm:w-auto text-center px-4 py-2.5 bg-slate-100
                                  text-slate-700 text-xs lg:text-sm font-semibold rounded-xl
                                  hover:bg-slate-200 transition">
                            Regresar
                        </a>

                        <a href="{{ route('administrador.catalogos.orientaciones.edit', $orientacion) }}"
                           class="w-full sm:w-auto text-center px-4 py-2.5 bg-[#1d2b44]
                                  text-white text-xs lg:text-sm font-semibold rounded-xl
                                  hover:bg-[#162033] transition">
                            Editar orientación
                        </a>

                    </div>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>