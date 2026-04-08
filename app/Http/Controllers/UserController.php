<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        // Lista todos los usuarios con sus roles para Administrador y Director
        $usuarios = User::with('roles')->get();
        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        // Solo el Administrador puede crear usuarios
        return view('usuarios.create');
    }

    public function store(Request $request)
    {
        // Validación de entrada
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Crear un nuevo usuario
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $user->syncRoles(['Cliente']);

        return redirect()->route('usuarios.index')->with('success', 'Usuario creado con éxito.');
    }

    public function edit(User $usuario)
    {
        // Carga del formulario de edición
        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, User $usuario)
    {
        // Validación de entrada
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $usuario->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required'
        ]);

        // Actualización de los datos del usuario
        $usuario->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'] ? Hash::make($data['password']) : $usuario->password,
        ]);

        // Sincronizar roles
        $usuario->syncRoles([$data['role']]);

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado con éxito.');
    }

    public function destroy(User $usuario)
    {
        // Eliminar usuario
        $usuario->delete();
        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado con éxito.');
    }

    public function editProfile()
    {
        $usuario = Auth::user(); // Obtener usuario autenticado
        return view('usuario.profile', compact('usuario'));
    }
    
    public function updateProfile(Request $request)
    {
        $usuario = Auth::user(); // Usuario autenticado
    
        $request->merge(['name' => User::normalizeName($request->input('name'))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('users', 'name')->ignore($usuario->id)],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($usuario->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);
    
        // Actualización del perfil
        $usuario->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'] ? Hash::make($data['password']) : $usuario->password,
        ]);
    
        $dest = $usuario->hasRole('Administrador')
            ? route('admin.dashboard')
            : route('cliente.panel');

        return redirect()->to($dest)->with('success', 'Perfil actualizado con éxito.');
    }
    
}
