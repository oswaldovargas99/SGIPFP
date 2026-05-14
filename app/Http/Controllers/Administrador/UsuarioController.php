<?php

namespace App\Http\Controllers\Administrador;

use App\Http\Controllers\Controller;
use App\Models\Usuario\Usuario;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $usuarios = Usuario::query()
            ->when($buscar, function ($query, $buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('name', 'like', "%{$buscar}%")
                      ->orWhere('codigo', 'like', "%{$buscar}%");
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(5)
            ->withQueryString();

        return view('administrador.usuarios.index', compact('usuarios', 'buscar'));
    }

    public function create()
    {
        return view('administrador.usuarios.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo' => ['required', 'string', 'max:50', 'unique:pfp_usuarios,codigo'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:pfp_usuarios,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'rol' => ['required', 'integer', 'in:1,2,3'],
            'activo' => ['required', 'boolean'],
        ]);

        Usuario::create($request->only([
            'codigo',
            'name',
            'email',
            'password',
            'rol',
            'activo',
        ]));

        return redirect()
            ->route('administrador.usuarios.index')
            ->with('success_create', 'Usuario registrado correctamente.');
    }

    public function show(Usuario $usuario)
    {
        return view('administrador.usuarios.show', compact('usuario'));
    }

    public function edit(Usuario $usuario)
    {
        return view('administrador.usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, Usuario $usuario)
    {
        $request->validate([
            'codigo' => [
                'required',
                'string',
                'max:50',
                Rule::unique('pfp_usuarios', 'codigo')->ignore($usuario->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('pfp_usuarios', 'email')->ignore($usuario->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'rol' => ['required', 'integer', 'in:1,2,3'],
            'activo' => ['required', 'boolean'],
        ]);

        $data = $request->only([
            'codigo',
            'name',
            'email',
            'rol',
            'activo',
        ]);

        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        $usuario->update($data);

        return redirect()
            ->route('administrador.usuarios.index')
            ->with('success_update', 'Usuario actualizado correctamente.');
    }

    public function destroy(Usuario $usuario)
    {
        if (auth()->id() === $usuario->id) {
            return redirect()
                ->route('administrador.usuarios.index')
                ->with('error', 'No puedes eliminar tu propio usuario mientras tienes la sesión activa.');
        }

        $usuario->delete();

        return redirect()
            ->route('administrador.usuarios.index')
            ->with('success_delete', 'Usuario eliminado correctamente.');
    }

    public function cambiarEstatus(Usuario $usuario)
    {
        if (auth()->id() === $usuario->id) {
            return redirect()
                ->route('administrador.usuarios.index')
                ->with('error', 'No puedes desactivar tu propio usuario mientras tienes la sesión activa.');
        }

        $usuario->update([
            'activo' => ! $usuario->activo,
        ]);

        return redirect()
            ->route('administrador.usuarios.index')
            ->with('success_status', 'Estatus del usuario actualizado correctamente.');
    }
}