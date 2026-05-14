<?php

namespace App\Http\Controllers\Administrador\Catalogos;

use App\Http\Controllers\Controller;
use App\Models\Administrador\Catalogos\Tema;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $temas = Tema::query()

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
            'administrador.catalogos.temas.index',
            compact('temas', 'buscar')
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('administrador.catalogos.temas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'nombre' => [
                'required',
                'string',
                'max:150',
                'unique:pfp_temas,nombre',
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

        Tema::create($validated);

        return redirect()
            ->route('administrador.catalogos.temas.index')
            ->with('success_create', 'El tema fue registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tema $tema)
    {
        return view(
            'administrador.catalogos.temas.show',
            compact('tema')
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tema $tema)
    {
        return view(
            'administrador.catalogos.temas.edit',
            compact('tema')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tema $tema)
    {
        $validated = $request->validate([

            'nombre' => [
                'required',
                'string',
                'max:150',
                Rule::unique('pfp_temas', 'nombre')
                    ->ignore($tema->id),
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

        $tema->update($validated);

        return redirect()
            ->route('administrador.catalogos.temas.index')
            ->with('success_update', 'El tema fue actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tema $tema)
    {
        $tema->delete();

        return redirect()
            ->route('administrador.catalogos.temas.index')
            ->with('success_delete', 'El tema fue eliminado correctamente.');
    }

    /**
     * Cambiar estatus
     */
    public function estatus(Tema $tema)
    {
        $tema->update([

            'vigente' => !$tema->vigente,

        ]);

        return redirect()
            ->route('administrador.catalogos.temas.index')
            ->with('success_status', 'El estatus del tema fue actualizado correctamente.');
    }
}