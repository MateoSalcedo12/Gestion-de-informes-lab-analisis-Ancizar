@extends('vendor.adminlte.page')

@section('title', 'Detalles de la Muestra')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-eye text-primary me-2"></i>Detalles de la Muestra</h1>
        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Volver al Dashboard
            </a>
            <a href="{{ route('muestras.edit', $muestra) }}" class="btn btn-warning">
                <i class="fas fa-edit me-1"></i>Editar
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Información General</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Código de Muestra:</label>
                                <p class="form-control-plaintext">{{ $muestra->codigo_muestra ?? 'No especificado' }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Número de Muestra:</label>
                                <p class="form-control-plaintext">{{ $muestra->numero_muestra ?? 'No especificado' }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Propuesta Comercial:</label>
                                <p class="form-control-plaintext">{{ $muestra->propuesta_comercial ?? 'No especificado' }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Identificación:</label>
                                <p class="form-control-plaintext">{{ $muestra->identificacion ?? 'No especificado' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Tipo de Muestra:</label>
                                <p class="form-control-plaintext">
                                    <span class="badge bg-info">{{ $muestra->tipo_muestra ?? 'No especificado' }}</span>
                                </p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Empresa Solicitante:</label>
                                <p class="form-control-plaintext">{{ $muestra->empresa_solicitante ?? 'No especificado' }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Fecha de Colección:</label>
                                <p class="form-control-plaintext">{{ $muestra->fecha_coleccion ? $muestra->fecha_coleccion->format('d/m/Y') : 'No especificada' }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Hora de Colección:</label>
                                <p class="form-control-plaintext">{{ $muestra->hora_coleccion ?? 'No especificada' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Estado:</label>
                        @php
                            $estadoConfig = [
                                'Pendiente' => ['class' => 'bg-warning', 'icon' => 'fa-clock'],
                                'En Proceso' => ['class' => 'bg-info', 'icon' => 'fa-spinner'],
                                'Completado' => ['class' => 'bg-success', 'icon' => 'fa-check-circle'],
                                'Rechazado' => ['class' => 'bg-danger', 'icon' => 'fa-times-circle']
                            ];
                            $config = $estadoConfig[$muestra->estado] ?? ['class' => 'bg-secondary', 'icon' => 'fa-question'];
                        @endphp
                        <p class="form-control-plaintext">
                            <span class="badge {{ $config['class'] }} fs-6">
                                <i class="fas {{ $config['icon'] }} me-1"></i>{{ $muestra->estado }}
                            </span>
                        </p>
                    </div>
                    
                    @if($muestra->observaciones)
                    <div class="mb-3">
                        <label class="form-label fw-bold">Observaciones:</label>
                        <div class="border rounded p-3 bg-light">
                            {{ $muestra->observaciones }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Información del Sistema</h3>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">ID de Registro:</label>
                        <p class="form-control-plaintext">#{{ $muestra->id }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Fecha de Creación:</label>
                        <p class="form-control-plaintext">{{ $muestra->created_at->format('d/m/Y H:i:s') }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Última Actualización:</label>
                        <p class="form-control-plaintext">{{ $muestra->updated_at->format('d/m/Y H:i:s') }}</p>
                    </div>
                </div>
            </div>
            
            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title">Acciones</h3>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('muestras.edit', $muestra) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i>Editar Muestra
                        </a>
                        <form method="POST" action="{{ route('muestras.destroy', $muestra) }}" onsubmit="return confirm('¿Está seguro de que desea eliminar esta muestra?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="fas fa-trash me-1"></i>Eliminar Muestra
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
