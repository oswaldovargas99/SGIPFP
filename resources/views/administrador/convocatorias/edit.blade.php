<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-[#0f2744]">
                    Editar convocatoria
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Actualización de datos generales, fechas, monto asignado y estatus de la convocatoria.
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

            <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">

                <div class="px-6 py-5 bg-[#f8fafc] border-b border-slate-200">
                    <h3 class="text-lg font-bold text-[#0f2744]">
                        Información de la convocatoria
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Modifique únicamente los datos necesarios para mantener actualizada la convocatoria.
                    </p>
                </div>

                <div class="p-6">

                    @if ($errors->any())
                        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl text-sm">
                            <p class="font-semibold mb-2">
                                Verifique la información capturada:
                            </p>

                            <ul class="list-disc pl-5 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('administrador.convocatorias.update', $convocatoria) }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        @include('administrador.convocatorias.form')

                        <div class="mt-8 flex items-center justify-end gap-3 border-t border-slate-200 pt-6">

                            <a href="{{ route('administrador.convocatorias.index') }}"
                               class="px-6 py-3 bg-slate-100
                                      text-slate-700 text-sm font-semibold
                                      rounded-xl hover:bg-slate-200
                                      transition">
                                Cancelar
                            </a>

                            <button type="submit"
                                    class="px-6 py-3 bg-[#1d2b44]
                                           text-white text-sm font-semibold
                                           rounded-xl hover:bg-[#162033]
                                           transition">
                                Actualizar convocatoria
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>
