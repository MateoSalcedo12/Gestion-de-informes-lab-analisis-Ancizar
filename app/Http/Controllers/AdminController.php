<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $usuario = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $usuario->assignRole('Administrador');

        return redirect()->route('home')->with('success', 'Usuario creado con éxito.');
    }

    public function edit($id)
    {
        $usuario = User::findOrFail($id);

        // Evitar que un administrador edite su propio perfil
        if ($usuario->id === Auth::id()) {
            return redirect()->route('home')->withErrors('No puedes editar tu propio perfil.');
        }

        return view('admin.edit', compact('usuario'));
    }

    public function update(Request $request, $id)
    {
        $usuario = User::findOrFail($id);

        if ($usuario->id === Auth::id()) {
            return redirect()->route('home')->withErrors('No puedes actualizar tu propio perfil.');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $usuario->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'] ? bcrypt($data['password']) : $usuario->password,
        ]);

        return redirect()->route('home')->with('success', 'Usuario actualizado con éxito.');
    }

    public function destroy($id)
    {
        $usuario = User::findOrFail($id);

        if ($usuario->id === Auth::id()) {
            return redirect()->route('home')->withErrors('No puedes eliminar tu propio perfil.');
        }

        $usuario->delete();

        return redirect()->route('home')->with('success', 'Usuario eliminado con éxito.');
    }
}
