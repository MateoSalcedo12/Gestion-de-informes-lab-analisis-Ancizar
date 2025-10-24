@extends('adminlte::page')

@section('title', 'Datos del Excel')

@section('content_header')
    <h1>Datos del Excel</h1>
@stop

@section('content')
            <!-- Formulario de importación -->
            <div class="row mb-3">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-file-excel"></i> Importar Archivo Excel
                            </h3>
                        </div>
                        <div class="card-body">
                            <form id="formImportarExcel" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="archivo_excel">Seleccionar archivo Excel (.xlsx, .xls)</label>
                                            <input type="file" class="form-control-file" id="archivo_excel" name="archivo_excel" accept=".xlsx,.xls" required>
                                            <small class="form-text text-muted">
                                                Formatos soportados: .xlsx, .xls | Tamaño máximo: 10MB
                                            </small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>&nbsp;</label>
                                            <button type="submit" class="btn btn-primary btn-block">
                                                <i class="fas fa-upload"></i> Importar Archivo
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Botones de acción -->
            <div class="row mb-3">
                <div class="col-12">
                    <button type="button" class="btn btn-success" onclick="cargarDatos()">
                        <i class="fas fa-refresh"></i> Actualizar
                    </button>
                    <button type="button" class="btn btn-info" onclick="mostrarEstadisticas()">
                        <i class="fas fa-chart-bar"></i> Estadísticas
                    </button>
                    <button type="button" class="btn btn-danger" onclick="limpiarDatos()">
                        <i class="fas fa-trash"></i> Limpiar Datos
                    </button>
                </div>
            </div>

            <!-- Filtros -->
            <div class="row mb-3">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Filtros</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="filtro_busqueda">Buscar</label>
                                        <input type="text" class="form-control" id="filtro_busqueda" placeholder="Código, número, identificación...">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="filtro_estado">Estado</label>
                                        <select class="form-control" id="filtro_estado">
                                            <option value="">Todos</option>
                                            <option value="Pendiente">Pendiente</option>
                                            <option value="En Proceso">En Proceso</option>
                                            <option value="Completado">Completado</option>
                                            <option value="Rechazado">Rechazado</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="filtro_empresa">Empresa</label>
                                        <input type="text" class="form-control" id="filtro_empresa" placeholder="Empresa...">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="filtro_tipo">Tipo</label>
                                        <input type="text" class="form-control" id="filtro_tipo" placeholder="Tipo de muestra...">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <button type="button" class="btn btn-primary btn-block" onclick="aplicarFiltros()">
                                            <i class="fas fa-search"></i> Filtrar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabla de datos -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Datos Importados</h3>
                        </div>
                        <div class="card-body">
                            <div id="loading" class="text-center" style="display: none;">
                                <i class="fas fa-spinner fa-spin"></i> Cargando...
                            </div>
                            <div id="tabla-datos">
                                <!-- Los datos se cargarán aquí -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@stop

<!-- Modal de estadísticas -->
<div class="modal fade" id="modalEstadisticas" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Estadísticas de Datos</h4>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="contenido-estadisticas">
                <!-- Las estadísticas se cargarán aquí -->
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentPage = 1;
let perPage = 10;

$(document).ready(function() {
    cargarDatos();
    
    // Manejar el envío del formulario de importación
    $('#formImportarExcel').on('submit', function(e) {
        e.preventDefault();
        importarArchivoExcel();
    });
});

function importarArchivoExcel() {
    const archivo = document.getElementById('archivo_excel').files[0];
    
    if (!archivo) {
        alert('Por favor seleccione un archivo Excel');
        return;
    }
    
    // Validar tipo de archivo
    const tiposPermitidos = ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel'];
    if (!tiposPermitidos.includes(archivo.type)) {
        alert('Por favor seleccione un archivo Excel válido (.xlsx o .xls)');
        return;
    }
    
    // Validar tamaño (10MB)
    if (archivo.size > 10 * 1024 * 1024) {
        alert('El archivo es demasiado grande. Tamaño máximo: 10MB');
        return;
    }
    
    if (confirm('¿Está seguro de que desea importar este archivo Excel?')) {
        $('#loading').show();
        
        const formData = new FormData();
        formData.append('archivo_excel', archivo);
        formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
        
        $.ajax({
            url: '{{ route("excel.importar-archivo") }}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    alert('Archivo importado exitosamente. Total: ' + response.total_muestras + ' muestras');
                    cargarDatos();
                    // Limpiar el formulario
                    $('#formImportarExcel')[0].reset();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function(xhr) {
                let errorMessage = 'Error al importar el archivo';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                alert(errorMessage);
            },
            complete: function() {
                $('#loading').hide();
            }
        });
    }
}

function cargarDatos() {
    $('#loading').show();
    
    $.get('{{ route("excel.datos-paginados") }}', {
        page: currentPage,
        per_page: perPage,
        search: $('#filtro_busqueda').val(),
        estado: $('#filtro_estado').val(),
        empresa: $('#filtro_empresa').val(),
        tipo: $('#filtro_tipo').val()
    })
    .done(function(response) {
        if (response.success) {
            mostrarDatos(response.data);
        } else {
            alert('Error: ' + response.message);
        }
    })
    .fail(function() {
        alert('Error al cargar los datos');
    })
    .always(function() {
        $('#loading').hide();
    });
}

function mostrarDatos(data) {
    let html = `
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Número</th>
                        <th>Propuesta</th>
                        <th>Identificación</th>
                        <th>Tipo</th>
                        <th>Empresa</th>
                        <th>Fecha Colección</th>
                        <th>Hora</th>
                        <th>Estado</th>
                        <th>Observaciones</th>
                    </tr>
                </thead>
                <tbody>
    `;
    
    if (data.data && data.data.length > 0) {
        data.data.forEach(function(muestra) {
            const estadoColor = getEstadoColor(muestra.estado);
            html += `
                <tr>
                    <td>${muestra.codigo_muestra || '-'}</td>
                    <td>${muestra.numero_muestra || '-'}</td>
                    <td>${muestra.propuesta_comercial || '-'}</td>
                    <td>${muestra.identificacion || '-'}</td>
                    <td>${muestra.tipo_muestra || '-'}</td>
                    <td>${muestra.empresa_solicitante || '-'}</td>
                    <td>${muestra.fecha_coleccion || '-'}</td>
                    <td>${muestra.hora_coleccion || '-'}</td>
                    <td><span class="badge badge-${estadoColor}">${muestra.estado || '-'}</span></td>
                    <td>${muestra.observaciones || '-'}</td>
                </tr>
            `;
        });
    } else {
        html += '<tr><td colspan="10" class="text-center">No hay datos disponibles</td></tr>';
    }
    
    html += `
                </tbody>
            </table>
        </div>
    `;
    
    // Agregar paginación si es necesario
    if (data.last_page > 1) {
        html += generarPaginacion(data);
    }
    
    $('#tabla-datos').html(html);
}

function generarPaginacion(data) {
    let html = '<nav><ul class="pagination justify-content-center">';
    
    // Botón anterior
    if (data.current_page > 1) {
        html += `<li class="page-item"><a class="page-link" href="#" onclick="cambiarPagina(${data.current_page - 1})">Anterior</a></li>`;
    }
    
    // Números de página
    for (let i = 1; i <= data.last_page; i++) {
        const active = i === data.current_page ? 'active' : '';
        html += `<li class="page-item ${active}"><a class="page-link" href="#" onclick="cambiarPagina(${i})">${i}</a></li>`;
    }
    
    // Botón siguiente
    if (data.current_page < data.last_page) {
        html += `<li class="page-item"><a class="page-link" href="#" onclick="cambiarPagina(${data.current_page + 1})">Siguiente</a></li>`;
    }
    
    html += '</ul></nav>';
    return html;
}

function cambiarPagina(pagina) {
    currentPage = pagina;
    cargarDatos();
}

function aplicarFiltros() {
    currentPage = 1;
    cargarDatos();
}

function mostrarEstadisticas() {
    $.get('{{ route("excel.estadisticas") }}')
        .done(function(response) {
            if (response.success) {
                mostrarModalEstadisticas(response.statistics);
            } else {
                alert('Error: ' + response.message);
            }
        })
        .fail(function() {
            alert('Error al cargar las estadísticas');
        });
}

function mostrarModalEstadisticas(stats) {
    let html = `
        <div class="row">
            <div class="col-md-6">
                <h5>Total de Muestras: ${stats.total}</h5>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <h6>Por Estado:</h6>
                <ul>
    `;
    
    Object.entries(stats.por_estado).forEach(([estado, count]) => {
        html += `<li>${estado}: ${count}</li>`;
    });
    
    html += `
                </ul>
            </div>
            <div class="col-md-6">
                <h6>Por Tipo:</h6>
                <ul>
    `;
    
    Object.entries(stats.por_tipo).forEach(([tipo, count]) => {
        html += `<li>${tipo}: ${count}</li>`;
    });
    
    html += `
                </ul>
            </div>
        </div>
    `;
    
    $('#contenido-estadisticas').html(html);
    $('#modalEstadisticas').modal('show');
}

function limpiarDatos() {
    if (confirm('¿Está seguro de que desea eliminar todos los datos? Esta acción no se puede deshacer.')) {
        $.ajax({
            url: '{{ route("excel.limpiar") }}',
            type: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        })
        .done(function(response) {
            if (response.success) {
                alert('Datos eliminados exitosamente');
                cargarDatos();
            } else {
                alert('Error: ' + response.message);
            }
        })
        .fail(function() {
            alert('Error al eliminar los datos');
        });
    }
}

function getEstadoColor(estado) {
    const colores = {
        'Pendiente': 'warning',
        'En Proceso': 'info',
        'Completado': 'success',
        'Rechazado': 'danger'
    };
    return colores[estado] || 'secondary';
}
</script>
@endpush
