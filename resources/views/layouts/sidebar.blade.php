<aside class="w-72 h-screen bg-slate-900 text-white flex flex-col overflow-y-auto">

    <!-- LOGO -->
    <div class="px-6 py-6 border-b border-slate-700">

        <h1 class="text-2xl font-bold tracking-wide text-white">
            SGIPFP
        </h1>

        <p class="text-xs text-slate-300 mt-1">
            Sistema de Gestión Institucional
        </p>

    </div>

    <!-- USUARIO -->
    <div class="px-6 py-5 border-b border-slate-700">

        <p class="text-xs uppercase tracking-wide text-slate-400">
            Usuario autenticado
        </p>

        <p class="font-semibold text-white mt-2">
            {{ auth()->user()->name ?? 'Usuario' }}
        </p>

        <div class="mt-3">

            <span class="px-3 py-1 text-xs bg-slate-700 text-slate-200">

                Rol:

                @if(auth()->user()->rol == 1)
                    Usuario
                @elseif(auth()->user()->rol == 2)
                    Coordinador
                @elseif(auth()->user()->rol == 3)
                    Administrador
                @else
                    Sin rol
                @endif

            </span>

        </div>

    </div>

    <!-- MENU -->
    <nav class="flex-1 px-4 py-5 space-y-2">

        <!-- ============================= -->
        <!-- USUARIO -->
        <!-- ============================= -->
        @if(auth()->user()->rol == 1)

            <a href="{{ route('dashboard.usuario') }}"
               class="flex items-center gap-3 px-4 py-3 transition rounded-md
               {{ request()->routeIs('dashboard.usuario') ? 'bg-blue-900 text-white' : 'hover:bg-slate-800 text-slate-200' }}">

                <span>🏠</span>
                <span>Dashboard</span>

            </a>

            <a href="#"
               class="flex items-center gap-3 px-4 py-3 rounded-md hover:bg-slate-800 transition">

                <span>📝</span>
                <span>Datos Generales</span>

            </a>

            <a href="#"
               class="flex items-center gap-3 px-4 py-3 rounded-md hover:bg-slate-800 transition">

                <span>📄</span>
                <span>Solicitud</span>

            </a>

            <a href="#"
               class="flex items-center gap-3 px-4 py-3 rounded-md hover:bg-slate-800 transition">

                <span>📁</span>
                <span>Documentación</span>

            </a>

            <a href="#"
               class="flex items-center gap-3 px-4 py-3 rounded-md hover:bg-slate-800 transition">

                <span>📊</span>
                <span>Informes</span>

            </a>

        @endif

        <!-- ============================= -->
        <!-- COORDINADOR -->
        <!-- ============================= -->
        @if(auth()->user()->rol == 2)

            <a href="{{ route('dashboard.coordinador') }}"
               class="flex items-center gap-3 px-4 py-3 transition rounded-md
               {{ request()->routeIs('dashboard.coordinador') ? 'bg-indigo-900 text-white' : 'hover:bg-slate-800 text-slate-200' }}">

                <span>🏠</span>
                <span>Dashboard</span>

            </a>

            <a href="#"
               class="flex items-center gap-3 px-4 py-3 rounded-md hover:bg-slate-800 transition">

                <span>📄</span>
                <span>Solicitudes</span>

            </a>

            <a href="#"
               class="flex items-center gap-3 px-4 py-3 rounded-md hover:bg-slate-800 transition">

                <span>✔</span>
                <span>Revisiones</span>

            </a>

            <a href="#"
               class="flex items-center gap-3 px-4 py-3 rounded-md hover:bg-slate-800 transition">

                <span>📈</span>
                <span>Seguimiento</span>

            </a>

        @endif

        <!-- ADMINISTRADOR -->
        <!-- ============================= -->
        @if(auth()->user()->rol == 3)

            {{-- DASHBOARD --}}
            <a href="{{ route('dashboard.administrador') }}"
            class="flex items-center gap-3 px-4 py-3 transition rounded-lg text-sm font-medium
            {{ request()->routeIs('dashboard.administrador')
                    ? 'bg-slate-800 text-white border-l-4 border-emerald-500'
                    : 'hover:bg-slate-800 text-slate-200' }}">

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.8"
                        d="M3 12l2-2m0 0l7-7 7 7m-9 2v8m0-8H5m7 0h7" />
                </svg>

                <span>Dashboard</span>
            </a>


            {{-- USUARIOS --}}
            <a href="{{ route('administrador.usuarios.index') }}"
            class="flex items-center gap-3 px-4 py-3 text-sm font-medium transition rounded-lg
            {{ request()->routeIs('administrador.usuarios.*')
                    ? 'bg-slate-800 text-white border-l-4 border-indigo-500'
                    : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.8"
                        d="M17 20h5V4H2v16h5m10 0v-2a4 4 0 00-4-4H9a4 4 0 00-4 4v2m12 0H5m12 0h-2m-8 0H5m4-10a4 4 0 110-8 4 4 0 010 8zm6 4a3 3 0 100-6 3 3 0 000 6z" />
                </svg>

                <span>Usuarios</span>
            </a>


            {{-- COORDINADORES --}}
            <a href="#"
            class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition">

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.8"
                        d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422A12.083 12.083 0 0112 20.055a12.083 12.083 0 01-6.16-9.477L12 14z" />
                </svg>

                <span>Coordinadores</span>
            </a>


            {{-- CONVOCATORIAS --}}
            <a href="{{ route('administrador.convocatorias.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition
            {{ request()->routeIs('administrador.convocatorias.*')
                    ? 'bg-slate-800 text-white border-l-4 border-cyan-500'
                    : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.8"
                        d="M8 7V3m8 4V3m-9 8h10m-13 9h16a2 2 0 002-2V7a2 2 0 00-2-2H4a2 2 0 00-2 2v11a2 2 0 002 2z" />
                </svg>

                <span>Convocatorias</span>
            </a>


            {{-- CENTROS UNIVERSITARIOS --}}
            <a href="{{ route('administrador.centros-universitarios.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition
            {{ request()->routeIs('administrador.centros-universitarios.*')
                    ? 'bg-slate-800 text-white border-l-4 border-amber-500'
                    : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.8"
                        d="M3 21h18M5 21V7l7-4 7 4v14M9 9h.01M15 9h.01M9 13h.01M15 13h.01M9 17h.01M15 17h.01" />
                </svg>

                <span>Centros Universitarios</span>
            </a>


            {{-- =========================================
            CATÁLOGOS
            ========================================= --}}
            <div x-data="{ openCatalogos: {{ request()->routeIs('administrador.catalogos.*') ? 'true' : 'false' }} }">

                {{-- BOTÓN PRINCIPAL --}}
                <button type="button"
                        @click="openCatalogos = !openCatalogos"
                        class="w-full flex items-center justify-between px-5 py-4 rounded-lg transition
                        {{ request()->routeIs('administrador.catalogos.*')
                            ? 'bg-slate-800 text-white border-l-4 border-yellow-500'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                            <div class="flex items-center gap-4">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-5 h-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M3 7h5l2 2h11v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7z" />
                                </svg>

                                <span class="font-semibold">
                                    Catálogos
                                </span>

                            </div>

                    <i class="bi"
                    :class="openCatalogos ? 'bi-chevron-up' : 'bi-chevron-down'"></i>
                </button>

                {{-- SUBMENÚ --}}
                <div x-show="openCatalogos"
                    x-transition
                    class="mt-2 ml-8 space-y-1">

                    {{-- MODALIDADES --}}
                    <a href="{{ route('administrador.catalogos.modalidades.index') }}"
                    class="flex items-center gap-3 px-5 py-3 rounded-lg transition text-sm
                    {{ request()->routeIs('administrador.catalogos.modalidades.*')
                            ? 'bg-slate-700 text-white border-l-4 border-yellow-500'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i class="bi bi-list-check"></i>
                        <span>Modalidades</span>
                    </a>

                    {{-- ORIENTACIONES --}}
                    <a href="{{ route('administrador.catalogos.orientaciones.index') }}"
                    class="flex items-center gap-3 px-5 py-3 rounded-lg transition text-sm
                    {{ request()->routeIs('administrador.catalogos.orientaciones.*')
                            ? 'bg-slate-700 text-white border-l-4 border-yellow-500'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i class="bi bi-diagram-3"></i>
                        <span>Orientaciones</span>
                    </a>

                    {{-- NIVELES ACADÉMICOS --}}
                    <a href="{{ route('administrador.catalogos.niveles-academicos.index') }}"
                    class="flex items-center gap-3 px-5 py-3 rounded-lg transition text-sm
                    {{ request()->routeIs('administrador.catalogos.niveles-academicos.*')
                            ? 'bg-slate-700 text-white border-l-4 border-yellow-500'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i class="bi bi-mortarboard"></i>
                        <span>Niveles Académicos</span>
                    </a>

                    {{-- TEMAS --}}
                    <a href="{{ route('administrador.catalogos.temas.index') }}"
                    class="flex items-center gap-3 px-5 py-3 rounded-lg transition text-sm
                    {{ request()->routeIs('administrador.catalogos.temas.*')
                            ? 'bg-slate-700 text-white border-l-4 border-yellow-500'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i class="bi bi-tags"></i>
                        <span>Temas</span>
                    </a>

                    {{-- CATEGORÍAS DE RUBROS --}}
                    <a href="{{ route('administrador.catalogos.categorias-rubros.index') }}"
                    class="flex items-center gap-3 px-5 py-3 rounded-lg transition text-sm
                    {{ request()->routeIs('administrador.catalogos.categorias-rubros.*')
                            ? 'bg-slate-700 text-white border-l-4 border-yellow-500'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i class="bi bi-diagram-3"></i>
                        <span>Categorías de Rubros</span>
                    </a>

                    {{-- RUBROS --}}
                    <a href="{{ route('administrador.catalogos.rubros.index') }}"
                    class="flex items-center gap-3 px-5 py-3 rounded-lg transition text-sm
                    {{ request()->routeIs('administrador.catalogos.rubros.*')
                            ? 'bg-slate-700 text-white border-l-4 border-yellow-500'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i class="bi bi-cash-coin"></i>
                        <span>Rubros</span>
                    </a>

                </div>

            </div>


            {{-- REPORTES --}}
            <a href="#"
            class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition">

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.8"
                        d="M9 17v-6m4 6V7m4 10v-3M4 19h16" />
                </svg>

                <span>Reportes</span>
            </a>


            {{-- CONFIGURACIÓN --}}
            <a href="#"
            class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition">

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.8"
                        d="M11.983 13.938a2 2 0 100-3.876 2 2 0 000 3.876z" />

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.8"
                        d="M20.59 13.41l-1.16-.67a1 1 0 01-.48-1.12l.22-1.3a1 1 0 00-.98-1.17h-1.34a1 1 0 01-.95-.69l-.44-1.27a1 1 0 00-1.19-.63l-1.3.31a1 1 0 01-1.08-.31l-.9-1.03a1 1 0 00-1.52 0l-.9 1.03a1 1 0 01-1.08.31l-1.3-.31a1 1 0 00-1.19.63l-.44 1.27a1 1 0 01-.95.69H2.79a1 1 0 00-.98 1.17l.22 1.3a1 1 0 01-.48 1.12l-1.16.67a1 1 0 000 1.73l1.16.67a1 1 0 01.48 1.12l-.22 1.3a1 1 0 00.98 1.17h1.34a1 1 0 01.95.69l.44 1.27a1 1 0 001.19.63l1.3-.31a1 1 0 011.08.31l.9 1.03a1 1 0 001.52 0l.9-1.03a1 1 0 011.08-.31l1.3.31a1 1 0 001.19-.63l.44-1.27a1 1 0 01.95-.69h1.34a1 1 0 00.98-1.17l-.22-1.3a1 1 0 01.48-1.12l1.16-.67a1 1 0 000-1.73z" />
                </svg>

                <span>Configuración</span>
            </a>

        @endif

    </nav>

    <!-- LOGOUT -->
    <div class="px-4 py-5 border-t border-slate-700 mt-auto">

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                    class="w-full px-4 py-3 bg-red-700 text-white hover:bg-red-800 transition rounded-md">

                Cerrar sesión

            </button>

        </form>

    </div>

</aside>