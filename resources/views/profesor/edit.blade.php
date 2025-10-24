@extends('adminlte::page')

@section('title', 'Editar Asignatura')

@section('content_header')
    <h1>Editar Asignatura</h1>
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

        {{-- Formulario para editar asignatura --}}
        <form action="{{ route('profesor.update', $subject->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nombre de la Asignatura</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $subject->name) }}" required>
            </div>

            <div class="form-group">
                <label for="description">Descripción</label>
                <textarea name="description" id="description" class="form-control" rows="4">{{ old('description', $subject->description) }}</textarea>
            </div>

            <button type="submit" class="btn btn-success mt-3">Actualizar Asignatura</button>
            <a href="{{ route('home') }}" class="btn btn-secondary mt-3">Cancelar</a>
        </form>
    </div>
@endsection
