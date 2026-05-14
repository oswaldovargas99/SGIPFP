<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Administrador\UsuarioController;
use App\Http\Controllers\Administrador\ConvocatoriaController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | REDIRECCIÓN PRINCIPAL
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', function () {

        $user = auth()->user();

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
    | DASHBOARD USUARIO
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:1')->group(function () {

        Route::get('/usuario/dashboard', [
            DashboardController::class,
            'usuario'
        ])->name('dashboard.usuario');

    });

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD COORDINADOR
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:2')->group(function () {

        Route::get('/coordinador/dashboard', [
            DashboardController::class,
            'coordinador'
        ])->name('dashboard.coordinador');

    });

    /*
    |--------------------------------------------------------------------------
    | ÁREA ADMINISTRADOR
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:3')->group(function () {

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD ADMINISTRADOR
        |--------------------------------------------------------------------------
        */
        Route::get('/administrador/dashboard', [
            DashboardController::class,
            'administrador'
        ])->name('dashboard.administrador');

        /*
        |--------------------------------------------------------------------------
        | CRUD USUARIOS
        |--------------------------------------------------------------------------
        */
        Route::prefix('administrador')
            ->name('administrador.')
            ->group(function () {

                Route::resource('usuarios', UsuarioController::class);

                Route::patch('usuarios/{usuario}/estatus', [
                    UsuarioController::class,
                    'cambiarEstatus'
                ])->name('usuarios.estatus');

            
              /*
                |--------------------------------------------------------------------------
                | CRUD CONVOCATORIAS
                |--------------------------------------------------------------------------
                */

                Route::resource(
                    'convocatorias',
                    ConvocatoriaController::class
                );

                /*
                |--------------------------------------------------------------------------
                | CAMBIAR ESTATUS CONVOCATORIA
                |--------------------------------------------------------------------------
                */

                Route::patch('convocatorias/{convocatoria}/estatus', [
                    ConvocatoriaController::class,
                    'cambiarEstatus'
                ])->name('convocatorias.estatus');

            });

    });

});