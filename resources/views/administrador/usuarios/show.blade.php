<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">

            <div>
                <h2 class="text-2xl font-bold text-[#0f2744]">
                    Detalle del usuario
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Información general y configuración de acceso del usuario.
                </p>
            </div>

            <a href="{{ route('administrador.usuarios.index') }}"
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
                                Información del usuario
                            </h3>

                            <p class="text-sm text-slate-500 mt-1">
                                Consulta detallada del registro seleccionado.
                            </p>

                        </div>

                        {{-- BADGE ROL --}}
                        <div>

                            @switch($usuario->rol)

                                @case(1)

                                    <span class="px-4 py-2 bg-slate-100
                                                 text-slate-700 text-xs
                                                 font-semibold rounded-full">

                                        Usuario

                                    </span>

                                @break

                                @case(2)

                                    <span class="px-4 py-2 bg-blue-100
                                                 text-blue-700 text-xs
                                                 font-semibold rounded-full">

                                        Coordinador

                                    </span>

                                @break

                                @case(3)

                                    <span class="px-4 py-2 bg-green-100
                                                 text-green-700 text-xs
                                                 font-semibold rounded-full">

                                        Administrador

                                    </span>

                                @break

                            @endswitch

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
                                    ID del usuario
                                </p>

                                <p class="text-lg font-semibold text-[#0f2744] mt-1">
                                    #{{ $usuario->id }}
                                </p>
                            </div>

                            {{-- NOMBRE --}}
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Nombre completo
                                </p>

                                <p class="text-lg font-semibold text-[#0f2744] mt-1">
                                    {{ $usuario->name }}
                                </p>
                            </div>

                            {{-- CODIGO --}}
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Código
                                </p>

                                <p class="text-lg font-semibold text-[#0f2744] mt-1">
                                    {{ $usuario->codigo }}
                                </p>
                            </div>

                            {{-- CORREO --}}
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Correo electrónico
                                </p>

                                <p class="text-base text-slate-700 mt-1">
                                    {{ $usuario->email ?? 'Sin correo registrado' }}
                                </p>
                            </div>

                        </div>

                        {{-- COLUMNA DERECHA --}}
                        <div class="space-y-6">

                            {{-- ESTATUS --}}
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Estatus
                                </p>

                                <div class="mt-2">

                                    @if($usuario->activo)

                                        <span class="inline-flex items-center gap-2
                                                     text-sm font-semibold
                                                     text-green-700">

                                            <span class="w-2.5 h-2.5 bg-green-600 rounded-full"></span>

                                            Activo

                                        </span>

                                    @else

                                        <span class="inline-flex items-center gap-2
                                                     text-sm font-semibold
                                                     text-red-600">

                                            <span class="w-2.5 h-2.5 bg-red-600 rounded-full"></span>

                                            Inactivo

                                        </span>

                                    @endif

                                </div>
                            </div>

                            {{-- FECHA REGISTRO --}}
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Fecha de registro
                                </p>

                                <p class="text-base text-slate-700 mt-1">
                                    {{ $usuario->created_at->format('d/m/Y H:i') }}
                                </p>
                            </div>

                            {{-- FECHA ACTUALIZACIÓN --}}
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Última actualización
                                </p>

                                <p class="text-base text-slate-700 mt-1">
                                    {{ $usuario->updated_at->format('d/m/Y H:i') }}
                                </p>
                            </div>

                        </div>

                    </div>

                </div>

                {{-- FOOTER --}}
                <div class="px-6 py-5 bg-[#f8fafc] border-t border-slate-200">

                    <div class="flex items-center justify-end gap-3">

                        <a href="{{ route('administrador.usuarios.index') }}"
                           class="px-5 py-3 bg-slate-100
                                  text-slate-700 text-sm font-semibold
                                  rounded-xl hover:bg-slate-200
                                  transition">

                            Regresar

                        </a>

                        <a href="{{ route('administrador.usuarios.edit', $usuario) }}"
                           class="px-5 py-3 bg-[#1d2b44]
                                  text-white text-sm font-semibold
                                  rounded-xl hover:bg-[#162033]
                                  transition">

                            Editar usuario

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>