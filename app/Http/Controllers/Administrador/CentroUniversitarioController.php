<?php

namespace App\Http\Controllers\Administrador;

use App\Http\Controllers\Controller;
use App\Models\Administrador\CentroUniversitario;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CentroUniversitarioController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $centrosUniversitarios = CentroUniversitario::query()
            ->when($buscar, function ($query, $buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('centro_universitario', 'like', "%{$buscar}%")
                      ->orWhere('siglas', 'like', "%{$buscar}%")
                      ->orWhere('nombre_rector', 'like', "%{$buscar}%")
                      ->orWhere('municipio', 'like', "%{$buscar}%")
                      ->orWhere('estado', 'like', "%{$buscar}%");
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(5)
            ->withQueryString();

        return view('administrador.centros-universitarios.index', compact('centrosUniversitarios', 'buscar'));
    }

    public function create()
    {
        return view('administrador.centros-universitarios.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_rector' => ['required', 'string', 'max:255'],
            'tipo_centro_universitario' => ['required', 'string', 'max:100'],
            'centro_universitario' => ['required', 'string', 'max:255', 'unique:pfp_centros_universitarios,centro_universitario'],
            'siglas' => ['required', 'string', 'max:20', 'unique:pfp_centros_universitarios,siglas'],
            'direccion' => ['required', 'string', 'max:255'],
            'telefonos' => ['required', 'string', 'max:100'],
            'sitio_web' => ['nullable', 'string', 'max:255'],
            'colonia' => ['required', 'string', 'max:150'],
            'codigo_postal' => ['required', 'string', 'max:10'],
            'municipio' => ['required', 'string', 'max:150'],
            'estado' => ['required', 'string', 'max:150'],
            'pais' => ['required', 'string', 'max:150'],
            'vigente' => ['required', 'boolean'],
        ]);

        CentroUniversitario::create($request->only([
            'nombre_rector',
            'tipo_centro_universitario',
            'centro_universitario',
            'siglas',
            'direccion',
            'telefonos',
            'sitio_web',
            'colonia',
            'codigo_postal',
            'municipio',
            'estado',
            'pais',
            'vigente',
        ]));

        return redirect()
            ->route('administrador.centros-universitarios.index')
            ->with('success_create', 'Centro Universitario registrado correctamente.');
    }

    public function show(CentroUniversitario $centros_universitario)
    {
        return view('administrador.centros-universitarios.show', [
            'centroUniversitario' => $centros_universitario,
        ]);
    }

    public function edit(CentroUniversitario $centros_universitario)
    {
        return view('administrador.centros-universitarios.edit', [
            'centroUniversitario' => $centros_universitario,
        ]);
    }

    public function update(Request $request, CentroUniversitario $centros_universitario)
    {
        $request->validate([
            'nombre_rector' => ['required', 'string', 'max:255'],
            'tipo_centro_universitario' => ['required', 'string', 'max:100'],
            'centro_universitario' => [
                'required',
                'string',
                'max:255',
                Rule::unique('pfp_centros_universitarios', 'centro_universitario')
                    ->ignore($centros_universitario->id),
            ],
            'siglas' => [
                'required',
                'string',
                'max:20',
                Rule::unique('pfp_centros_universitarios', 'siglas')
                    ->ignore($centros_universitario->id),
            ],
            'direccion' => ['required', 'string', 'max:255'],
            'telefonos' => ['required', 'string', 'max:100'],
            'sitio_web' => ['nullable', 'string', 'max:255'],
            'colonia' => ['required', 'string', 'max:150'],
            'codigo_postal' => ['required', 'string', 'max:10'],
            'municipio' => ['required', 'string', 'max:150'],
            'estado' => ['required', 'string', 'max:150'],
            'pais' => ['required', 'string', 'max:150'],
            'vigente' => ['required', 'boolean'],
        ]);

        $centros_universitario->update($request->only([
            'nombre_rector',
            'tipo_centro_universitario',
            'centro_universitario',
            'siglas',
            'direccion',
            'telefonos',
            'sitio_web',
            'colonia',
            'codigo_postal',
            'municipio',
            'estado',
            'pais',
            'vigente',
        ]));

        return redirect()
            ->route('administrador.centros-universitarios.index')
            ->with('success_update', 'Centro Universitario actualizado correctamente.');
    }

    public function destroy(CentroUniversitario $centros_universitario)
    {
        $centros_universitario->delete();

        return redirect()
            ->route('administrador.centros-universitarios.index')
            ->with('success_delete', 'Centro Universitario eliminado correctamente.');
    }

    public function cambiarEstatus(CentroUniversitario $centros_universitario)
    {
        $centros_universitario->update([
            'vigente' => ! $centros_universitario->vigente,
        ]);

        return redirect()
            ->route('administrador.centros-universitarios.index')
            ->with('success_status', 'Estatus del Centro Universitario actualizado correctamente.');
    }
}