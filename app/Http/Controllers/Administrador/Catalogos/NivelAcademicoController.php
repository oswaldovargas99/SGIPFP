<?php

namespace App\Http\Controllers\Administrador\Catalogos;

use App\Http\Controllers\Controller;
use App\Models\Administrador\Catalogos\NivelAcademico;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NivelAcademicoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $nivelesAcademicos = NivelAcademico::query()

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
            'administrador.catalogos.niveles-academicos.index',
            compact('nivelesAcademicos', 'buscar')
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('administrador.catalogos.niveles-academicos.create');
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
                'unique:pfp_niveles_academicos,nombre',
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

        NivelAcademico::create($validated);

        return redirect()
            ->route('administrador.catalogos.niveles-academicos.index')
            ->with('success_create', 'El nivel académico fue registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(NivelAcademico $niveles_academico)
    {
        return view(
            'administrador.catalogos.niveles-academicos.show',
            [
                'nivelAcademico' => $niveles_academico
            ]
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(NivelAcademico $niveles_academico)
    {
        return view(
            'administrador.catalogos.niveles-academicos.edit',
            [
                'nivelAcademico' => $niveles_academico
            ]
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, NivelAcademico $niveles_academico)
    {
        $validated = $request->validate([

            'nombre' => [
                'required',
                'string',
                'max:150',
                Rule::unique('pfp_niveles_academicos', 'nombre')
                    ->ignore($niveles_academico->id),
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

        $niveles_academico->update($validated);

        return redirect()
            ->route('administrador.catalogos.niveles-academicos.index')
            ->with('success_update', 'El nivel académico fue actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(NivelAcademico $niveles_academico)
    {
        $niveles_academico->delete();

        return redirect()
            ->route('administrador.catalogos.niveles-academicos.index')
            ->with('success_delete', 'El nivel académico fue eliminado correctamente.');
    }

    /**
     * Cambiar estatus
     */
    public function estatus(NivelAcademico $niveles_academico)
    {
        $niveles_academico->update([

            'vigente' => !$niveles_academico->vigente,

        ]);

        return redirect()
            ->route('administrador.catalogos.niveles-academicos.index')
            ->with('success_status', 'El estatus del nivel académico fue actualizado correctamente.');
    }
}