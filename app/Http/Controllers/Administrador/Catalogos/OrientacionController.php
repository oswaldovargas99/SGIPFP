<?php

namespace App\Http\Controllers\Administrador\Catalogos;

use App\Http\Controllers\Controller;
use App\Models\Administrador\Catalogos\Orientacion;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrientacionController extends Controller
{
    /**
     * Listado de orientaciones.
     */
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $orientaciones = Orientacion::query()
            ->when($buscar, function ($query, $buscar) {

                $query->where(function ($q) use ($buscar) {

                    $q->where('nombre', 'like', "%{$buscar}%")
                      ->orWhere('descripcion', 'like', "%{$buscar}%");

                });

            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view(
            'administrador.catalogos.orientaciones.index',
            compact('orientaciones', 'buscar')
        );
    }

    /**
     * Formulario de creación.
     */
    public function create()
    {
        return view('administrador.catalogos.orientaciones.create');
    }

    /**
     * Guardar orientación.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'nombre' => [
                'required',
                'string',
                'max:255',
                'unique:pfp_orientaciones,nombre',
            ],

            'descripcion' => [
                'nullable',
                'string',
            ],

            'vigente' => [
                'required',
                'boolean',
            ],

        ]);

        Orientacion::create($validated);

        return redirect()
            ->route('administrador.catalogos.orientaciones.index')
            ->with('success_create', 'La orientación fue registrada correctamente.');
    }

    /**
     * Mostrar orientación.
     */
    public function show(Orientacion $orientacion)
    {
        return view(
            'administrador.catalogos.orientaciones.show',
            compact('orientacion')
        );
    }

    /**
     * Formulario de edición.
     */
    public function edit(Orientacion $orientacion)
    {
        return view(
            'administrador.catalogos.orientaciones.edit',
            compact('orientacion')
        );
    }

    /**
     * Actualizar orientación.
     */
    public function update(Request $request, Orientacion $orientacion)
    {
        $validated = $request->validate([

            'nombre' => [
                'required',
                'string',
                'max:255',

                Rule::unique('pfp_orientaciones', 'nombre')
                    ->ignore($orientacion->id),
            ],

            'descripcion' => [
                'nullable',
                'string',
            ],

            'vigente' => [
                'required',
                'boolean',
            ],

        ]);

        $orientacion->update($validated);

        return redirect()
            ->route('administrador.catalogos.orientaciones.index')
            ->with('success_update', 'La orientación fue actualizada correctamente.');
    }

    /**
     * Eliminar orientación.
     */
    public function destroy(Orientacion $orientacion)
    {
        $orientacion->delete();

        return redirect()
            ->route('administrador.catalogos.orientaciones.index')
            ->with('success_delete', 'La orientación fue eliminada correctamente.');
    }

    /**
     * Cambiar estatus.
     */
    public function estatus(Orientacion $orientacion)
    {
        $orientacion->update([
            'vigente' => !$orientacion->vigente
        ]);

        return redirect()
            ->route('administrador.catalogos.orientaciones.index')
            ->with('success_status', 'El estatus de la orientación fue actualizado.');
    }
}