@extends('adminlte::page')

@section('title', 'Importar Muestras desde Excel')

@section('content_header')
<div class="d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center">
        <i class="fas fa-file-excel text-success fa-2x me-3"></i>
        <div>
            <h1 class="m-0 text-dark fw-bold">
                <i class="fas fa-upload me-2"></i>
                Importar Muestras desde Excel
            </h1>
            <p class="text-muted mb-0 small">Sistema avanzado de importación de datos para gestión de muestras</p>
        </div>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-success bg-gradient px-3 py-2">
            <i class="fas fa-shield-alt me-1"></i>
            Sistema Seguro
        </span>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i>
            Volver al Dashboard
        </a>
    </div>
</div>
@stop

@section('content')
<div class="container-fluid">
    <!-- Alert de Bienvenida -->
    <div class="alert alert-info border-0 shadow-sm mb-4" role="alert">
        <div class="d-flex align-items-start">
            <i class="fas fa-info-circle fs-4 me-3 mt-1"></i>
            <div>
                <h6 class="alert-heading mb-2">¡Importación de Datos Excel!</h6>
                <p class="mb-0">Utiliza esta herramienta para importar muestras desde archivos Excel. El sistema validará automáticamente los datos y los integrará a la base de datos.</p>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Panel Principal de Importación -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-database fs-4 me-3"></i>
                            <div>
                                <h3 class="card-title mb-1">
                                    <i class="fas fa-cloud-upload-alt me-2"></i>
                                    Cargar Archivo Excel
                                </h3>
                                <p class="mb-0 opacity-75">Selecciona tu archivo de datos para comenzar la importación</p>
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="badge bg-light text-primary px-3 py-2">
                                <i class="fas fa-check-circle me-1"></i>
                                Validación Automática
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <!-- Formulario de Importación -->
                    <form action="{{ route('muestras.importar') }}" method="POST" enctype="multipart/form-data" id="importForm">
                        @csrf
                        
                        <!-- Área de Carga de Archivo -->
                        <div class="upload-zone border-2 border-dashed border-primary rounded-3 p-5 text-center mb-4" id="uploadZone">
                            <div class="upload-content">
                                <div class="upload-icon mb-4">
                                    <i class="fas fa-cloud-upload-alt fa-4x text-primary opacity-50"></i>
                                </div>
                                <h4 class="text-dark fw-bold mb-3">Arrastra tu archivo Excel aquí</h4>
                                <p class="text-muted mb-4 fs-5">o haz clic en el botón para seleccionar un archivo</p>
                                
                                <input type="file" 
                                       class="form-control d-none @error('archivo_excel') is-invalid @enderror" 
                                       id="archivo_excel" 
                                       name="archivo_excel" 
                                       accept=".xlsx,.xls"
                                       required>
                                
                                <button type="button" class="btn btn-primary btn-lg px-5 py-3" onclick="document.getElementById('archivo_excel').click()">
                                    <i class="fas fa-folder-open me-2"></i>
                                    Seleccionar Archivo Excel
                                </button>
                                
                                <div class="mt-4">
                                    <div class="row text-center">
                                        <div class="col-md-4">
                                            <div class="feature-item">
                                                <i class="fas fa-file-excel fa-2x text-success mb-2"></i>
                                                <div class="text-muted small">Formatos .xlsx, .xls</div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="feature-item">
                                                <i class="fas fa-shield-alt fa-2x text-info mb-2"></i>
                                                <div class="text-muted small">Máximo 10MB</div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="feature-item">
                                                <i class="fas fa-check-circle fa-2x text-warning mb-2"></i>
                                                <div class="text-muted small">Validación automática</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Información del archivo seleccionado -->
                            <div class="file-info d-none" id="fileInfo">
                                <div class="alert alert-success border-0 rounded-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-file-excel fa-2x text-success me-3"></i>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1 text-success fw-bold" id="fileName"></h6>
                                            <small class="text-muted" id="fileSize"></small>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearFile()">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @error('archivo_excel')
                            <div class="alert alert-danger border-0 rounded-3 mb-3">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                {{ $message }}
                            </div>
                        @enderror

                        <!-- Botones de Acción -->
                        <div class="d-flex justify-content-center gap-3">
                            <button type="submit" class="btn btn-success btn-lg px-5" id="btnImportar">
                                <i class="fas fa-upload me-2"></i>
                                Importar Muestras
                            </button>
                            <button type="button" class="btn btn-danger btn-lg px-4" onclick="limpiarDatos()">
                                <i class="fas fa-trash-alt me-2"></i>
                                Limpiar Datos Actuales
                            </button>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-lg px-4">
                                <i class="fas fa-arrow-left me-2"></i>
                                Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Panel Lateral de Información -->
        <div class="col-lg-4">
            <!-- Instrucciones -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-list-ol me-2"></i>
                        Instrucciones de Importación
                    </h5>
                </div>
                <div class="card-body">
                    <div class="instruction-step d-flex mb-3">
                        <div class="step-number bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 30px; height: 30px; font-weight: bold;">1</div>
                        <div>
                            <div class="fw-semibold text-dark">Prepara tu archivo Excel</div>
                            <div class="text-muted small">Asegúrate de que tenga formato .xlsx o .xls</div>
                        </div>
                    </div>
                    <div class="instruction-step d-flex mb-3">
                        <div class="step-number bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 30px; height: 30px; font-weight: bold;">2</div>
                        <div>
                            <div class="fw-semibold text-dark">Verifica los encabezados</div>
                            <div class="text-muted small">La primera fila debe contener los títulos de columna</div>
                        </div>
                    </div>
                    <div class="instruction-step d-flex mb-3">
                        <div class="step-number bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 30px; height: 30px; font-weight: bold;">3</div>
                        <div>
                            <div class="fw-semibold text-dark">Revisa el formato</div>
                            <div class="text-muted small">Consulta la tabla de ejemplo más abajo</div>
                        </div>
                    </div>
                    <div class="instruction-step d-flex">
                        <div class="step-number bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 30px; height: 30px; font-weight: bold;">4</div>
                        <div>
                            <div class="fw-semibold text-dark">Importa y verifica</div>
                            <div class="text-muted small">El sistema validará automáticamente los datos</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Estadísticas -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-bar me-2"></i>
                        Estadísticas del Sistema
                    </h5>
                </div>
                <div class="card-body text-center">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <div class="stat-box">
                                <div class="stat-number text-primary fw-bold fs-3">3</div>
                                <div class="stat-label text-muted small">Muestras Actuales</div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="stat-box">
                                <div class="stat-number text-success fw-bold fs-3">100%</div>
                                <div class="stat-label text-muted small">Éxito Importación</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ayuda -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-warning text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-question-circle me-2"></i>
                        ¿Necesitas Ayuda?
                    </h5>
                </div>
                <div class="card-body">
                    <div class="help-links">
                        <a href="#" class="help-item d-flex align-items-center mb-2 text-decoration-none">
                            <i class="fas fa-download text-primary me-2"></i>
                            <small class="text-dark">Descargar plantilla Excel</small>
                        </a>
                        <a href="#" class="help-item d-flex align-items-center mb-2 text-decoration-none">
                            <i class="fas fa-book text-info me-2"></i>
                            <small class="text-dark">Manual de usuario</small>
                        </a>
                        <a href="#" class="help-item d-flex align-items-center text-decoration-none">
                            <i class="fas fa-headset text-success me-2"></i>
                            <small class="text-dark">Contactar soporte</small>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Datos Importados -->
    @if(isset($muestras) && $muestras->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-teal text-white">
                    <div class="d-flex align-items-center justify-content-between">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-database me-2"></i>
                            Datos Importados del Excel
                        </h5>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-light text-teal px-3 py-2">
                                <i class="fas fa-check-circle me-1"></i>
                                {{ $muestras->count() }} registros
                            </span>
                            <button class="btn btn-sm btn-outline-light" onclick="exportarDatos()">
                                <i class="fas fa-download me-1"></i>Exportar
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-teal">
                                <tr>
                                    <th style="width:50px;" class="text-center">
                                        <input type="checkbox" id="selectAll" class="form-check-input">
                                    </th>
                                    <th style="width:120px;">CÓDIGO MUESTRA</th>
                                    <th style="width:150px;">#N° MUESTRA</th>
                                    <th style="width:150px;">PROPUESTA COMERCIAL</th>
                                    <th style="width:120px;">IDENTIFICACIÓN</th>
                                    <th style="width:120px;">TIPO MUESTRA</th>
                                    <th style="width:150px;">EMPRESA SOLICITANTE</th>
                                    <th style="width:120px;">FECHA COLECCIÓN</th>
                                    <th style="width:100px;">HORA COLECCIÓN</th>
                                    <th style="width:100px;">ESTADO</th>
                                    <th style="width:100px;">ACCIONES</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($muestras as $index => $muestra)
                                <tr>
                                    <td class="text-center">
                                        <input type="checkbox" class="form-check-input sample-checkbox" value="{{ $muestra->id }}">
                                    </td>
                                    <td>
                                        <span class="fw-bold text-primary">{{ $muestra->codigo_muestra ?: '-' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $muestra->numero_muestra ?: '-' }}</span>
                                    </td>
                                    <td>{{ $muestra->propuesta_comercial ?: '-' }}</td>
                                    <td>{{ $muestra->identificacion ?: '-' }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $muestra->tipo_muestra ?: '-' }}</span>
                                    </td>
                                    <td>
                                        <i class="fas fa-building text-muted me-1"></i>
                                        {{ $muestra->empresa_solicitante ?: '-' }}
                                    </td>
                                    <td>{{ $muestra->fecha_coleccion ? \Carbon\Carbon::parse($muestra->fecha_coleccion)->format('d M. Y') : '-' }}</td>
                                    <td>{{ $muestra->hora_coleccion ?: '-' }}</td>
                                    <td>
                                        @php
                                            $estado = $muestra->estado ?? 'Pendiente';
                                            $estadoConfig = [
                                                'Pendiente' => ['class' => 'bg-warning', 'text' => 'Pendiente'],
                                                'En Proceso' => ['class' => 'bg-info', 'text' => 'En Proceso'],
                                                'Completado' => ['class' => 'bg-success', 'text' => 'Completado'],
                                                'Rechazado' => ['class' => 'bg-danger', 'text' => 'Rechazado'],
                                                'Bueno' => ['class' => 'bg-success', 'text' => 'Bueno'],
                                                'Cumple' => ['class' => 'bg-success', 'text' => 'Cumple']
                                            ];
                                            $config = $estadoConfig[$estado] ?? ['class' => 'bg-secondary', 'text' => $estado];
                                        @endphp
                                        <span class="badge {{ $config['class'] }}">{{ $config['text'] }}</span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-outline-primary" onclick="verDetalle({{ $muestra->id }})" title="Ver detalles">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-secondary" onclick="editarMuestra({{ $muestra->id }})" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Footer de la tabla -->
                    <div class="d-flex justify-content-between align-items-center p-3 border-top">
                        <div class="d-flex align-items-center">
                            <span class="text-muted me-3">Mostrando {{ $muestras->count() }} registros del Excel</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button class="btn btn-sm btn-outline-success" onclick="exportarDatos()">
                                <i class="fas fa-download me-1"></i>Exportar Excel
                            </button>
                            <button class="btn btn-sm btn-outline-danger" onclick="limpiarDatos()">
                                <i class="fas fa-trash me-1"></i>Limpiar Datos
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <!-- Tabla de Ejemplo (solo si no hay datos importados) -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0 text-dark">
                        <i class="fas fa-table text-primary me-2"></i>
                        Formato Esperado del Archivo Excel
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped mb-0">
                            <thead class="table-primary">
                                <tr>
                                    <th class="text-center">Código de Muestra</th>
                                    <th class="text-center">Número de Muestra</th>
                                    <th class="text-center">Propuesta Comercial</th>
                                    <th class="text-center">Identificación</th>
                                    <th class="text-center">Tipo de Muestra</th>
                                    <th class="text-center">Empresa Solicitante</th>
                                    <th class="text-center">Fecha de Colección</th>
                                    <th class="text-center">Hora de Colección</th>
                                    <th class="text-center">Estado</th>
                                    <th class="text-center">Observaciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-center"><span class="badge bg-primary">M001</span></td>
                                    <td class="text-center"><strong>2024-001</strong></td>
                                    <td class="text-center">Propuesta A</td>
                                    <td class="text-center">12345678</td>
                                    <td class="text-center"><span class="badge bg-info">Sangre</span></td>
                                    <td class="text-center">Empresa ABC</td>
                                    <td class="text-center">15/01/2024</td>
                                    <td class="text-center">08:30</td>
                                    <td class="text-center"><span class="badge bg-warning">Pendiente</span></td>
                                    <td class="text-center">Sin observaciones</td>
                                </tr>
                                <tr>
                                    <td class="text-center"><span class="badge bg-primary">M002</span></td>
                                    <td class="text-center"><strong>2024-002</strong></td>
                                    <td class="text-center">Propuesta B</td>
                                    <td class="text-center">87654321</td>
                                    <td class="text-center"><span class="badge bg-success">Orina</span></td>
                                    <td class="text-center">Empresa XYZ</td>
                                    <td class="text-center">16/01/2024</td>
                                    <td class="text-center">09:15</td>
                                    <td class="text-center"><span class="badge bg-info">En Proceso</span></td>
                                    <td class="text-center">Muestra urgente</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Modal de Carga -->
<div class="modal fade" id="loadingModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center py-4">
                <div class="spinner-border text-primary mb-3" role="status" style="width: 3rem; height: 3rem;">
                    <span class="visually-hidden">Cargando...</span>
                </div>
                <h5 class="text-primary mb-2">Procesando archivo Excel...</h5>
                <p class="text-muted mb-0">Por favor espere mientras validamos y procesamos su archivo.</p>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
$(document).ready(function() {
    const uploadZone = document.getElementById('uploadZone');
    const fileInput = document.getElementById('archivo_excel');
    const uploadContent = document.querySelector('.upload-content');
    const fileInfo = document.getElementById('fileInfo');
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');
    const btnImportar = document.getElementById('btnImportar');

    // Drag and drop
    uploadZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadZone.style.borderColor = '#007bff';
        uploadZone.style.backgroundColor = '#f8f9fa';
    });

    uploadZone.addEventListener('dragleave', (e) => {
        e.preventDefault();
        uploadZone.style.borderColor = '#007bff';
        uploadZone.style.backgroundColor = 'transparent';
    });

    uploadZone.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadZone.style.borderColor = '#007bff';
        uploadZone.style.backgroundColor = 'transparent';
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            handleFile(files[0]);
        }
    });

    // Click en el área de carga
    uploadZone.addEventListener('click', () => {
        fileInput.click();
    });

    // Cambio de archivo
    fileInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            handleFile(e.target.files[0]);
        }
    });

    function handleFile(file) {
        // Validar tipo de archivo
        const allowedTypes = ['.xlsx', '.xls'];
        const fileExtension = '.' + file.name.split('.').pop().toLowerCase();
        
        if (!allowedTypes.includes(fileExtension)) {
            alert('Por favor seleccione un archivo Excel válido (.xlsx o .xls).');
            return;
        }

        // Validar tamaño (10MB = 10485760 bytes)
        if (file.size > 10485760) {
            alert('El archivo es demasiado grande. El tamaño máximo permitido es 10MB.');
            return;
        }

        // Mostrar información del archivo
        fileName.textContent = file.name.length > 40 ? file.name.substring(0, 40) + '...' : file.name;
        fileSize.textContent = formatFileSize(file.size);
        
        uploadContent.classList.add('d-none');
        fileInfo.classList.remove('d-none');
        btnImportar.prop('disabled', false);
    }

    function clearFile() {
        fileInput.value = '';
        uploadContent.classList.remove('d-none');
        fileInfo.classList.add('d-none');
        btnImportar.prop('disabled', true);
    }

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    // Validación del formulario
    $('#importForm').on('submit', function(e) {
        var archivo = $('#archivo_excel').val();
        
        if (!archivo) {
            e.preventDefault();
            alert('Por favor seleccione un archivo Excel.');
            return false;
        }

        // Mostrar modal de carga
        $('#loadingModal').modal('show');
        
        // Deshabilitar el botón para evitar doble envío
        btnImportar.prop('disabled', true);
    });

    // Inicializar botón como deshabilitado
    btnImportar.prop('disabled', true);

    // Funciones para la tabla de datos importados
    window.verDetalle = function(id) {
        // Implementar función para ver detalles
        alert('Ver detalles de la muestra ID: ' + id);
    };

    window.editarMuestra = function(id) {
        // Implementar función para editar muestra
        alert('Editar muestra ID: ' + id);
    };

    window.exportarDatos = function() {
        // Implementar función para exportar datos
        alert('Exportar datos a Excel');
    };

    window.limpiarDatos = function() {
        if (confirm('¿Está seguro de que desea eliminar todos los datos importados? Esta acción no se puede deshacer.')) {
            // Mostrar indicador de carga
            $('#loadingModal').modal('show');
            
            // Enviar petición para limpiar datos
            fetch('{{ route("muestras.limpiar-datos") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({})
            })
            .then(response => response.json())
            .then(data => {
                $('#loadingModal').modal('hide');
                
                if (data.success) {
                    // Mostrar mensaje de éxito
                    alert(data.message);
                    
                    // Redirigir al dashboard para ver los cambios
                    window.location.href = '{{ route("admin.dashboard") }}';
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                $('#loadingModal').modal('hide');
                console.error('Error:', error);
                alert('Error de conexión al limpiar los datos');
            });
        }
    };

    // Función para seleccionar/deseleccionar todos los checkboxes
    $('#selectAll').on('change', function() {
        $('.sample-checkbox').prop('checked', this.checked);
    });

    // Función para actualizar el checkbox "Seleccionar todo" cuando se cambian los individuales
    $('.sample-checkbox').on('change', function() {
        var totalCheckboxes = $('.sample-checkbox').length;
        var checkedCheckboxes = $('.sample-checkbox:checked').length;
        $('#selectAll').prop('checked', totalCheckboxes === checkedCheckboxes);
    });
});
</script>

<style>
.upload-zone {
    transition: all 0.3s ease;
    cursor: pointer;
    border-color: #007bff !important;
}

.upload-zone:hover {
    background-color: #f8f9fa !important;
    border-color: #0056b3 !important;
}

.feature-item {
    padding: 1rem 0;
}

.step-number {
    flex-shrink: 0;
}

.stat-box {
    padding: 1rem 0;
}

.help-item:hover {
    background-color: #f8f9fa;
    border-radius: 0.375rem;
    padding: 0.5rem;
    margin: 0 -0.5rem;
}

.card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

.table th {
    font-weight: 600;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.badge {
    font-size: 0.75rem;
    font-weight: 500;
}

/* Estilos para la tabla de datos importados */
.table-teal {
    background-color: #20c997 !important;
    color: white !important;
}

.table-teal th {
    border-color: #20c997 !important;
    color: white !important;
    font-weight: 600;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.bg-teal {
    background-color: #20c997 !important;
}

.text-teal {
    color: #20c997 !important;
}

/* Estilos para los checkboxes */
.sample-checkbox {
    transform: scale(1.2);
}

/* Estilos para los botones de acción */
.btn-group .btn {
    border-radius: 0.375rem;
    margin: 0 1px;
}

/* Estilos para los badges de estado */
.badge {
    font-size: 0.75rem;
    font-weight: 500;
    padding: 0.375rem 0.75rem;
}

/* Estilos para la tabla responsive */
.table-responsive {
    border-radius: 0.375rem;
    overflow: hidden;
}

/* Estilos para el hover de las filas */
.table-hover tbody tr:hover {
    background-color: rgba(32, 201, 151, 0.1);
}
</style>
@stop