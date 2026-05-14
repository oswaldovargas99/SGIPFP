<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| RUTAS PROTEGIDAS (AUTENTICACIÓN)
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD PRINCIPAL (REDIRECCIÓN POR ROL)
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', function () {

        $user = auth()->user();

        // Validación de seguridad
        if (!$user) {
            abort(403, 'Usuario no autenticado');
        }

        switch ((int) $user->rol) {
            case 1:
                return redirect()->route('dashboard.usuario');
            case 2:
                return redirect()->route('dashboard.coordinador');
            case 3:
                return redirect()->route('dashboard.administrador');
            default:
                abort(403, 'Rol no autorizado');
        }

    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD USUARIO (ROL 1)
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:1'])->group(function () {
        Route::get('/usuario/dashboard', function () {
            return view('dashboards.usuario');
        })->name('dashboard.usuario');
    });

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD COORDINADOR (ROL 2)
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:2'])->group(function () {
        Route::get('/coordinador/dashboard', function () {
            return view('dashboards.coordinador');
        })->name('dashboard.coordinador');
    });

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD ADMINISTRADOR (ROL 3)
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:3'])->group(function () {
        Route::get('/administrador/dashboard', function () {
            return view('dashboards.administrador');
        })->name('dashboard.administrador');
    });
});