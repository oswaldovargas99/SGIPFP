<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-slate-800">
                    Dashboard Usuario
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Sistema de Gestión de Información del Programa de Fortalecimiento del Posgrado
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-slate-100 min-h-screen">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- ENCABEZADO -->
            <div class="bg-white shadow-sm border-l-4 border-blue-900 p-6 mb-8">

                <h1 class="text-3xl font-bold text-blue-900">
                    Panel General de Usuario
                </h1>

                <p class="text-slate-500 mt-2">
                    Desde este panel podrá capturar, actualizar y dar seguimiento a la información correspondiente a la convocatoria activa del sistema SGIPFP.
                </p>

            </div>

            <!-- ACCESOS RÁPIDOS -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- DATOS GENERALES -->
                <div class="bg-white shadow-sm border-t-4 border-blue-900 p-6">

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm uppercase text-slate-500">
                                Datos Generales
                            </p>

                            <h2 class="text-xl font-bold text-blue-900 mt-3">
                                Captura de Información
                            </h2>
                        </div>

                        <div class="text-blue-900 text-5xl">
                            📝
                        </div>

                    </div>

                    <p class="text-slate-500 mt-4 text-sm leading-relaxed">
                        Capture y actualice la información general relacionada con el programa de posgrado.
                    </p>

                    <div class="mt-5">
                        <a href="#"
                           class="inline-flex items-center px-4 py-2 bg-blue-900 text-white text-sm font-medium hover:bg-blue-800 transition">

                            Ir al módulo

                        </a>
                    </div>

                </div>

                <!-- SOLICITUD -->
                <div class="bg-white shadow-sm border-t-4 border-yellow-500 p-6">

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm uppercase text-slate-500">
                                Solicitud
                            </p>

                            <h2 class="text-xl font-bold text-yellow-600 mt-3">
                                Registro de Solicitud
                            </h2>
                        </div>

                        <div class="text-yellow-500 text-5xl">
                            📄
                        </div>

                    </div>

                    <p class="text-slate-500 mt-4 text-sm leading-relaxed">
                        Registre la solicitud correspondiente a la convocatoria vigente.
                    </p>

                    <div class="mt-5">
                        <a href="#"
                           class="inline-flex items-center px-4 py-2 bg-yellow-500 text-white text-sm font-medium hover:bg-yellow-400 transition">

                            Ir al módulo

                        </a>
                    </div>

                </div>

                <!-- DOCUMENTACIÓN -->
                <div class="bg-white shadow-sm border-t-4 border-emerald-700 p-6">

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm uppercase text-slate-500">
                                Documentación
                            </p>

                            <h2 class="text-xl font-bold text-emerald-700 mt-3">
                                Carga de Archivos
                            </h2>
                        </div>

                        <div class="text-emerald-700 text-5xl">
                            📁
                        </div>

                    </div>

                    <p class="text-slate-500 mt-4 text-sm leading-relaxed">
                        Adjunte los documentos requeridos para completar el expediente digital.
                    </p>

                    <div class="mt-5">
                        <a href="#"
                           class="inline-flex items-center px-4 py-2 bg-emerald-700 text-white text-sm font-medium hover:bg-emerald-600 transition">

                            Ir al módulo

                        </a>
                    </div>

                </div>

            </div>

            <!-- BLOQUE INFORMATIVO -->
            <div class="bg-white shadow-sm mt-8 p-6 border-l-4 border-blue-900">

                <h3 class="text-xl font-bold text-slate-800 mb-3">
                    Estado del sistema
                </h3>

                <p class="text-slate-600 leading-relaxed">
                    El sistema SGIPFP se encuentra habilitado para el registro y seguimiento de información correspondiente a la convocatoria activa.
                </p>

            </div>

        </div>

    </div>

</x-app-layout>