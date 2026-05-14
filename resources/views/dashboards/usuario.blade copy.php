<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Usuario
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white border-l-4 border-blue-900 shadow-sm rounded-lg p-6 mb-6">
                <h1 class="text-2xl font-bold text-blue-900">
                    Bienvenido al Sistema SGIPFP
                </h1>
                <p class="text-gray-600 mt-2">
                    Desde este panel podrá registrar, consultar y dar seguimiento a su información dentro del sistema.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="bg-white rounded-lg shadow p-6 border-t-4 border-blue-900">
                    <h3 class="text-lg font-semibold text-gray-700">Datos generales</h3>
                    <p class="text-sm text-gray-500 mt-2">
                        Capture o actualice la información del programa de posgrado.
                    </p>
                    <a href="#" class="inline-block mt-4 px-4 py-2 bg-blue-900 text-white rounded-md text-sm hover:bg-blue-800">
                        Ir al módulo
                    </a>
                </div>

                <div class="bg-white rounded-lg shadow p-6 border-t-4 border-yellow-600">
                    <h3 class="text-lg font-semibold text-gray-700">Solicitud</h3>
                    <p class="text-sm text-gray-500 mt-2">
                        Registre la solicitud correspondiente a la convocatoria activa.
                    </p>
                    <a href="#" class="inline-block mt-4 px-4 py-2 bg-yellow-600 text-white rounded-md text-sm hover:bg-yellow-500">
                        Ir al módulo
                    </a>
                </div>

                <div class="bg-white rounded-lg shadow p-6 border-t-4 border-green-700">
                    <h3 class="text-lg font-semibold text-gray-700">Documentación</h3>
                    <p class="text-sm text-gray-500 mt-2">
                        Adjunte los documentos requeridos para completar su expediente.
                    </p>
                    <a href="#" class="inline-block mt-4 px-4 py-2 bg-green-700 text-white rounded-md text-sm hover:bg-green-600">
                        Ir al módulo
                    </a>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>