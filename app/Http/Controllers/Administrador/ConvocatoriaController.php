<?php

namespace App\Http\Controllers\Administrador;

use App\Http\Controllers\Controller;
use App\Models\Administrador\Convocatoria;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ConvocatoriaController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $convocatorias = Convocatoria::query()
            ->when($buscar, function ($query, $buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('nombre_convocatoria', 'like', "%{$buscar}%")
                      ->orWhere('anio', 'like', "%{$buscar}%")
                      ->orWhere('responsable', 'like', "%{$buscar}%")
                      ->orWhere('coordinador_posgrado', 'like', "%{$buscar}%");
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(5)
            ->withQueryString();

        return view('administrador.convocatorias.index', compact('convocatorias', 'buscar'));
    }

    public function create()
    {
        return view('administrador.convocatorias.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_convocatoria' => ['required', 'string', 'max:255'],
            'lema' => ['nullable', 'string', 'max:255'],
            'responsable' => ['nullable', 'string', 'max:255'],
            'cargo' => ['nullable', 'string', 'max:255'],
            'coordinador_posgrado' => ['nullable', 'string', 'max:255'],
            'fecha_inicio' => ['nullable', 'date'],
            'fecha_fin' => ['nullable', 'date', 'after_or_equal:fecha_inicio'],
            'anio' => ['required', 'string', 'max:4'],
            'monto_asignado' => ['nullable', 'numeric', 'min:0'],
            'id_status' => ['required', 'boolean'],
        ]);

        Convocatoria::create([
            'creado_por' => auth()->id(),
            'nombre_convocatoria' => $request->nombre_convocatoria,
            'lema' => $request->lema,
            'responsable' => $request->responsable,
            'cargo' => $request->cargo,
            'coordinador_posgrado' => $request->coordinador_posgrado,
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_fin' => $request->fecha_fin,
            'anio' => $request->anio,
            'monto_asignado' => $request->monto_asignado,
            'id_status' => $request->id_status,
        ]);

        return redirect()
            ->route('administrador.convocatorias.index')
            ->with('success_create', 'Convocatoria registrada correctamente.');
    }

    public function show(Convocatoria $convocatoria)
    {
        return view('administrador.convocatorias.show', compact('convocatoria'));
    }

    public function edit(Convocatoria $convocatoria)
    {
        return view('administrador.convocatorias.edit', compact('convocatoria'));
    }

    public function update(Request $request, Convocatoria $convocatoria)
    {
        $request->validate([
            'nombre_convocatoria' => ['required', 'string', 'max:255'],
            'lema' => ['nullable', 'string', 'max:255'],
            'responsable' => ['nullable', 'string', 'max:255'],
            'cargo' => ['nullable', 'string', 'max:255'],
            'coordinador_posgrado' => ['nullable', 'string', 'max:255'],
            'fecha_inicio' => ['nullable', 'date'],
            'fecha_fin' => ['nullable', 'date', 'after_or_equal:fecha_inicio'],
            'anio' => ['required', 'string', 'max:4'],
            'monto_asignado' => ['nullable', 'numeric', 'min:0'],
            'id_status' => ['required', 'boolean'],
        ]);

        $data = $request->only([
            'nombre_convocatoria',
            'lema',
            'responsable',
            'cargo',
            'coordinador_posgrado',
            'fecha_inicio',
            'fecha_fin',
            'anio',
            'monto_asignado',
            'id_status',
        ]);

        $convocatoria->update($data);

        return redirect()
            ->route('administrador.convocatorias.index')
            ->with('success_update', 'Convocatoria actualizada correctamente.');
    }

    public function destroy(Convocatoria $convocatoria)
    {
        $convocatoria->delete();

        return redirect()
            ->route('administrador.convocatorias.index')
            ->with('success_delete', 'Convocatoria eliminada correctamente.');
    }

    public function cambiarEstatus(Convocatoria $convocatoria)
    {
        $convocatoria->update([
            'id_status' => ! $convocatoria->id_status,
        ]);

        return redirect()
            ->route('administrador.convocatorias.index')
            ->with('success_status', 'Estatus de la convocatoria actualizado correctamente.');
    }
}