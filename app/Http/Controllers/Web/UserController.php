<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;

class UserController extends Controller
{
    public function index()
    {
        $items = User::latest('id')->paginate(10);
        return view('usuarios.index', compact('items'));
    }

    public function create()
    {
        return view('usuarios.create');
    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->validate([
            'rut' => 'required|string|max:50',
            'nombre' => 'required|string|max:120',
            'apellido' => 'required|string|max:120',
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:6',
        ]);

        $data['password'] = bcrypt($data['password']);

        User::create($data);

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario creado correctamente.');
    }

    public function show(User $usuario)
    {
        return view('usuarios.show', compact('usuario'));
    }

    public function edit(User $usuario)
    {
        return view('usuarios.edit', compact('usuario'));
    }

    public function update(UpdateUserRequest $request, User $usuario)
    {
        $data = $request->validate([
            'rut' => 'required|string|max:50',
            'nombre' => 'required|string|max:120',
            'apellido' => 'required|string|max:120',
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email,'.$usuario->id,
            'password' => 'nullable|confirmed|min:6',
        ]);

        if ($request->filled('password')) {
        $data['password'] = bcrypt($request->input('password'));
        } else {
        unset($data['password']);
        }

        $usuario->update($data);

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(User $usuario)
    {
        $usuario->delete();
        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado');
    }
}
