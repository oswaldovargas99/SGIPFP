<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

            <div>
                <h2 class="text-xl lg:text-2xl font-bold text-[#0f2744]">
                    Editar orientación
                </h2>

                <p class="text-xs lg:text-sm text-slate-500 mt-1">
                    Actualización de datos y estatus de la orientación seleccionada.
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
                    <h3 class="text-base lg:text-lg font-bold text-[#0f2744]">
                        Información de la orientación
                    </h3>

                    <p class="text-xs lg:text-sm text-slate-500 mt-1">
                        Modifique únicamente los datos necesarios del registro seleccionado.
                    </p>
                </div>

                <div class="p-5 lg:p-6">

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

                    <form action="{{ route('administrador.catalogos.orientaciones.update', $orientacion) }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        @include('administrador.catalogos.orientaciones.form')

                        <div class="mt-8 flex items-center justify-end gap-3 border-t border-slate-200 pt-6">

                            <a href="{{ route('administrador.catalogos.orientaciones.index') }}"
                               class="px-5 py-2.5 bg-slate-100 text-slate-700 text-xs lg:text-sm font-semibold
                                      rounded-xl hover:bg-slate-200 transition">
                                Cancelar
                            </a>

                            <button type="submit"
                                    class="px-5 py-2.5 bg-[#1d2b44] text-white text-xs lg:text-sm font-semibold
                                           rounded-xl hover:bg-[#162033] transition">
                                Actualizar orientación
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>