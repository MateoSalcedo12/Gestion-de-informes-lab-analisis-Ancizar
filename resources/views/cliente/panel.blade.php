@extends('adminlte::page')

@section('title', 'Mis muestras')

@section('content_header')
    <h1>Mis muestras e informes</h1>
    <p class="text-muted mb-0">Informes asociados a su correo <strong>{{ auth()->user()->email }}</strong> o al nombre registrado. Solo puede consultar el listado y descargar el PDF.</p>
@endsection

@section('content')
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card card-outline card-secondary">
            <div class="card-body table-responsive p-0">
                <table class="table table-sm table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Código muestra</th>
                            <th>Código informe</th>
                            <th>Fecha emisión</th>
                            <th>Estado</th>
                            <th class="text-right">Informe PDF</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($muestras as $m)
                            <tr>
                                <td>{{ $m->codigo_muestra ?? '—' }}</td>
                                <td>{{ $m->codigo_informe ?? '—' }}</td>
                                <td>{{ $m->fecha_emision ? \Illuminate\Support\Carbon::parse($m->fecha_emision)->format('Y-m-d') : '—' }}</td>
                                <td>{{ $m->estado ?? '—' }}</td>
                                <td class="text-right">
                                    <a href="{{ route('cliente.muestras.informe.pdf', $m->id) }}" class="btn btn-xs btn-outline-primary" title="Descargar informe en PDF">Descargar PDF</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">No hay informes asociados a su cuenta.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer">{{ $muestras->links() }}</div>
        </div>
    </div>
@endsection
