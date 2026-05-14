<?php

namespace App\Http\Controllers\Administrador\Catalogos;

use App\Http\Controllers\Controller;
use App\Models\Administrador\Catalogos\Modalidad;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ModalidadController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $modalidades = Modalidad::query()
            ->when($buscar, function ($query, $buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('nombre', 'like', "%{$buscar}%")
                      ->orWhere('descripcion', 'like', "%{$buscar}%");
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('administrador.catalogos.modalidades.index', compact('modalidades', 'buscar'));
    }

    public function create()
    {
        return view('administrador.catalogos.modalidades.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:150',
                'unique:pfp_modalidades,nombre',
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

        Modalidad::create($validated);

        return redirect()
            ->route('administrador.catalogos.modalidades.index')
            ->with('success_create', 'La modalidad fue registrada correctamente.');
    }

    public function show(Modalidad $modalidad)
    {
        return view('administrador.catalogos.modalidades.show', compact('modalidad'));
    }

    public function edit(Modalidad $modalidad)
    {
        return view('administrador.catalogos.modalidades.edit', compact('modalidad'));
    }

    public function update(Request $request, Modalidad $modalidad)
    {
        $validated = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:150',
                Rule::unique('pfp_modalidades', 'nombre')->ignore($modalidad->id),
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

        $modalidad->update($validated);

        return redirect()
            ->route('administrador.catalogos.modalidades.index')
            ->with('success_update', 'La modalidad fue actualizada correctamente.');
    }

    public function destroy(Modalidad $modalidad)
    {
        $modalidad->delete();

        return redirect()
            ->route('administrador.catalogos.modalidades.index')
            ->with('success_delete', 'La modalidad fue eliminada correctamente.');
    }

    public function estatus(Modalidad $modalidad)
    {
        $modalidad->update([
            'vigente' => !$modalidad->vigente,
        ]);

        return redirect()
            ->route('administrador.catalogos.modalidades.index')
            ->with('success_status', 'El estatus de la modalidad fue actualizado correctamente.');
    }
}