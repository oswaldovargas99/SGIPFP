<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-slate-800">
                    Dashboard Administrador
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Sistema de Gestión de Información del Programa de Fortalecimiento del Posgrado
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-slate-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm border-l-4 border-slate-800 p-6 mb-8">
                <h1 class="text-3xl font-bold text-slate-800">
                    Panel General de Administración
                </h1>

                <p class="text-slate-500 mt-2">
                    Bienvenido al sistema SGIPFP. Desde este panel podrá visualizar indicadores generales y administrar los procesos institucionales.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

                <div class="bg-white shadow-sm border-t-4 border-blue-900 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-500 uppercase">Usuarios</p>
                            <h2 class="text-4xl font-bold text-blue-900 mt-3">{{ $totalUsuarios }}</h2>
                        </div>
                        <div class="text-blue-900 text-5xl">👤</div>
                    </div>
                </div>

                <div class="bg-white shadow-sm border-t-4 border-indigo-900 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-500 uppercase">Coordinadores</p>
                            <h2 class="text-4xl font-bold text-indigo-900 mt-3">{{ $totalCoordinadores }}</h2>
                        </div>
                        <div class="text-indigo-900 text-5xl">🧑‍💼</div>
                    </div>
                </div>

                <div class="bg-white shadow-sm border-t-4 border-emerald-700 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-500 uppercase">Administradores</p>
                            <h2 class="text-4xl font-bold text-emerald-700 mt-3">{{ $totalAdministradores }}</h2>
                        </div>
                        <div class="text-emerald-700 text-5xl">🛡️</div>
                    </div>
                </div>

                <div class="bg-white shadow-sm border-t-4 border-yellow-600 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-slate-500 uppercase">Total General</p>
                            <h2 class="text-4xl font-bold text-yellow-600 mt-3">{{ $totalGeneral }}</h2>
                        </div>
                        <div class="text-yellow-600 text-5xl">📊</div>
                    </div>
                </div>

            </div>

            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mt-8">

                <div class="bg-white shadow-sm p-6">
                    <h3 class="text-xl font-bold text-slate-800">
                        Estadísticas Generales
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Distribución de usuarios por rol dentro del sistema.
                    </p>

                    <div class="w-full h-[360px] mt-6">
                        <canvas id="usuariosChart"></canvas>
                    </div>
                </div>

                <div class="bg-white shadow-sm p-6">
                    <h3 class="text-xl font-bold text-slate-800">
                        Distribución Porcentual
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Proporción de usuarios, coordinadores y administradores.
                    </p>

                    <div class="w-full h-[360px] mt-6">
                        <canvas id="rolesDoughnutChart"></canvas>
                    </div>
                </div>

            </div>

            <div class="bg-white shadow-sm mt-8 p-6">
                <h3 class="text-xl font-bold text-slate-800">
                    Tendencia Institucional
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    Vista general comparativa de los registros actuales del sistema.
                </p>

                <div class="w-full h-[360px] mt-6">
                    <canvas id="tendenciaChart"></canvas>
                </div>
            </div>

            <div class="bg-white shadow-sm mt-8 p-6 border-l-4 border-blue-900">
                <h3 class="text-xl font-bold text-slate-800 mb-3">
                    Estado del Sistema
                </h3>

                <p class="text-slate-600 leading-relaxed">
                    El sistema SGIPFP se encuentra operando correctamente.
                    Los módulos administrativos, de coordinación y captura
                    se encuentran habilitados y funcionando conforme a la estructura institucional definida.
                </p>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof window.initAdminCharts === 'function') {
                window.initAdminCharts(
                    {{ $totalUsuarios }},
                    {{ $totalCoordinadores }},
                    {{ $totalAdministradores }},
                    {{ $totalGeneral }}
                );
            }
        });
    </script>

</x-app-layout>