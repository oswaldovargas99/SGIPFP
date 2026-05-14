<?php

namespace App\Http\Controllers;

use App\Models\Usuario\Usuario;

class DashboardController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD ADMINISTRADOR
    |--------------------------------------------------------------------------
    */
    public function administrador()
    {
        $totalUsuarios = Usuario::where('rol', 1)->count();

        $totalCoordinadores = Usuario::where('rol', 2)->count();

        $totalAdministradores = Usuario::where('rol', 3)->count();

        $totalGeneral = Usuario::count();

        return view('dashboards.administrador', compact(
            'totalUsuarios',
            'totalCoordinadores',
            'totalAdministradores',
            'totalGeneral'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD COORDINADOR
    |--------------------------------------------------------------------------
    */
    public function coordinador()
    {
        $totalSolicitudes = 0;

        $solicitudesPendientes = 0;

        $solicitudesRevisadas = 0;

        return view('dashboards.coordinador', compact(
            'totalSolicitudes',
            'solicitudesPendientes',
            'solicitudesRevisadas'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD USUARIO
    |--------------------------------------------------------------------------
    */
    public function usuario()
    {
        return view('dashboards.usuario');
    }
}