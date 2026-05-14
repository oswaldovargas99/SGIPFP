<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Coordinador
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white border-l-4 border-indigo-900 shadow-sm rounded-lg p-6 mb-6">
                <h1 class="text-2xl font-bold text-indigo-900">
                    Panel de Coordinación
                </h1>
                <p class="text-gray-600 mt-2">
                    Desde este panel podrá revisar solicitudes, validar información y dar seguimiento a los registros enviados.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="bg-white rounded-lg shadow p-6 border-t-4 border-indigo-900">
                    <h3 class="text-lg font-semibold text-gray-700">Solicitudes recibidas</h3>
                    <p class="text-3xl font-bold text-indigo-900 mt-3">0</p>
                    <p class="text-sm text-gray-500 mt-2">Solicitudes pendientes de revisión.</p>
                </div>

                <div class="bg-white rounded-lg shadow p-6 border-t-4 border-yellow-600">
                    <h3 class="text-lg font-semibold text-gray-700">En revisión</h3>
                    <p class="text-3xl font-bold text-yellow-600 mt-3">0</p>
                    <p class="text-sm text-gray-500 mt-2">Registros actualmente en proceso.</p>
                </div>

                <div class="bg-white rounded-lg shadow p-6 border-t-4 border-green-700">
                    <h3 class="text-lg font-semibold text-gray-700">Validadas</h3>
                    <p class="text-3xl font-bold text-green-700 mt-3">0</p>
                    <p class="text-sm text-gray-500 mt-2">Solicitudes revisadas correctamente.</p>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>