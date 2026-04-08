<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function create()
    {
        return view('admin.create');
    }

    /**
     * Alta manual de clientes (RF1); nunca crea otro administrador.
     */
    public function store(Request $request)
    {
        $request->merge(['name' => User::normalizeName($request->input('name'))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('users', 'name')],
            'email' => ['required', 'email', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $usuario = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $usuario->syncRoles(['Cliente']);

        return redirect()->route('admin.clientes.index')->with('success', 'Cliente registrado correctamente.');
    }

    public function edit($id)
    {
        $usuario = User::findOrFail($id);

        if ($usuario->id === Auth::id()) {
            return redirect()->route('home')->withErrors('No puedes editar tu propio perfil desde aquí.');
        }

        if ($usuario->hasRole('Administrador')) {
            return redirect()->route('admin.clientes.index')->withErrors('La cuenta administrador se gestiona desde «Mi perfil».');
        }

        return view('admin.edit', compact('usuario'));
    }

    public function update(Request $request, $id)
    {
        $usuario = User::findOrFail($id);

        if ($usuario->id === Auth::id()) {
            return redirect()->route('home')->withErrors('No puedes actualizar tu propio perfil desde aquí.');
        }

        if ($usuario->hasRole('Administrador')) {
            return redirect()->route('admin.clientes.index')->withErrors('La cuenta administrador no se modifica desde aquí.');
        }

        $request->merge(['name' => User::normalizeName($request->input('name'))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('users', 'name')->ignore($id)],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $usuario->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'] ? bcrypt($data['password']) : $usuario->password,
        ]);

        $usuario->syncRoles(['Cliente']);

        return redirect()->route('admin.clientes.index')->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy($id)
    {
        $usuario = User::findOrFail($id);

        if ($usuario->id === Auth::id()) {
            return redirect()->route('home')->withErrors('No puedes eliminar tu propio usuario.');
        }

        if ($usuario->email === config('laab.admin_email')) {
            return redirect()->route('admin.clientes.index')->withErrors('No se puede eliminar la cuenta de administrador del laboratorio.');
        }

        $usuario->delete();

        return redirect()->route('admin.clientes.index')->with('success', 'Usuario eliminado correctamente.');
    }
}
