<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Administrador
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white border-l-4 border-slate-900 shadow-sm rounded-lg p-6 mb-6">
                <h1 class="text-2xl font-bold text-slate-900">
                    Panel de Administración
                </h1>
                <p class="text-gray-600 mt-2">
                    Desde este panel se podrá consultar el estado general del sistema, administrar catálogos, usuarios y procesos institucionales.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

                <div class="bg-white rounded-lg shadow p-6 border-t-4 border-blue-900">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase">Usuarios</h3>
                    <p class="text-3xl font-bold text-blue-900 mt-3">0</p>
                </div>

                <div class="bg-white rounded-lg shadow p-6 border-t-4 border-indigo-900">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase">Coordinadores</h3>
                    <p class="text-3xl font-bold text-indigo-900 mt-3">0</p>
                </div>

                <div class="bg-white rounded-lg shadow p-6 border-t-4 border-green-700">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase">Solicitudes</h3>
                    <p class="text-3xl font-bold text-green-700 mt-3">0</p>
                </div>

                <div class="bg-white rounded-lg shadow p-6 border-t-4 border-yellow-600">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase">Convocatoria</h3>
                    <p class="text-lg font-bold text-yellow-600 mt-3">Activa</p>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>