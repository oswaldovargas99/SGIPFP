<aside class="w-72 min-h-screen bg-slate-900 text-white fixed left-0 top-0 z-40">

    <div class="px-6 py-6 border-b border-slate-700">
        <h1 class="text-xl font-bold tracking-wide">
            SGIPFP
        </h1>
        <p class="text-xs text-slate-300 mt-1">
            Sistema de Gestión Institucional
        </p>
    </div>

    <div class="px-6 py-5 border-b border-slate-700">
        <p class="text-sm text-slate-300">Usuario</p>
        <p class="font-semibold text-white">
            {{ auth()->user()->name ?? 'Usuario' }}
        </p>

        <span class="inline-block mt-2 px-3 py-1 text-xs bg-slate-700 text-slate-200">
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

    <nav class="px-4 py-5 space-y-2">

        @if(auth()->user()->rol == 1)
            <a href="{{ route('dashboard.usuario') }}" class="block px-4 py-3 hover:bg-slate-800">
                Dashboard
            </a>

            <a href="#" class="block px-4 py-3 hover:bg-slate-800">
                Datos Generales
            </a>

            <a href="#" class="block px-4 py-3 hover:bg-slate-800">
                Solicitud
            </a>

            <a href="#" class="block px-4 py-3 hover:bg-slate-800">
                Documentación
            </a>

            <a href="#" class="block px-4 py-3 hover:bg-slate-800">
                Informes
            </a>
        @endif

        @if(auth()->user()->rol == 2)
            <a href="{{ route('dashboard.coordinador') }}" class="block px-4 py-3 hover:bg-slate-800">
                Dashboard
            </a>

            <a href="#" class="block px-4 py-3 hover:bg-slate-800">
                Solicitudes
            </a>

            <a href="#" class="block px-4 py-3 hover:bg-slate-800">
                Revisiones
            </a>

            <a href="#" class="block px-4 py-3 hover:bg-slate-800">
                Seguimiento
            </a>
        @endif

        @if(auth()->user()->rol == 3)
            <a href="{{ route('dashboard.administrador') }}" class="block px-4 py-3 hover:bg-slate-800">
                Dashboard
            </a>

            <a href="#" class="block px-4 py-3 hover:bg-slate-800">
                Usuarios
            </a>

            <a href="#" class="block px-4 py-3 hover:bg-slate-800">
                Coordinadores
            </a>

            <a href="#" class="block px-4 py-3 hover:bg-slate-800">
                Convocatorias
            </a>

            <a href="#" class="block px-4 py-3 hover:bg-slate-800">
                Catálogos
            </a>

            <a href="#" class="block px-4 py-3 hover:bg-slate-800">
                Reportes
            </a>

            <a href="#" class="block px-4 py-3 hover:bg-slate-800">
                Configuración
            </a>
        @endif

    </nav>

    <div class="absolute bottom-0 left-0 w-full px-4 py-5 border-t border-slate-700">
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="w-full px-4 py-3 bg-red-700 text-white hover:bg-red-800">
                Cerrar sesión
            </button>
        </form>
    </div>

</aside>