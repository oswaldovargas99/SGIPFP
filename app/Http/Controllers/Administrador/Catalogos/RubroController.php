<?php

namespace App\Http\Controllers\Administrador\Catalogos;

use App\Http\Controllers\Controller;
use App\Models\Administrador\Catalogos\CategoriaRubro;
use App\Models\Administrador\Catalogos\Rubro;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RubroController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $rubros = Rubro::with('categoria')
            ->when($buscar, function ($query, $buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('rubro', 'LIKE', "%{$buscar}%")
                      ->orWhere('concepto', 'LIKE', "%{$buscar}%")
                      ->orWhereHas('categoria', function ($categoria) use ($buscar) {
                          $categoria->where('categoria', 'LIKE', "%{$buscar}%");
                      });
                });
            })
            ->orderBy('id', 'DESC')
            ->paginate(10)
            ->withQueryString();

        return view(
            'administrador.catalogos.rubros.index',
            compact('rubros', 'buscar')
        );
    }

    public function create()
    {
        $categorias = CategoriaRubro::where('id_status', 1)
            ->orderBy('categoria', 'ASC')
            ->get();

        return view(
            'administrador.catalogos.rubros.create',
            compact('categorias')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'rubro' => [
                'required',
                'string',
                'max:50',
                'unique:pfp_rubros,rubro',
            ],

            'concepto' => [
                'required',
                'string',
                'max:255',
            ],

            'categoria_id' => [
                'nullable',
                'exists:pfp_categorias_rubros,id',
            ],

            'id_status' => [
                'required',
                'boolean',
            ],
        ]);

        Rubro::create([
            'rubro'        => $request->rubro,
            'concepto'     => $request->concepto,
            'categoria_id' => $request->categoria_id,
            'id_status'    => $request->id_status,
        ]);

        return redirect()
            ->route('administrador.catalogos.rubros.index')
            ->with(
                'success_create',
                'El rubro fue registrado correctamente.'
            );
    }

    public function show(Rubro $rubro)
    {
        $rubro->load('categoria');

        return view(
            'administrador.catalogos.rubros.show',
            compact('rubro')
        );
    }

    public function edit(Rubro $rubro)
    {
        $categorias = CategoriaRubro::where('id_status', 1)
            ->orderBy('categoria', 'ASC')
            ->get();

        return view(
            'administrador.catalogos.rubros.edit',
            compact('rubro', 'categorias')
        );
    }

    public function update(Request $request, Rubro $rubro)
    {
        $request->validate([
            'rubro' => [
                'required',
                'string',
                'max:50',
                Rule::unique('pfp_rubros', 'rubro')->ignore($rubro->id),
            ],

            'concepto' => [
                'required',
                'string',
                'max:255',
            ],

            'categoria_id' => [
                'nullable',
                'exists:pfp_categorias_rubros,id',
            ],

            'id_status' => [
                'required',
                'boolean',
            ],
        ]);

        $rubro->update([
            'rubro'        => $request->rubro,
            'concepto'     => $request->concepto,
            'categoria_id' => $request->categoria_id,
            'id_status'    => $request->id_status,
        ]);

        return redirect()
            ->route('administrador.catalogos.rubros.index')
            ->with(
                'success_update',
                'El rubro fue actualizado correctamente.'
            );
    }

    public function status(Rubro $rubro)
    {
        $rubro->update([
            'id_status' => !$rubro->id_status,
        ]);

        return redirect()
            ->route('administrador.catalogos.rubros.index')
            ->with(
                'success_status',
                'El estatus del rubro fue actualizado correctamente.'
            );
    }

    public function destroy(Rubro $rubro)
    {
        $rubro->delete();

        return redirect()
            ->route('administrador.catalogos.rubros.index')
            ->with(
                'success_delete',
                'El rubro fue eliminado correctamente.'
            );
    }
}