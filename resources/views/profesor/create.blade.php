@extends('adminlte::page')

@section('title', 'Crear Asignatura')

@section('content_header')
    <h1>Crear Nueva Asignatura</h1>
@endsection

@section('content')
    <div class="container-fluid">
        {{-- Mostrar errores de validación --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Formulario para crear asignatura --}}
        <form action="{{ route('profesor.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Nombre de la Asignatura</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label for="description">Descripción</label>
                <textarea name="description" id="description" class="form-control" rows="4">{{ old('description') }}</textarea>
            </div>

            <button type="submit" class="btn btn-success mt-3">Guardar Asignatura</button>
            <a href="{{ route('home') }}" class="btn btn-secondary mt-3">Cancelar</a>
        </form>
    </div>
@endsection
