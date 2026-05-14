<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-slate-800">
                    Dashboard Coordinador
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Panel de seguimiento y revisión institucional SGIPFP
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-slate-100 min-h-screen">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- ENCABEZADO -->
            <div class="bg-white shadow-sm border-l-4 border-indigo-900 p-6 mb-8">

                <h1 class="text-3xl font-bold text-indigo-900">
                    Panel General de Coordinación
                </h1>

                <p class="text-slate-500 mt-2">
                    Desde este panel podrá revisar y dar seguimiento a las solicitudes registradas dentro del sistema institucional.
                </p>

            </div>

            <!-- TARJETAS -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- TOTAL -->
                <div class="bg-white shadow-sm border-t-4 border-indigo-900 p-6">

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm text-slate-500 uppercase">
                                Solicitudes
                            </p>

                            <h2 class="text-4xl font-bold text-indigo-900 mt-3">
                                {{ $totalSolicitudes }}
                            </h2>
                        </div>

                        <div class="text-indigo-900 text-5xl">
                            📄
                        </div>

                    </div>

                </div>

                <!-- PENDIENTES -->
                <div class="bg-white shadow-sm border-t-4 border-yellow-500 p-6">

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm text-slate-500 uppercase">
                                Pendientes
                            </p>

                            <h2 class="text-4xl font-bold text-yellow-500 mt-3">
                                {{ $solicitudesPendientes }}
                            </h2>
                        </div>

                        <div class="text-yellow-500 text-5xl">
                            ⏳
                        </div>

                    </div>

                </div>

                <!-- REVISADAS -->
                <div class="bg-white shadow-sm border-t-4 border-emerald-700 p-6">

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm text-slate-500 uppercase">
                                Revisadas
                            </p>

                            <h2 class="text-4xl font-bold text-emerald-700 mt-3">
                                {{ $solicitudesRevisadas }}
                            </h2>
                        </div>

                        <div class="text-emerald-700 text-5xl">
                            ✔
                        </div>

                    </div>

                </div>

            </div>

            <!-- BLOQUE INFORMATIVO -->
            <div class="bg-white shadow-sm mt-8 p-6 border-l-4 border-indigo-900">

                <h3 class="text-xl font-bold text-slate-800 mb-3">
                    Estado del módulo
                </h3>

                <p class="text-slate-600 leading-relaxed">
                    El módulo de coordinación permite visualizar y gestionar el seguimiento de las solicitudes registradas dentro de la convocatoria activa del sistema SGIPFP.
                </p>

            </div>

        </div>

    </div>

</x-app-layout>