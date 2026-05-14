<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">

            <div>
                <h2 class="text-2xl font-bold text-[#0f2744]">
                    Detalle de la convocatoria
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Información general, vigencia, monto y estatus de la convocatoria.
                </p>
            </div>

            <a href="{{ route('administrador.convocatorias.index') }}"
               class="px-5 py-3 bg-[#1d2b44]
                      text-white text-sm font-semibold
                      rounded-xl hover:bg-[#162033]
                      transition">
                Regresar
            </a>

        </div>
    </x-slot>

    <div class="py-6">

        <div class="max-w-[1200px] mx-auto px-6">

            {{-- CONTENEDOR PRINCIPAL --}}
            <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">

                {{-- ENCABEZADO --}}
                <div class="px-6 py-5 bg-[#f8fafc] border-b border-slate-200">

                    <div class="flex items-center justify-between">

                        <div>

                            <h3 class="text-lg font-bold text-[#0f2744]">
                                Información de la convocatoria
                            </h3>

                            <p class="text-sm text-slate-500 mt-1">
                                Consulta detallada del registro seleccionado.
                            </p>

                        </div>

                        {{-- BADGE ESTATUS --}}
                        <div>

                            @if($convocatoria->id_status)

                                <span class="px-4 py-2 bg-green-100
                                             text-green-700 text-xs
                                             font-semibold rounded-full">
                                    Activa
                                </span>

                            @else

                                <span class="px-4 py-2 bg-red-100
                                             text-red-700 text-xs
                                             font-semibold rounded-full">
                                    Inactiva
                                </span>

                            @endif

                        </div>

                    </div>

                </div>

                {{-- CONTENIDO --}}
                <div class="p-6">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                        {{-- COLUMNA IZQUIERDA --}}
                        <div class="space-y-6">

                            {{-- ID --}}
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    ID de la convocatoria
                                </p>

                                <p class="text-lg font-semibold text-[#0f2744] mt-1">
                                    #{{ $convocatoria->id }}
                                </p>
                            </div>

                            {{-- NOMBRE --}}
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Nombre de la convocatoria
                                </p>

                                <p class="text-lg font-semibold text-[#0f2744] mt-1">
                                    {{ $convocatoria->nombre_convocatoria }}
                                </p>
                            </div>

                            {{-- LEMA --}}
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Lema
                                </p>

                                <p class="text-base text-slate-700 mt-1">
                                    {{ $convocatoria->lema ?? 'Sin lema registrado' }}
                                </p>
                            </div>

                            {{-- AÑO --}}
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Año
                                </p>

                                <p class="text-lg font-semibold text-[#0f2744] mt-1">
                                    {{ $convocatoria->anio }}
                                </p>
                            </div>

                            {{-- MONTO --}}
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Monto asignado
                                </p>

                                <p class="text-lg font-semibold text-[#0f2744] mt-1">
                                    $ {{ number_format((float) $convocatoria->monto_asignado, 2) }}
                                </p>
                            </div>

                        </div>

                        {{-- COLUMNA DERECHA --}}
                        <div class="space-y-6">

                            {{-- RESPONSABLE --}}
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Responsable
                                </p>

                                <p class="text-lg font-semibold text-[#0f2744] mt-1">
                                    {{ $convocatoria->responsable ?? 'Sin responsable registrado' }}
                                </p>
                            </div>

                            {{-- CARGO --}}
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Cargo
                                </p>

                                <p class="text-base text-slate-700 mt-1">
                                    {{ $convocatoria->cargo ?? 'Sin cargo registrado' }}
                                </p>
                            </div>

                            {{-- COORDINADOR --}}
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Coordinador de Posgrado
                                </p>

                                <p class="text-base text-slate-700 mt-1">
                                    {{ $convocatoria->coordinador_posgrado ?? 'Sin coordinador registrado' }}
                                </p>
                            </div>

                            {{-- VIGENCIA --}}
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Vigencia
                                </p>

                                <p class="text-base text-slate-700 mt-1">
                                    {{ $convocatoria->fecha_inicio ? $convocatoria->fecha_inicio->format('d/m/Y') : 'Sin fecha de inicio' }}
                                    -
                                    {{ $convocatoria->fecha_fin ? $convocatoria->fecha_fin->format('d/m/Y') : 'Sin fecha de cierre' }}
                                </p>
                            </div>

                            {{-- ESTATUS --}}
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Estatus
                                </p>

                                <div class="mt-2">

                                    @if($convocatoria->id_status)

                                        <span class="inline-flex items-center gap-2
                                                     text-sm font-semibold
                                                     text-green-700">

                                            <span class="w-2.5 h-2.5 bg-green-600 rounded-full"></span>

                                            Activa

                                        </span>

                                    @else

                                        <span class="inline-flex items-center gap-2
                                                     text-sm font-semibold
                                                     text-red-600">

                                            <span class="w-2.5 h-2.5 bg-red-600 rounded-full"></span>

                                            Inactiva

                                        </span>

                                    @endif

                                </div>
                            </div>

                        </div>

                    </div>

                    {{-- AUDITORÍA --}}
                    <div class="mt-8 border-t border-slate-200 pt-6">

                        <h4 class="text-base font-bold text-[#0f2744] mb-4">
                            Auditoría del registro
                        </h4>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Creado por
                                </p>

                                <p class="text-base text-slate-700 mt-1">
                                    {{ $convocatoria->creador->name ?? 'No disponible' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Fecha de registro
                                </p>

                                <p class="text-base text-slate-700 mt-1">
                                    {{ $convocatoria->created_at->format('d/m/Y H:i') }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Última actualización
                                </p>

                                <p class="text-base text-slate-700 mt-1">
                                    {{ $convocatoria->updated_at->format('d/m/Y H:i') }}
                                </p>
                            </div>

                        </div>

                    </div>

                </div>

                {{-- PIE ACCIONES --}}
                <div class="px-6 py-5 bg-[#f8fafc] border-t border-slate-200 flex items-center justify-end gap-3">

                    <a href="{{ route('administrador.convocatorias.edit', $convocatoria) }}"
                       class="px-5 py-3 bg-[#1d2b44]
                              text-white text-sm font-semibold
                              rounded-xl hover:bg-[#162033]
                              transition">
                        Editar convocatoria
                    </a>

                    <a href="{{ route('administrador.convocatorias.index') }}"
                       class="px-5 py-3 bg-slate-100
                              text-slate-700 text-sm font-semibold
                              rounded-xl hover:bg-slate-200
                              transition">
                        Regresar al listado
                    </a>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>
