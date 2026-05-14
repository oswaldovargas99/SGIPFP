<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Administrador\UsuarioController;
use App\Http\Controllers\Administrador\ConvocatoriaController;
use App\Http\Controllers\Administrador\CentroUniversitarioController;
use App\Http\Controllers\Administrador\Catalogos\ModalidadController;
use App\Http\Controllers\Administrador\Catalogos\OrientacionController;
use App\Http\Controllers\Administrador\Catalogos\NivelAcademicoController;
use App\Http\Controllers\Administrador\Catalogos\TemaController;
use App\Http\Controllers\Administrador\Catalogos\RubroController;
use App\Http\Controllers\Administrador\Catalogos\CategoriaRubroController;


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

    Route::get('/administrador/dashboard', [
        DashboardController::class,
        'administrador'
    ])->name('dashboard.administrador');

    Route::prefix('administrador')
        ->name('administrador.')
        ->group(function () {

            /*
            |--------------------------------------------------------------------------
            | USUARIOS
            |--------------------------------------------------------------------------
            */
            
            Route::resource('usuarios', UsuarioController::class);

            Route::patch('usuarios/{usuario}/estatus', [
                UsuarioController::class,
                'cambiarEstatus'
            ])->name('usuarios.estatus');


            /*
            |--------------------------------------------------------------------------
            | CONVOCATORIAS
            |--------------------------------------------------------------------------
            */

            Route::resource('convocatorias', ConvocatoriaController::class);

            Route::patch('convocatorias/{convocatoria}/estatus', [
                ConvocatoriaController::class,
                'cambiarEstatus'
            ])->name('convocatorias.estatus');

            /*
            |--------------------------------------------------------------------------
            | CENTROS - UNIVERSITARIOS
            |--------------------------------------------------------------------------
            */

            Route::resource('centros-universitarios', CentroUniversitarioController::class);

            Route::patch('centros-universitarios/{centros_universitario}/estatus', [
                CentroUniversitarioController::class,
                'cambiarEstatus'
            ])->name('centros-universitarios.estatus');

            /*
            |--------------------------------------------------------------------------
            | CATÁLOGOS
            |--------------------------------------------------------------------------
            */
            Route::prefix('catalogos')->name('catalogos.')->group(function () {

                    /*
                    |--------------------------------------------------------------------------
                    | MODALIDADES
                    |--------------------------------------------------------------------------
                    */

                    Route::resource('modalidades', ModalidadController::class)->parameters(['modalidades' => 'modalidad']);

                    Route::patch('modalidades/{modalidad}/estatus', [ModalidadController::class,'estatus'])->name('modalidades.estatus');

                    /*
                    |--------------------------------------------------------------------------
                    | ORIENTACIONES
                    |--------------------------------------------------------------------------
                    */

                    Route::resource('orientaciones', OrientacionController::class)->parameters(['orientaciones' => 'orientacion']);

                    Route::patch('orientaciones/{orientacion}/estatus', [OrientacionController::class,'estatus'])->name('orientaciones.estatus');

                    /*
                    |--------------------------------------------------------------------------
                    | NIVELES ACADEMICOS
                    |--------------------------------------------------------------------------
                    */

                    Route::resource('niveles-academicos', NivelAcademicoController::class)->parameters(['niveles-academicos' => 'niveles_academico']);

                    Route::patch('niveles-academicos/{niveles_academico}/estatus', [NivelAcademicoController::class,'estatus'])->name('niveles-academicos.estatus');

                    /*
                    |--------------------------------------------------------------------------
                    | TEMAS
                    |--------------------------------------------------------------------------
                    */
                    Route::resource('temas', TemaController::class)->parameters(['temas' => 'tema']);

                    Route::patch('temas/{tema}/estatus', [TemaController::class,'estatus'])->name('temas.estatus');

                    /*
                    |--------------------------------------------------------------------------
                    | RUBROS
                    |--------------------------------------------------------------------------
                    */

                    Route::resource('rubros', RubroController::class)->parameters(['rubros' => 'rubro']);

                    Route::patch('rubros/{rubro}/estatus',[RubroController::class, 'estatus'])->name('rubros.estatus');

                    /*
                    |--------------------------------------------------------------------------
                    | CATEGORÍAS DE RUBROS
                    |--------------------------------------------------------------------------
                    */

                    Route::resource('categorias-rubros', CategoriaRubroController::class)->parameters(['categorias-rubros' => 'categoria_rubro']);

                    Route::patch('categorias-rubros/{categoria_rubro}/estatus',[CategoriaRubroController::class, 'estatus'])->name('categorias-rubros.estatus');

                });

        });

});

});