@extends('adminlte::page')

@section('title', 'Editar Perfil')

@section('content_header')
    <h1>Mi perfil</h1>
    <p class="text-muted mb-0">Actualice su nombre, correo o contraseña.</p>
@endsection

@section('content')
    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('usuario.updateProfile') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nombre</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $usuario->name) }}" required>
            </div>

            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $usuario->email) }}" required>
            </div>

            <div class="form-group">
                <label for="password">Nueva Contraseña (Opcional)</label>
                <input type="password" name="password" class="form-control">
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirmar Contraseña</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>

            <button type="submit" class="btn btn-success mt-3">Guardar cambios</button>
            <a href="{{ auth()->user()->hasRole('Administrador') ? route('admin.dashboard') : route('cliente.panel') }}" class="btn btn-secondary mt-3">Volver</a>
        </form>
    </div>
@endsection
