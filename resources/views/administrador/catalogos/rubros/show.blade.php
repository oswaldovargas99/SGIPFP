<x-app-layout>

    <x-slot name="header">

        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

            <div>
                <h2 class="text-xl lg:text-2xl font-bold text-[#0f2744]">
                    Detalle del rubro
                </h2>

                <p class="text-xs lg:text-sm text-slate-500 mt-1">
                    Información general del registro seleccionado.
                </p>
            </div>

            <a href="{{ route('administrador.catalogos.rubros.index') }}"
               class="px-4 py-2.5 bg-[#1d2b44] text-white text-xs lg:text-sm font-semibold rounded-xl hover:bg-[#162033] transition">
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
                                Información del rubro
                            </h3>

                            <p class="text-xs lg:text-sm text-slate-500 mt-1">
                                Consulta detallada del catálogo de rubros.
                            </p>

                        </div>

                        <div>

                            @if($rubro->id_status)

                                <span class="px-3 py-1.5 bg-green-100 text-green-700 text-[11px] font-semibold rounded-full">
                                    Activo
                                </span>

                            @else

                                <span class="px-3 py-1.5 bg-red-100 text-red-700 text-[11px] font-semibold rounded-full">
                                    Inactivo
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
                                    ID del rubro
                                </p>

                                <p class="text-base lg:text-lg font-semibold text-[#0f2744] mt-1">
                                    #{{ $rubro->id }}
                                </p>
                            </div>

                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">
                                    Rubro
                                </p>

                                <p class="text-base lg:text-lg font-semibold text-[#0f2744] mt-1">
                                    {{ $rubro->rubro }}
                                </p>
                            </div>

                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">
                                    Concepto
                                </p>

                                <p class="text-sm lg:text-base text-slate-700 mt-1 leading-relaxed">
                                    {{ $rubro->concepto }}
                                </p>
                            </div>

                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">
                                    Categoría
                                </p>

                                <p class="text-sm lg:text-base text-slate-700 mt-1 leading-relaxed">
                                    {{ $rubro->categoria->categoria ?? 'Sin categoría registrada' }}
                                </p>
                            </div>

                        </div>

                        <div class="space-y-5">

                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">
                                    Estatus
                                </p>

                                <div class="mt-2">

                                    @if($rubro->id_status)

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

                                </div>
                            </div>

                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">
                                    Fecha de registro
                                </p>

                                <p class="text-sm lg:text-base text-slate-700 mt-1">
                                    {{ $rubro->created_at ? $rubro->created_at->format('d/m/Y H:i') : 'Sin fecha registrada' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">
                                    Última actualización
                                </p>

                                <p class="text-sm lg:text-base text-slate-700 mt-1">
                                    {{ $rubro->updated_at ? $rubro->updated_at->format('d/m/Y H:i') : 'Sin actualización registrada' }}
                                </p>
                            </div>

                        </div>

                    </div>

                </div>

                <div class="px-5 py-4 bg-[#f8fafc] border-t border-slate-200">

                    <div class="flex flex-col sm:flex-row items-center justify-end gap-3">

                        <a href="{{ route('administrador.catalogos.rubros.index') }}"
                           class="w-full sm:w-auto text-center px-4 py-2.5 bg-slate-100 text-slate-700 text-xs lg:text-sm font-semibold rounded-xl hover:bg-slate-200 transition">
                            Regresar
                        </a>

                        <a href="{{ route('administrador.catalogos.rubros.edit', $rubro) }}"
                           class="w-full sm:w-auto text-center px-4 py-2.5 bg-[#1d2b44] text-white text-xs lg:text-sm font-semibold rounded-xl hover:bg-[#162033] transition">
                            Editar rubro
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>