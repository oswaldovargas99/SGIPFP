<?php

namespace App\Http\Controllers\Administrador\Catalogos;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

use App\Models\Administrador\Catalogos\CategoriaRubro;

class CategoriaRubroController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $categorias = CategoriaRubro::query()

            ->when($buscar, function ($query, $buscar) {

                $query->where(function ($q) use ($buscar) {

                    $q->where('categoria', 'LIKE', "%{$buscar}%")
                      ->orWhere('descripcion', 'LIKE', "%{$buscar}%");

                });

            })

            ->orderBy('id', 'DESC')
            ->paginate(10)
            ->withQueryString();

        return view(
            'administrador.catalogos.categorias-rubros.index',
            compact('categorias', 'buscar')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view(
            'administrador.catalogos.categorias-rubros.create'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([

            'categoria' => [
                'required',
                'string',
                'max:255',
                'unique:pfp_categorias_rubros,categoria',
            ],

            'descripcion' => [
                'nullable',
                'string',
            ],

            'id_status' => [
                'required',
                'boolean',
            ],

        ]);

        CategoriaRubro::create([

            'categoria'  => $request->categoria,
            'descripcion'=> $request->descripcion,
            'id_status'  => $request->id_status,

        ]);

        return redirect()
            ->route('administrador.categorias-rubros.index')
            ->with(
                'success_create',
                'La categoría fue registrada correctamente.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */

    public function show(CategoriaRubro $categorias_rubro)
    {
        return view(
            'administrador.catalogos.categorias-rubros.show',
            [
                'categoria' => $categorias_rubro
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit(CategoriaRubro $categorias_rubro)
    {
        return view(
            'administrador.catalogos.categorias-rubros.edit',
            [
                'categoria' => $categorias_rubro
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        CategoriaRubro $categorias_rubro
    ) {

        $request->validate([

            'categoria' => [

                'required',
                'string',
                'max:255',

                Rule::unique(
                    'pfp_categorias_rubros',
                    'categoria'
                )->ignore($categorias_rubro->id),

            ],

            'descripcion' => [
                'nullable',
                'string',
            ],

            'id_status' => [
                'required',
                'boolean',
            ],

        ]);

        $categorias_rubro->update([

            'categoria'   => $request->categoria,
            'descripcion' => $request->descripcion,
            'id_status'   => $request->id_status,

        ]);

        return redirect()
            ->route('administrador.categorias-rubros.index')
            ->with(
                'success_update',
                'La categoría fue actualizada correctamente.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS
    |--------------------------------------------------------------------------
    */

    public function status(CategoriaRubro $categorias_rubro)
    {
        $categorias_rubro->update([

            'id_status' => !$categorias_rubro->id_status

        ]);

        return redirect()
            ->route('administrador.categorias-rubros.index')
            ->with(
                'success_status',
                'El estatus fue actualizado correctamente.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | DESTROY
    |--------------------------------------------------------------------------
    */

    public function destroy(CategoriaRubro $categorias_rubro)
    {
        $categorias_rubro->delete();

        return redirect()
            ->route('administrador.categorias-rubros.index')
            ->with(
                'success_delete',
                'La categoría fue eliminada correctamente.'
            );
    }
}