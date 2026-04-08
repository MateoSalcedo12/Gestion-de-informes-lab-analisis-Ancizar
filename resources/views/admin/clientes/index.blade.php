@extends('adminlte::page')

@section('title', 'Clientes registrados')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h1 class="mb-0">Clientes registrados</h1>
        <a href="{{ route('admin.create') }}" class="btn btn-primary btn-sm">Registrar cliente</a>
    </div>
    <p class="text-muted mb-0 small">RF1: consulta de clientes con nombre, correo y rol Cliente.</p>
@endsection

@section('content')
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 pl-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="card card-outline card-primary">
            <div class="card-body">
                <form method="get" action="{{ route('admin.clientes.index') }}" class="form-inline mb-3">
                    <input type="search" name="q" value="{{ $q }}" class="form-control mr-2" placeholder="Buscar por nombre o correo" style="min-width:220px;">
                    <button type="submit" class="btn btn-outline-primary">Buscar</button>
                    @if($q !== '')
                        <a href="{{ route('admin.clientes.index') }}" class="btn btn-link">Limpiar</a>
                    @endif
                </form>

                <div class="table-responsive">
                    <table class="table table-sm table-striped lab-table-dense">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Registro</th>
                                <th class="text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($clientes as $c)
                                <tr>
                                    <td>{{ $c->name }}</td>
                                    <td>{{ $c->email }}</td>
                                    <td>{{ $c->created_at?->format('Y-m-d H:i') }}</td>
                                    <td class="text-right text-nowrap">
                                        <a href="{{ route('admin.edit', $c->id) }}" class="btn btn-xs btn-outline-secondary">Editar</a>
                                        <form action="{{ route('admin.destroy', $c->id) }}" method="post" class="d-inline" onsubmit="return confirm('¿Eliminar este cliente?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-outline-danger">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted">No hay clientes registrados.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $clientes->links() }}
            </div>
        </div>
    </div>
@endsection
