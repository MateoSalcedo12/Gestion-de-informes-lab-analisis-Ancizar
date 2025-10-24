@extends('vendor.adminlte.page')

@section('title', 'Editar Muestra')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-edit text-warning me-2"></i>Editar Muestra</h1>
        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Volver al Dashboard
            </a>
            <a href="{{ route('muestras.show', $muestra) }}" class="btn btn-primary">
                <i class="fas fa-eye me-1"></i>Ver Detalles
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Información de la Muestra</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('muestras.update', $muestra) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="codigo_muestra" class="form-label">Código de Muestra</label>
                                    <input type="text" class="form-control @error('codigo_muestra') is-invalid @enderror" 
                                           id="codigo_muestra" name="codigo_muestra" 
                                           value="{{ old('codigo_muestra', $muestra->codigo_muestra) }}">
                                    @error('codigo_muestra')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="numero_muestra" class="form-label">Número de Muestra</label>
                                    <input type="text" class="form-control @error('numero_muestra') is-invalid @enderror" 
                                           id="numero_muestra" name="numero_muestra" 
                                           value="{{ old('numero_muestra', $muestra->numero_muestra) }}">
                                    @error('numero_muestra')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="propuesta_comercial" class="form-label">Propuesta Comercial</label>
                                    <input type="text" class="form-control @error('propuesta_comercial') is-invalid @enderror" 
                                           id="propuesta_comercial" name="propuesta_comercial" 
                                           value="{{ old('propuesta_comercial', $muestra->propuesta_comercial) }}">
                                    @error('propuesta_comercial')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="identificacion" class="form-label">Identificación</label>
                                    <input type="text" class="form-control @error('identificacion') is-invalid @enderror" 
                                           id="identificacion" name="identificacion" 
                                           value="{{ old('identificacion', $muestra->identificacion) }}">
                                    @error('identificacion')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tipo_muestra" class="form-label">Tipo de Muestra</label>
                                    <input type="text" class="form-control @error('tipo_muestra') is-invalid @enderror" 
                                           id="tipo_muestra" name="tipo_muestra" 
                                           value="{{ old('tipo_muestra', $muestra->tipo_muestra) }}">
                                    @error('tipo_muestra')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="empresa_solicitante" class="form-label">Empresa Solicitante</label>
                                    <input type="text" class="form-control @error('empresa_solicitante') is-invalid @enderror" 
                                           id="empresa_solicitante" name="empresa_solicitante" 
                                           value="{{ old('empresa_solicitante', $muestra->empresa_solicitante) }}">
                                    @error('empresa_solicitante')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="fecha_coleccion" class="form-label">Fecha de Colección</label>
                                    <input type="date" class="form-control @error('fecha_coleccion') is-invalid @enderror" 
                                           id="fecha_coleccion" name="fecha_coleccion" 
                                           value="{{ old('fecha_coleccion', $muestra->fecha_coleccion?->format('Y-m-d')) }}">
                                    @error('fecha_coleccion')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="hora_coleccion" class="form-label">Hora de Colección</label>
                                    <input type="time" class="form-control @error('hora_coleccion') is-invalid @enderror" 
                                           id="hora_coleccion" name="hora_coleccion" 
                                           value="{{ old('hora_coleccion', $muestra->hora_coleccion) }}">
                                    @error('hora_coleccion')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="estado" class="form-label">Estado</label>
                            <select class="form-select @error('estado') is-invalid @enderror" id="estado" name="estado">
                                <option value="Pendiente" {{ old('estado', $muestra->estado) == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                                <option value="En Proceso" {{ old('estado', $muestra->estado) == 'En Proceso' ? 'selected' : '' }}>En Proceso</option>
                                <option value="Completado" {{ old('estado', $muestra->estado) == 'Completado' ? 'selected' : '' }}>Completado</option>
                                <option value="Rechazado" {{ old('estado', $muestra->estado) == 'Rechazado' ? 'selected' : '' }}>Rechazado</option>
                            </select>
                            @error('estado')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="observaciones" class="form-label">Observaciones</label>
                            <textarea class="form-control @error('observaciones') is-invalid @enderror" 
                                      id="observaciones" name="observaciones" rows="4">{{ old('observaciones', $muestra->observaciones) }}</textarea>
                            @error('observaciones')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('muestras.show', $muestra) }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i>Cancelar
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-1"></i>Guardar Cambios
                            </button>
                        </div>
                    </form>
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
        </div>
    </div>
@stop
