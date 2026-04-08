@extends('adminlte::page')

@section('title', 'Sistema de Gestión de Muestras')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="m-0 text-dark">
                <i class="fas fa-chart-line text-primary me-2"></i>
                Dashboard Administrador
            </h1>
            <p class="text-muted mb-0">Sistema de gestión integral de muestras y análisis</p>
        </div>
        <div class="d-flex">
            <span class="badge fs-6 px-3 py-2 lab-status-badge text-white">
                <i class="fas fa-check-circle mr-1"></i>
                Sistema activo
            </span>
        </div>
    </div>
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

        <!-- Métricas Empresariales -->
        <div class="row mb-4 lab-metrics-row">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center lab-metric-row">
                            <div class="flex-shrink-0 lab-metric-icon">
                                <div class="bg-primary bg-gradient rounded-circle p-3">
                                    <i class="fas fa-flask text-white fs-4"></i>
                                </div>
                            </div>
                            <div class="lab-metric-body ms-3">
                                <h6 class="lab-metric-label text-muted mb-1">Análisis Totales</h6>
                                <h3 class="mb-0 text-primary lab-kpi-value" id="total-analisis">{{ number_format($estadisticasMuestras['total'] ?? 0, 0, ',', '.') }}</h3>
                                <small class="text-success">
                                    <i class="fas fa-database me-1"></i>Muestras registradas
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center lab-metric-row">
                            <div class="flex-shrink-0 lab-metric-icon">
                                <div class="bg-success bg-gradient rounded-circle p-3">
                                    <i class="fas fa-check-circle text-white fs-4"></i>
                                </div>
                            </div>
                            <div class="lab-metric-body ms-3">
                                <h6 class="lab-metric-label text-muted mb-1">Cumplen</h6>
                                <h3 class="mb-0 text-success lab-kpi-value" id="total-cumplen">{{ number_format($estadisticasMuestras['completadas'] ?? 0, 0, ',', '.') }}</h3>
                                <small class="text-success">
                                    <i class="fas fa-check-circle me-1"></i><span id="porcentaje-cumplen">{{ ($estadisticasMuestras['total'] ?? 0) > 0 ? round((($estadisticasMuestras['completadas'] ?? 0) / ($estadisticasMuestras['total'] ?? 1)) * 100, 1) : 0 }}</span>% del total
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center lab-metric-row">
                            <div class="flex-shrink-0 lab-metric-icon">
                                <div class="bg-warning bg-gradient rounded-circle p-3">
                                    <i class="fas fa-clock text-white fs-4"></i>
                                </div>
                            </div>
                            <div class="lab-metric-body ms-3">
                                <h6 class="lab-metric-label text-muted mb-1">En Análisis</h6>
                                <h3 class="mb-0 text-warning lab-kpi-value" id="total-en-analisis">{{ number_format($estadisticasMuestras['en_proceso'] ?? 0, 0, ',', '.') }}</h3>
                                <small class="text-warning">
                                    <i class="fas fa-clock me-1"></i><span id="porcentaje-en-analisis">{{ ($estadisticasMuestras['total'] ?? 0) > 0 ? round((($estadisticasMuestras['en_proceso'] ?? 0) / ($estadisticasMuestras['total'] ?? 1)) * 100, 1) : 0 }}</span>% del total
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center lab-metric-row">
                            <div class="flex-shrink-0 lab-metric-icon">
                                <div class="bg-info bg-gradient rounded-circle p-3">
                                    <i class="fas fa-building text-white fs-4"></i>
                                </div>
                            </div>
                            <div class="lab-metric-body ms-3">
                                <h6 class="lab-metric-label text-muted mb-1">Buenos</h6>
                                <h3 class="mb-0 text-info lab-kpi-value" id="total-buenos">{{ number_format($estadisticasMuestras['pendientes'] ?? 0, 0, ',', '.') }}</h3>
                                <small class="text-info">
                                    <i class="fas fa-hourglass-half me-1"></i><span id="porcentaje-buenos">{{ ($estadisticasMuestras['total'] ?? 0) > 0 ? round((($estadisticasMuestras['pendientes'] ?? 0) / ($estadisticasMuestras['total'] ?? 1)) * 100, 1) : 0 }}</span>% del total
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <!-- Modal Datos del Cliente -->
    <div class="modal fade" id="modalCliente" tabindex="-1" aria-labelledby="modalClienteLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="modalClienteLabel"><i class="fas fa-user me-2"></i>Datos del Cliente</h5>
                    <button type="button" class="btn-close btn-close-white" onclick="closeModal(this.closest('.modal').id)" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formCliente">
                        <input type="hidden" id="cliente_muestra_id">
                        <table class="table table-bordered table-sm">
                            <tbody>
                                <tr>
                                    <th style="width:35%">Cliente</th>
                                    <td><input type="text" id="cliente_nombre" class="form-control form-control-sm"></td>
                                </tr>
                                <tr>
                                    <th>Dirección</th>
                                    <td><input type="text" id="cliente_direccion" class="form-control form-control-sm"></td>
                                </tr>
                                <tr>
                                    <th>Teléfono</th>
                                    <td><input type="text" id="cliente_telefono" class="form-control form-control-sm"></td>
                                </tr>
                                <tr>
                                    <th>e-mail</th>
                                    <td><input type="email" id="cliente_email" class="form-control form-control-sm"></td>
                                </tr>
                            </tbody>
                        </table>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal(this.closest('.modal').id)"><i class="fas fa-times me-1"></i>Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="guardarDatosCliente()"><i class="fas fa-save me-1"></i>Guardar</button>
                    </div>
                </div>
            </div>
        </div>

    <!-- Modal Agregar Nueva Muestra -->
    <div class="modal fade" id="agregarMuestraModal" tabindex="-1" aria-labelledby="agregarMuestraModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="agregarMuestraModalLabel"><i class="fas fa-plus me-2"></i>Agregar Nueva Muestra</h5>
                    <button type="button" class="btn-close btn-close-white" onclick="cerrarModalAgregarMuestra()" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="max-height: 80vh; overflow-y: auto;">
                    <form id="formAgregarMuestra">
                        <!-- TOMA DE MUESTRA -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary border-bottom pb-2"><i class="fas fa-calendar me-2"></i>TOMA DE MUESTRA</h5>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nueva_fecha_ins" class="form-label">Fecha (AAAA-MM-DD) INS *</label>
                                    <input type="date" class="form-control" id="nueva_fecha_ins" name="fecha_ins" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nueva_hora_ins" class="form-label">Hora (HH:MM A.M./P.M.)</label>
                                    <input type="time" class="form-control" id="nueva_hora_ins" name="hora_ins">
                                </div>
                            </div>
                        </div>

                        <!-- RECEPCIÓN DE MUESTRA -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary border-bottom pb-2"><i class="fas fa-barcode me-2"></i>RECEPCIÓN DE MUESTRA</h5>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="nueva_fecha_asig" class="form-label">Fecha (AAAA-MM-DD) ASIG</label>
                                    <input type="date" class="form-control" id="nueva_fecha_asig" name="fecha_asig">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="nueva_hora_asig" class="form-label">Hora (HH:MM A.M./P.M.)</label>
                                    <input type="time" class="form-control" id="nueva_hora_asig" name="hora_asig">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="nueva_codigo_muestra" class="form-label">Código de la Muestra *</label>
                                    <input type="text" class="form-control" id="nueva_codigo_muestra" name="codigo_muestra" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="nueva_lugar_toma" class="form-label">Lugar de Toma de Muestra</label>
                                    <input type="text" class="form-control" id="nueva_lugar_toma" name="lugar_toma">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="nueva_aspecto" class="form-label">Aspecto de la Muestra</label>
                                    <input type="text" class="form-control" id="nueva_aspecto" name="aspecto">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="nueva_tipo_agua" class="form-label">Tipo de Agua *</label>
                                    <select class="form-select" id="nueva_tipo_agua" name="tipo_agua" required>
                                        <option value="">Seleccionar tipo...</option>
                                        <option value="Agua cruda">Agua cruda</option>
                                        <option value="Agua tratada">Agua tratada</option>
                                        <option value="Agua potable">Agua potable</option>
                                        <option value="Agua Superficial">Agua Superficial</option>
                                        <option value="Agua subterránea">Agua subterránea</option>
                                        <option value="ARD">ARD</option>
                                        <option value="ARnD">ARnD</option>
                                        <option value="Otros">Otros</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="nueva_recibido_por" class="form-label">Recibido por</label>
                                    <input type="text" class="form-control" id="nueva_recibido_por" name="recibido_por">
                                </div>
                            </div>
                            <div class="col-md-6">
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nueva_estado" class="form-label">Estado</label>
                                    <select class="form-select" id="nueva_estado" name="estado">
                                        <option value="Bueno">Bueno</option>
                                        <option value="Regular">Regular</option>
                                        <option value="Malo">Malo</option>
                                        <option value="Pendiente">Pendiente</option>
                                        <option value="En Proceso">En Proceso</option>
                                        <option value="Completado">Completado</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- SERVICIO -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary border-bottom pb-2"><i class="fas fa-cogs me-2"></i>SERVICIO</h5>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nueva_parametros" class="form-label">Parámetros Solicitados</label>
                                    <textarea class="form-control" id="nueva_parametros" name="parametros" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nueva_asignado_a" class="form-label">Asignado a</label>
                                    <input type="text" class="form-control" id="nueva_asignado_a" name="asignado_a">
                                </div>
                            </div>
                        </div>

                        <!-- ANÁLISIS -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary border-bottom pb-2"><i class="fas fa-flask me-2"></i>ANÁLISIS</h5>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="nueva_fecha_asignacion" class="form-label">Fecha de Asignación (AAAA-MM-DD)</label>
                                    <input type="date" class="form-control" id="nueva_fecha_asignacion" name="fecha_asignacion">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="nueva_fecha_analisis" class="form-label">Fecha de Análisis (AAAA-MM-DD)</label>
                                    <input type="date" class="form-control" id="nueva_fecha_analisis" name="fecha_analisis">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="nueva_tiempo_real_analisis" class="form-label">Tiempo Real de Análisis (horas)</label>
                                    <input type="number" class="form-control" id="nueva_tiempo_real_analisis" name="tiempo_real_analisis" min="0" step="0.1">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="nueva_tiempo_planificado_analisis" class="form-label">Tiempo Planificado de Análisis (horas)</label>
                                    <input type="number" class="form-control" id="nueva_tiempo_planificado_analisis" name="tiempo_planificado_analisis" min="0" step="0.1">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="nueva_cumplimiento_tiempo_analisis" class="form-label">Cumplimiento Tiempo Análisis</label>
                                    <select class="form-select" id="nueva_cumplimiento_tiempo_analisis" name="cumplimiento_tiempo_analisis">
                                        <option value="Cumple">Cumple</option>
                                        <option value="No cumple">No cumple</option>
                                        <option value="N/A">N/A</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- REPORTE DE RESULTADOS -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary border-bottom pb-2"><i class="fas fa-file-alt me-2"></i>REPORTE DE RESULTADOS</h5>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="nueva_codigo_informe" class="form-label">Código Informe ILAB-0000</label>
                                    <input type="text" class="form-control" id="nueva_codigo_informe" name="codigo_informe">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="nueva_fecha_emision" class="form-label">Fecha Emisión Informe Resultados (AAAA-MM-DD)</label>
                                    <input type="date" class="form-control" id="nueva_fecha_emision" name="fecha_emision">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="nueva_tiempo_servicio" class="form-label">Tiempo Servicio (Recepción, entrega) (horas)</label>
                                    <input type="number" class="form-control" id="nueva_tiempo_servicio" name="tiempo_servicio" min="0" step="0.1">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="nueva_cumplimiento_reporte" class="form-label">Cumplimiento Reporte</label>
                                    <select class="form-select" id="nueva_cumplimiento_reporte" name="cumplimiento_reporte">
                                        <option value="Cumple">Cumple</option>
                                        <option value="No Cumple">No Cumple</option>
                                        <option value="N/A">N/A</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- DISPOSICIÓN FINAL DE MUESTRAS -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary border-bottom pb-2"><i class="fas fa-trash me-2"></i>DISPOSICIÓN FINAL DE MUESTRAS</h5>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nueva_fecha_disposicion" class="form-label">Fecha de Disposición (AAAA-MM-DD)</label>
                                    <input type="date" class="form-control" id="nueva_fecha_disposicion" name="fecha_disposicion">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nueva_responsable" class="form-label">Responsable</label>
                                    <input type="text" class="form-control" id="nueva_responsable" name="responsable">
                                </div>
                            </div>
                        </div>


                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="cerrarModalAgregarMuestra()">
                        <i class="fas fa-times me-1"></i>Cancelar
                    </button>
                    <button type="button" class="btn btn-primary" onclick="guardarNuevaMuestra()">
                        <i class="fas fa-save me-1"></i>Guardar Muestra
                    </button>
                </div>
            </div>
        </div>
    </div>

        <main id="main-content" class="lab-dashboard-main" tabindex="-1">

        <!-- Mensaje de Bienvenida -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-info border-0 shadow-sm lab-welcome-banner" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-info-circle fs-4 me-3"></i>
                        <div>
                            <h6 class="alert-heading mb-1">¡Bienvenido, Administrador!</h6>
                            <p class="mb-0">Sistema de gestión de muestras operativo. Última actualización: {{ now()->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sección de Informes -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-3">
                        <div class="lab-informes-toolbar d-flex flex-wrap align-items-start justify-content-between">
                            <div class="lab-informes-toolbar-text pr-3 mb-2 mb-sm-0">
                                <h5 class="card-title mb-1 lab-informes-title">
                                    <i class="fas fa-chart-bar text-primary me-2" aria-hidden="true"></i>
                                    Gestión de Informes
                                </h5>
                                <p class="text-muted mb-0 small lab-informes-subtitle">Panel de control para administrar muestras y análisis</p>
                            </div>
                            <div class="lab-informes-toolbar-actions d-flex flex-wrap align-items-center justify-content-end">
                                <a href="{{ route('muestras.mostrar-importar') }}" class="btn btn-accion-personalizado btn-sm" data-tooltip="Importar muestras desde archivo Excel">
                                    <i class="fas fa-upload me-1"></i> Importar Excel
                                </a>
                                <button type="button" class="btn btn-accion-personalizado btn-sm" onclick="abrirModalAgregarMuestra()" data-tooltip="Agregar una nueva muestra al sistema">
                                    <i class="fas fa-plus me-1"></i> Agregar Muestra
                                </button>
                                <a href="#" onclick="handleExportarMuestras(event)" class="btn btn-success btn-sm" data-tooltip="Exportar muestras seleccionadas o todas a CSV">
                                    <i class="fas fa-download me-1"></i> Exportar Muestras
                                </a>
                                <button type="button" class="btn btn-danger btn-sm" onclick="limpiarTodosLosDatos()" data-tooltip="Eliminar todas las muestras para importar un nuevo Excel">
                                    <i class="fas fa-trash-alt me-1"></i> Limpiar Datos
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        <style>
                            .table-nowrap th, .table-nowrap td { white-space: nowrap; }
                            
                            /* Color personalizado para badges de filtros activos */
                            .badge.bg-light.text-dark.border.rounded-pill {
                                background-color: #0891b2 !important;
                                color: white !important;
                                border-color: #0e7490 !important;
                            }
                            
                            /* Selector más específico para asegurar que se aplique */
                            .card-body .badge.bg-light.text-dark.border.rounded-pill {
                                background-color: #0891b2 !important;
                                color: white !important;
                                border-color: #0e7490 !important;
                            }
                            
                            /* Clase personalizada para badges de filtros */
                            .badge-filtro-activo {
                                background-color: #0891b2 !important;
                                color: white !important;
                                border-color: #0e7490 !important;
                            }
                            
                            /* Color personalizado para botones de acción */
                            .btn-accion-personalizado {
                                background-color: #0891b2 !important;
                                border-color: #0e7490 !important;
                                color: white !important;
                            }
                            
                            .btn-accion-personalizado:hover {
                                background-color: #0e7490 !important;
                                border-color: #164e63 !important;
                                color: white !important;
                            }
                            /* Densidad cómoda: cabecera más baja, celdas legibles, sin hover que mueva la fila */
                            .table-professional th {
                                background: #164e63;
                                color: white;
                                font-weight: 600;
                                font-size: 0.8125rem;
                                text-transform: none;
                                letter-spacing: 0.02em;
                                border: none;
                                padding: 0.45rem 0.5rem;
                                line-height: 1.35;
                                vertical-align: middle;
                            }
                            .table-professional thead tr:first-child th {
                                font-size: 0.7rem;
                                letter-spacing: 0.04em;
                                text-transform: uppercase;
                                padding: 0.35rem 0.45rem;
                            }
                            .table-professional thead tr:nth-child(2) th {
                                font-size: 0.78rem;
                                padding: 0.42rem 0.5rem;
                            }
                            .table-professional thead tr:first-child th[rowspan] {
                                text-transform: none;
                                letter-spacing: normal;
                                font-size: 0.8125rem;
                                padding: 0.45rem 0.4rem;
                                vertical-align: middle;
                            }
                            .table-professional thead tr:first-child th[colspan] {
                                line-height: 1.25;
                            }
                            
                            /* Estilos para el dropdown de filtros */
                            .dropdown-menu {
                                display: none !important;
                                position: absolute !important;
                                z-index: 1050 !important;
                            }
                            
                            .dropdown-menu.show {
                                display: block !important;
                            }
                            
                            /* Estilos para tooltips mejorados */
                            .btn[data-tooltip] {
                                position: relative;
                            }
                            
                            .btn[data-tooltip]:hover::after {
                                content: attr(data-tooltip);
                                position: absolute;
                                bottom: -35px;
                                left: 50%;
                                transform: translateX(-50%);
                                background-color: #333;
                                color: white;
                                padding: 6px 10px;
                                border-radius: 4px;
                                font-size: 12px;
                                white-space: nowrap;
                                z-index: 1000;
                                box-shadow: 0 2px 8px rgba(0,0,0,0.2);
                                animation: fadeInTooltip 0.2s ease-in-out;
                            }
                            
                            .btn[data-tooltip]:hover::before {
                                content: '';
                                position: absolute;
                                bottom: -25px;
                                left: 50%;
                                transform: translateX(-50%);
                                border: 5px solid transparent;
                                border-bottom-color: #333;
                                z-index: 1000;
                                animation: fadeInTooltip 0.2s ease-in-out;
                            }
                            
                            @keyframes fadeInTooltip {
                                from {
                                    opacity: 0;
                                    transform: translateX(-50%) translateY(-5px);
                                }
                                to {
                                    opacity: 1;
                                    transform: translateX(-50%) translateY(0);
                                }
                            }
                            .table-professional td {
                                padding: 0.5rem 0.55rem;
                                vertical-align: middle;
                                border-color: #e2e8f0;
                                font-size: 0.9375rem;
                                line-height: 1.45;
                            }
                            .table-professional tbody tr:hover {
                                background-color: rgba(8, 145, 178, 0.06);
                                box-shadow: none;
                                transform: none;
                                transition: background-color 0.12s ease;
                            }
                            .table-professional th:first-child,
                            .table-professional td:first-child {
                                padding-left: 0.6rem;
                                padding-right: 0.45rem;
                            }
                            .table-professional td:first-child .form-check-input {
                                margin-top: 0;
                                vertical-align: middle;
                            }
                            @media (prefers-reduced-motion: reduce) {
                                .table-professional tbody tr:hover {
                                    transition: none;
                                }
                            }

                            /* Estilos para los filtros */
                            .nav-tabs .nav-link {
                                border: none;
                                border-bottom: 3px solid transparent;
                                color: #6c757d;
                                font-weight: 500;
                                padding: 12px 20px;
                            }

                            .nav-tabs .nav-link.active {
                                color: #184866;
                                border-bottom-color: #184866;
                                background: none;
                            }

                            .nav-tabs .nav-link:hover {
                                border-bottom-color: #184866;
                                color: #184866;
                            }

                            .filter-item {
                                transition: all 0.2s ease;
                            }

                            .filter-item:hover {
                                background-color: #f8f9fa !important;
                            }

                            .cursor-pointer {
                                cursor: pointer;
                            }

                            .hover-bg-light:hover {
                                background-color: #f8f9fa;
                            }

                            /* Estilos para el selector de fechas */
                            .calendar-container {
                                border: 1px solid #e9ecef;
                                border-radius: 8px;
                                padding: 15px;
                                background: #fff;
                            }

                            .calendar-header {
                                background: #f8f9fa;
                                padding: 10px;
                                border-radius: 6px;
                                margin-bottom: 15px;
                            }

                            .calendar-grid {
                                display: grid;
                                grid-template-columns: repeat(7, 1fr);
                                gap: 1px;
                            }

                            .calendar-weekdays {
                                display: contents;
                            }

                            .weekday {
                                text-align: center;
                                font-weight: 600;
                                color: #6c757d;
                                padding: 8px 4px;
                                font-size: 0.875rem;
                            }

                            .calendar-days {
                                display: contents;
                            }

                            .calendar-day {
                                aspect-ratio: 1;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                cursor: pointer;
                                border-radius: 4px;
                                font-size: 0.875rem;
                                transition: all 0.2s ease;
                                min-height: 35px;
                            }

                            .calendar-day:hover {
                                background-color: #e3f2fd;
                            }

                            .calendar-day.other-month {
                                color: #adb5bd;
                            }

                            .calendar-day.selected {
                                background-color: #164e63;
                                color: white;
                            }

                            .calendar-day.in-range {
                                background-color: #cffafe;
                                color: #164e63;
                            }

                            .time-selector {
                                height: 200px;
                                overflow-y: auto;
                                border: 1px solid #e9ecef;
                                border-radius: 6px;
                                background: #fff;
                            }

                            .time-option {
                                padding: 8px 12px;
                                cursor: pointer;
                                border-bottom: 1px solid #f1f3f4;
                                font-size: 0.875rem;
                                transition: all 0.2s ease;
                            }

                            .time-option:hover {
                                background-color: #f8f9fa;
                            }

                            .time-option.selected {
                                background-color: #164e63;
                                color: white;
                            }

                            .time-option:last-child {
                                border-bottom: none;
                            }

                            /* Estilos para la interfaz de exportación */
                            .export-option {
                                transition: all 0.3s ease;
                                cursor: pointer;
                                border: 2px solid transparent;
                            }

                            .export-option:hover {
                                border-color: #0891b2;
                                box-shadow: 0 4px 12px rgba(22, 78, 99, 0.15);
                                transform: translateY(-2px);
                            }

                            .export-option.selected {
                                border-color: #0891b2;
                                background-color: rgba(8, 145, 178, 0.08);
                            }

                            #exportBtn:disabled {
                                opacity: 0.6;
                                cursor: not-allowed;
                            }

                            .sample-checkbox {
                                transform: scale(1.1);
                            }

                            .sample-checkbox:checked {
                                background-color: #0e7490;
                                border-color: #164e63;
                            }

                            /* Botón de cerrar personalizado */
                            .btn-close-custom {
                                position: absolute;
                                top: 15px;
                                right: 15px;
                                width: 30px;
                                height: 30px;
                                background: #dc3545;
                                border: none;
                                border-radius: 50%;
                                color: white;
                                font-size: 14px;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                cursor: pointer;
                                transition: all 0.3s ease;
                                z-index: 1050;
                                box-shadow: 0 2px 8px rgba(220, 53, 69, 0.3);
                            }

                            .btn-close-custom:hover {
                                background: #c82333;
                                transform: scale(1.1);
                                box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4);
                            }

                            .btn-close-custom:active {
                                transform: scale(0.95);
                            }

                            .btn-close-custom i {
                                font-size: 12px;
                                font-weight: bold;
                            }
                            
                        </style>
                        
                        <!-- Formulario oculto para filtros -->
                        <form id="filtrosForm" method="GET" action="{{ route('admin.dashboard') }}" style="display: none;">
                            <!-- Campos de fecha -->
                            <input type="date" name="fecha_ins_desde" value="{{ request('fecha_ins_desde') }}">
                            <input type="date" name="fecha_ins_hasta" value="{{ request('fecha_ins_hasta') }}">
                            <input type="date" name="fecha_asig_desde" value="{{ request('fecha_asig_desde') }}">
                            <input type="date" name="fecha_asig_hasta" value="{{ request('fecha_asig_hasta') }}">
                            <input type="date" name="fecha_emision_desde" value="{{ request('fecha_emision_desde') }}">
                            <input type="date" name="fecha_emision_hasta" value="{{ request('fecha_emision_hasta') }}">
                            
                            <!-- Campos de texto -->
                            <input type="text" name="codigo_muestra" value="{{ request('codigo_muestra') }}">
                            <input type="text" name="codigo_informe" value="{{ request('codigo_informe') }}">
                            <input type="text" name="lugar_toma" value="{{ request('lugar_toma') }}">
                            <input type="text" name="tipo_agua" value="{{ request('tipo_agua') }}">
                            <input type="text" name="observaciones" value="{{ request('observaciones') }}">
                            
                            <!-- Campos de lista -->
                            
                        </form>
                        
                        <!-- Barra de Filtros Avanzados -->
                        <div class="bg-light border-bottom lab-table-toolbar px-3 py-2">
                            <div class="row g-2 align-items-center">
                                <div class="col-md-4">
                                    <div class="input-group">
                                        <span class="input-group-text bg-white border-end-0">
                                            <i class="fas fa-search text-muted"></i>
                                        </span>
                                        <input type="text" class="form-control border-start-0" placeholder="Buscar por código, empresa o tipo...">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="dropdown">
                                        <button class="btn btn-outline-primary w-100 dropdown-toggle" data-toggle="dropdown" id="filtersDropdown">
                                            <i class="fas fa-filter me-2"></i>Filtros
                                        </button>
                                        <div class="dropdown-menu p-0" style="min-width: 500px; max-height: 600px; overflow-y: auto;">
                                            <!-- Tabs dentro del dropdown -->
                                            <div class="border-bottom">
                                                <ul class="nav nav-tabs" id="filterTabs" role="tablist">
                                                    <li class="nav-item" role="presentation">
                                                        <button class="nav-link active" id="filters-tab" data-bs-toggle="tab" data-bs-target="#filters" type="button" role="tab">
                                                            Filtros
                                                        </button>
                                                    </li>
                                                    <li class="nav-item" role="presentation">
                                                        <button class="nav-link" id="graph-tab" data-bs-toggle="tab" data-bs-target="#graph" type="button" role="tab">
                                                            Gráfico
                                                        </button>
                                                    </li>
                                                </ul>
                                            </div>

                                            <!-- Contenido de los Tabs -->
                                            <div class="tab-content p-3" id="filterTabsContent">
                                                <div class="tab-pane fade show active" id="filters" role="tabpanel">
                                                    <!-- Mensaje informativo -->
                                                    <div class="d-flex align-items-center mb-3">
                                                        <i class="fas fa-info-circle text-info me-2"></i>
                                                        <small class="text-muted">Seleccione al menos uno de los filtros resaltados</small>
                                                    </div>

                                                    <!-- Panel de Filtros -->
                                                    <div class="bg-light border rounded p-3" style="max-height: 400px; overflow-y: auto;">
                                                        <!-- Filtros Activos -->
                        @if(request()->hasAny(['fecha_ins_desde', 'fecha_ins_hasta', 'fecha_asig_desde', 'fecha_asig_hasta', 'fecha_emision_desde', 'fecha_emision_hasta', 'codigo_muestra', 'lugar_toma', 'tipo_agua', 'codigo_informe', 'observaciones']))
                                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                                <h6 class="mb-0 text-primary">Filtros Activos:</h6>
                                                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="limpiarFiltros()">
                                                                    <i class="fas fa-times me-1"></i>Limpiar Todos
                                                                </button>
                                                            </div>
                                                            @if(request('fecha_ins_desde') || request('fecha_ins_hasta'))
                                                        <div class="d-flex align-items-center justify-content-between p-2 mb-2 bg-primary text-white rounded">
                                                            <div class="d-flex align-items-center">
                                                                <i class="fas fa-calendar-alt me-2"></i>
                                                                        <span>Fecha de Colección</span>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                        <small class="me-2">
                                                                            @if(request('fecha_ins_desde') && request('fecha_ins_hasta'))
                                                                                {{ \Carbon\Carbon::parse(request('fecha_ins_desde'))->format('d M') }} - {{ \Carbon\Carbon::parse(request('fecha_ins_hasta'))->format('d M') }}
                                                                            @elseif(request('fecha_ins_desde'))
                                                                                Desde {{ \Carbon\Carbon::parse(request('fecha_ins_desde'))->format('d M Y') }}
                                                                            @else
                                                                                Hasta {{ \Carbon\Carbon::parse(request('fecha_ins_hasta'))->format('d M Y') }}
                                                                            @endif
                                                                        </small>
                                                                        <i class="fas fa-trash cursor-pointer" onclick="eliminarFiltroActivo('fecha_ins')"></i>
                                                            </div>
                                                        </div>
                                                            @endif
                                                            
                                                            @if(request('fecha_asig_desde') || request('fecha_asig_hasta'))
                                                                <div class="d-flex align-items-center justify-content-between p-2 mb-2 bg-primary text-white rounded">
                                                                    <div class="d-flex align-items-center">
                                                                        <i class="fas fa-calendar-check me-2"></i>
                                                                        <span>Fecha de Recepción</span>
                                                                    </div>
                                                                    <div class="d-flex align-items-center">
                                                                        <small class="me-2">
                                                                            @if(request('fecha_asig_desde') && request('fecha_asig_hasta'))
                                                                                {{ \Carbon\Carbon::parse(request('fecha_asig_desde'))->format('d M') }} - {{ \Carbon\Carbon::parse(request('fecha_asig_hasta'))->format('d M') }}
                                                                            @elseif(request('fecha_asig_desde'))
                                                                                Desde {{ \Carbon\Carbon::parse(request('fecha_asig_desde'))->format('d M Y') }}
                                                                            @else
                                                                                Hasta {{ \Carbon\Carbon::parse(request('fecha_asig_hasta'))->format('d M Y') }}
                                                                            @endif
                                                                        </small>
                                                                        <i class="fas fa-trash cursor-pointer" onclick="eliminarFiltroActivo('fecha_asig')"></i>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                            
                                                            @if(request('codigo_muestra'))
                                                                <div class="d-flex align-items-center justify-content-between p-2 mb-2 bg-primary text-white rounded">
                                                                    <div class="d-flex align-items-center">
                                                                        <i class="fas fa-barcode me-2"></i>
                                                                        <span>Código de la Muestra</span>
                                                                    </div>
                                                                    <div class="d-flex align-items-center">
                                                                        <small class="me-2">{{ request('codigo_muestra') }}</small>
                                                                        <i class="fas fa-trash cursor-pointer" onclick="eliminarFiltroActivo('codigo_muestra')"></i>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                            
                                @if(request('codigo_informe'))
                                    <div class="d-flex align-items-center justify-content-between p-2 mb-2 bg-success text-white rounded">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-hashtag me-2"></i>
                                            <span>Código de Informe</span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <small class="me-2">{{ request('codigo_informe') }}</small>
                                            <i class="fas fa-trash cursor-pointer" onclick="eliminarFiltroActivo('codigo_informe')"></i>
                                        </div>
                                    </div>
                                @endif
                                                            
                                                            
                                                        @else
                                                            <div class="text-center text-muted py-3">
                                                                <i class="fas fa-filter fa-2x mb-2"></i>
                                                                <p>No hay filtros activos</p>
                                                            </div>
                                                        @endif

                                                        <!-- Lista de Filtros Disponibles -->
                                                        <div class="filter-list">
                                                            <div class="filter-item d-flex align-items-center justify-content-between p-2 border-bottom cursor-pointer hover-bg-light" data-filter="fecha-coleccion">
                                                                <div class="d-flex align-items-center">
                                                                    <i class="fas fa-calendar-alt me-2 text-primary"></i>
                                                                    <span>Fecha de Colección</span>
                                                                </div>
                                                                <i class="fas fa-chevron-right text-muted"></i>
                                                            </div>

                                                            <div class="filter-item d-flex align-items-center justify-content-between p-2 border-bottom cursor-pointer hover-bg-light" data-filter="fecha-recepcion">
                                                                <div class="d-flex align-items-center">
                                                                    <i class="fas fa-calendar-check me-2 text-primary"></i>
                                                                    <span>Fecha de Recepción</span>
                                                                </div>
                                                                <i class="fas fa-chevron-right text-muted"></i>
                                                            </div>

                                                            <div class="filter-item d-flex align-items-center justify-content-between p-2 border-bottom cursor-pointer hover-bg-light" data-filter="fecha-publicacion">
                                                                <div class="d-flex align-items-center">
                                                                    <i class="fas fa-calendar-plus me-2 text-primary"></i>
                                                                    <span>Fecha de Publicación</span>
                                                                </div>
                                                                <i class="fas fa-chevron-right text-muted"></i>
                                                            </div>

                                                            <div class="filter-item d-flex align-items-center justify-content-between p-2 border-bottom cursor-pointer hover-bg-light" data-filter="codigo-muestra">
                                                                <div class="d-flex align-items-center">
                                                                    <i class="fas fa-barcode me-2 text-primary"></i>
                                                                    <span>Código de la Muestra</span>
                                                                </div>
                                                                <i class="fas fa-chevron-right text-muted"></i>
                                                            </div>
                                                            
                                                            <div class="filter-item d-flex align-items-center justify-content-between p-2 border-bottom cursor-pointer hover-bg-light" data-filter="numero-muestra">
                                                                <div class="d-flex align-items-center">
                                                                    <i class="fas fa-hashtag me-2 text-success"></i>
                                                                    <span>Código de Informe</span>
                                                                </div>
                                                                <i class="fas fa-chevron-right text-muted"></i>
                                                            </div>

                                                            

                                                            

                                                            

                                                            <div class="filter-item d-flex align-items-center justify-content-between p-2 border-bottom cursor-pointer hover-bg-light" data-filter="tipo-muestra">
                                                                <div class="d-flex align-items-center">
                                                                    <i class="fas fa-flask me-2 text-primary"></i>
                                                                    <span>Tipo de Muestra</span>
                                                                </div>
                                                                <i class="fas fa-chevron-right text-muted"></i>
                                                            </div>

                                                            

                                                            

                                                        </div>
                                                    </div>

                                                </div>

                                                <div class="tab-pane fade" id="graph" role="tabpanel">
                                                    <div class="text-center py-5">
                                                        <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                                                        <h5 class="text-muted">Vista Gráfica</h5>
                                                        <p class="text-muted">Los gráficos se mostrarán aquí</p>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Botón para cerrar el dropdown -->
                                            <div class="border-top p-3 text-center">
                                                <button class="btn btn-outline-secondary btn-sm" id="cancelFiltersDropdown">
                                                    <i class="fas fa-times me-1"></i>Cancelar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <button class="btn btn-outline-info w-100" data-tooltip="Ver datos en formato gráfico">
                                        <i class="fas fa-chart-line me-2"></i>Vista Gráfica
                                    </button>
                                </div>
                                <div class="col-md-2">
                                    <div class="d-flex gap-1">
                                        <button class="btn btn-outline-secondary btn-sm" data-tooltip="Vista de lista">
                                            <i class="fas fa-list"></i>
                                        </button>
                                        <button class="btn btn-outline-secondary btn-sm" data-tooltip="Vista de tarjetas">
                                            <i class="fas fa-th"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if(request()->hasAny(['fecha_ins_desde', 'fecha_ins_hasta', 'fecha_asig_desde', 'fecha_asig_hasta', 'fecha_emision_desde', 'fecha_emision_hasta', 'codigo_muestra', 'lugar_toma', 'tipo_agua', 'codigo_informe', 'observaciones']))
                        <div class="mb-3">
                                @if(request('fecha_ins_desde') || request('fecha_ins_hasta'))
                            <span class="badge badge-filtro-activo rounded-pill me-2">
                                        Fecha de Colección: 
                                        @if(request('fecha_ins_desde') && request('fecha_ins_hasta'))
                                            {{ \Carbon\Carbon::parse(request('fecha_ins_desde'))->format('M d') }} - {{ \Carbon\Carbon::parse(request('fecha_ins_hasta'))->format('M d') }}
                                        @elseif(request('fecha_ins_desde'))
                                            Desde {{ \Carbon\Carbon::parse(request('fecha_ins_desde'))->format('M d, Y') }}
                                        @else
                                            Hasta {{ \Carbon\Carbon::parse(request('fecha_ins_hasta'))->format('M d, Y') }}
                                        @endif
                                        <i class="fas fa-times ms-2 text-secondary cursor-pointer" onclick="eliminarFiltroActivo('fecha_ins')"></i>
                            </span>
                                @endif
                                
                                @if(request('fecha_asig_desde') || request('fecha_asig_hasta'))
                                    <span class="badge badge-filtro-activo rounded-pill me-2">
                                        Fecha de Recepción: 
                                        @if(request('fecha_asig_desde') && request('fecha_asig_hasta'))
                                            {{ \Carbon\Carbon::parse(request('fecha_asig_desde'))->format('M d') }} - {{ \Carbon\Carbon::parse(request('fecha_asig_hasta'))->format('M d') }}
                                        @elseif(request('fecha_asig_desde'))
                                            Desde {{ \Carbon\Carbon::parse(request('fecha_asig_desde'))->format('M d, Y') }}
                                        @else
                                            Hasta {{ \Carbon\Carbon::parse(request('fecha_asig_hasta'))->format('M d, Y') }}
                                        @endif
                                        <i class="fas fa-times ms-2 text-secondary cursor-pointer" onclick="eliminarFiltroActivo('fecha_asig')"></i>
                                    </span>
                                @endif
                                
                                @if(request('codigo_muestra'))
                                    <span class="badge badge-filtro-activo rounded-pill me-2">
                                        Código: {{ request('codigo_muestra') }}
                                        <i class="fas fa-times ms-2 text-secondary cursor-pointer" onclick="eliminarFiltroActivo('codigo_muestra')"></i>
                                    </span>
                                @endif
                                
                                @if(request('codigo_informe'))
                                    <span class="badge badge-filtro-activo rounded-pill me-2">
                                        Código de Informe: {{ request('codigo_informe') }}
                                        <i class="fas fa-times ms-2 text-secondary cursor-pointer" onclick="eliminarFiltroActivo('codigo_informe')"></i>
                                    </span>
                                @endif
                                
                                @if(request('estado'))
                                    <span class="badge badge-filtro-activo rounded-pill me-2">
                                        Estado: {{ request('estado') }}
                                        <i class="fas fa-times ms-2 text-secondary cursor-pointer" onclick="eliminarFiltroActivo('estado')"></i>
                                    </span>
                                @endif
                        </div>
                        @endif

                        <!-- Tabla Profesional -->
                        <div class="table-responsive">
                            <table class="table table-professional table-nowrap mb-0">
                        <thead>
                            <!-- Fila de encabezados principales -->
                            <tr>
                                <th rowspan="2" style="width:50px;" class="text-center">
                                    <input type="checkbox" id="selectAll" class="form-check-input">
                                </th>
                                <th colspan="2" style="background-color: #164e63; color: #fff; text-align: center; font-weight: bold; border: 1px solid #0a3c4a;">
                                    TOMA DE MUESTRA
                                </th>
                                <th colspan="9" style="background-color: #164e63; color: #fff; text-align: center; font-weight: bold; border: 1px solid #0a3c4a;">
                                    RECEPCIÓN DE MUESTRA
                                </th>
                                <th colspan="2" style="background-color: #164e63; color: #fff; text-align: center; font-weight: bold; border: 1px solid #0a3c4a;">
                                    SERVICIO
                                </th>
                                <th colspan="5" style="background-color: #164e63; color: #fff; text-align: center; font-weight: bold; border: 1px solid #0a3c4a;">
                                    ANÁLISIS
                                </th>
                                <th colspan="4" style="background-color: #164e63; color: #fff; text-align: center; font-weight: bold; border: 1px solid #0a3c4a;">
                                    REPORTE DE RESULTADOS
                                </th>
                                <th colspan="2" style="background-color: #164e63; color: #fff; text-align: center; font-weight: bold; border: 1px solid #0a3c4a;">
                                    DISPOSICIÓN FINAL DE MUESTRAS
                                </th>
                                <th colspan="1" style="background-color: #164e63; color: #fff; text-align: center; font-weight: bold; border: 1px solid #0a3c4a;">
                                    RESULTADOS DE LABORATORIO
                                </th>
                                <th colspan="1" style="background-color: #164e63; color: #fff; text-align: center; font-weight: bold; border: 1px solid #0a3c4a;">
                                    DATOS DEL CLIENTE
                                </th>
                                <th colspan="1" style="background-color: #164e63; color: #fff; text-align: center; font-weight: bold; border: 1px solid #0a3c4a;">
                                    DESVIACIONES
                                </th>
                                <th colspan="1" style="background-color: #164e63; color: #fff; text-align: center; font-weight: bold; border: 1px solid #0a3c4a;">
                                    OBSERVACIONES
                                </th>
                                <th colspan="1" style="background-color: #164e63; color: #fff; text-align: center; font-weight: bold; border: 1px solid #0a3c4a;">
                                    REGLA DE DECISIÓN
                                </th>
                                <th colspan="1" style="background-color: #164e63; color: #fff; text-align: center; font-weight: bold; border: 1px solid #0a3c4a;">
                                    VERSIÓN
                                </th>
                                <th colspan="2" style="background-color: #164e63; color: #fff; text-align: center; font-weight: bold; border: 1px solid #0a3c4a;">
                                    CONTROL DEL SERVICIO
                                </th>
                                <th rowspan="2" style="min-width:100px;" class="text-center">
                                    <i class="fas fa-cogs me-1"></i>Acciones
                                </th>
                            </tr>
                            <!-- Fila de encabezados secundarios -->
                            <tr>
                                <!-- TOMA DE MUESTRA -->
                                <th style="min-width:98px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-calendar me-1"></i>Fecha (aaaa-mm-dd) ins
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <th style="min-width:86px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-clock me-1"></i>Hora (hh:mm a.m./p.m.)
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <!-- RECEPCIÓN DE MUESTRA -->
                                <th style="min-width:98px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-calendar me-1"></i>Fecha (aaaa-mm-dd) asig
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <th style="min-width:86px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-clock me-1"></i>Hora (hh:mm a.m./p.m.)
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <th style="min-width:98px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-barcode me-1"></i>Código de la muestra
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <th style="min-width:180px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-map-marker me-1"></i>Lugar de toma de muestra
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <th style="min-width:150px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-eye me-1"></i>Aspecto de la Muestra
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <th style="min-width:98px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-flask me-1"></i>Tipo de Agua
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <th style="min-width:98px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-user me-1"></i>Recibido por
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <th style="min-width:98px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-hashtag me-1"></i>No. de recipientes
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <th style="min-width:86px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-tasks me-1"></i>Estado
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <!-- SERVICIO -->
                                <th style="min-width:150px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-file-contract me-1"></i>Parámetros solicitados
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <th style="min-width:98px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-building me-1"></i>Asigando a
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <!-- ANÁLISIS -->
                                <th style="min-width:150px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-calendar me-1"></i>Fecha de asignación (aaaa-mm-dd)
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <th style="min-width:150px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-calendar me-1"></i>Fecha de análisis (aaaa-mm-dd)
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <th style="min-width:98px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-clock me-1"></i>Tiempo real de análisis
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <th style="min-width:98px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-clock me-1"></i>Tiempo planificado de análisis
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <th style="min-width:98px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-check-circle me-1"></i>Cumplimiento tiempo análisis
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <!-- REPORTE DE RESULTADOS -->
                                <th style="min-width:150px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-barcode me-1"></i>Código informe ILAB-0000
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <th style="min-width:150px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-calendar me-1"></i>Fecha emisión Informe Resultados (aaaa-mm-dd)
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <th style="min-width:150px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-clock me-1"></i>Tiempo servicio (Recepción, entrega)
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <th style="min-width:98px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-check-circle me-1"></i>Cumplimiento Reporte
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <!-- DISPOSICIÓN FINAL -->
                                <th style="min-width:150px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-calendar me-1"></i>Fecha de disposición (aaaa-mm-dd)
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <th style="min-width:98px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-user me-1"></i>Responsable
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <!-- RESULTADOS DE LABORATORIO -->
                                <th style="min-width:200px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-flask me-1"></i>Resultados de laboratorio
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <!-- DATOS DEL CLIENTE -->
                                <th style="min-width:160px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-user me-1"></i>Datos del cliente
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <!-- DESVIACIONES -->
                                <th style="min-width:160px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-exclamation-triangle me-1"></i>Desviaciones
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <!-- OBSERVACIONES -->
                                <th style="min-width:160px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-clipboard-list me-1"></i>Observaciones
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <!-- REGLA DE DECISIÓN -->
                                <th style="min-width:160px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-gavel me-1"></i>Regla de Decisión
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <!-- VERSIÓN -->
                                <th style="min-width:160px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-code-branch me-1"></i>Versión
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <!-- CONTROL DEL SERVICIO -->
                                <th style="min-width:150px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-exclamation-triangle me-1"></i>No conformidades en el servicio
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                                <th style="min-width:150px; background-color: #3a6d8a; color: #fff; border: 1px solid #0f2d3d;">
                                    <i class="fas fa-comment me-1"></i>Observaciones
                                    <i class="fas fa-sort ms-1 opacity-50"></i>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                                    @forelse($muestras ?? collect() as $index => $muestra)
                                    <tr>
                                        <td class="text-center">
                                            <input type="checkbox" class="form-check-input sample-checkbox" value="{{ $muestra->id ?? $index }}" id="sample_{{ $muestra->id ?? $index }}">
                                        </td>
                                        <!-- TOMA DE MUESTRA -->
                                        <td>{{ $muestra->fecha_ins ?? 'N/A' }}</td>
                                        <td>{{ $muestra->hora_ins ?? 'N/A' }}</td>
                                        <!-- RECEPCIÓN DE MUESTRA -->
                                        <td>{{ $muestra->fecha_asig ?? 'N/A' }}</td>
                                        <td>{{ $muestra->hora_asig ?? 'N/A' }}</td>
                                        <td>
                                            <span class="fw-bold text-primary">{{ $muestra->codigo_muestra ?? 'N/A' }}</span>
                                        </td>
                                        <td>{{ $muestra->lugar_toma ?? 'N/A' }}</td>
                                        <td>{{ $muestra->aspecto ?? 'N/A' }}</td>
                                        <td>
                                            @php
                                                $tipoAguaValor = $muestra->tipo_agua ?? null;
                                                $tiposConBadge = [
                                                    'agua tratada',
                                                    'agua potable',
                                                    'agua cruda',
                                                    'agua subterranea',
                                                    'agua superficial',
                                                ];
                                                $valorNormalizado = $tipoAguaValor ? strtolower(trim($tipoAguaValor)) : null;
                                                $mostrarComoBadge = $valorNormalizado && in_array($valorNormalizado, $tiposConBadge, true);
                                            @endphp
                                            @if($mostrarComoBadge)
                                                <span class="badge bg-info">{{ $tipoAguaValor }}</span>
                                            @else
                                                {{ $tipoAguaValor ?? 'N/A' }}
                                            @endif
                                        </td>
                                        <td>{{ $muestra->recibido_por ?? 'N/A' }}</td>
                                        <td>{{ $muestra->numero_muestra ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-success">{{ $muestra->estado ?? 'Bueno' }}</span>
                                        </td>
                                        <!-- SERVICIO -->
                                        <td>{{ $muestra->parametros ?? 'N/A' }}</td>
                                        <td>{{ $muestra->asignado_a ?? 'N/A' }}</td>
                                        <!-- ANÁLISIS -->
                                        <td>{{ $muestra->fecha_asignacion ?? 'N/A' }}</td>
                                        <td>{{ $muestra->fecha_analisis ?? 'N/A' }}</td>
                                        <td>{{ $muestra->tiempo_real_analisis ?? 'N/A' }}</td>
                                        <td>{{ $muestra->tiempo_planificado_analisis ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-success">{{ $muestra->cumplimiento_tiempo_analisis ?? 'Cumple' }}</span>
                                        </td>
                                        <!-- REPORTE DE RESULTADOS -->
                                        <td>{{ $muestra->codigo_informe ?? 'N/A' }}</td>
                                        <td>{{ $muestra->fecha_emision ?? 'N/A' }}</td>
                                        <td>{{ $muestra->tiempo_servicio ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-success">{{ $muestra->cumplimiento_reporte ?? 'Cumple' }}</span>
                                        </td>
                                        <!-- DISPOSICIÓN FINAL -->
                                        <td>{{ $muestra->fecha_disposicion ?? 'N/A' }}</td>
                                        <td>{{ $muestra->responsable ?? 'N/A' }}</td>
                                        <!-- RESULTADOS DE LABORATORIO -->
                                        <td class="text-center align-middle">
                                            <div class="d-flex flex-column justify-content-center align-items-center" style="height: 100%; min-height: 40px;">
                                                @if(!empty($muestra->resultados_laboratorio))
                                                    <span class="text-primary fw-bold cursor-pointer" 
                                                          style="line-height: 1.2; font-size: 0.8rem; text-decoration: underline;"
                                                          onclick="abrirModalResultados({{ $muestra->id ?? $index }})"
                                                          data-bs-toggle="modal" 
                                                          data-bs-target="#modalResultadosLaboratorio"
                                                          title="Ver/Editar resultados">
                                                        {{ Str::limit($muestra->resultados_laboratorio, 30) }}
                                                    </span>
                                                @else
                                                    <span class="text-primary fw-bold cursor-pointer" 
                                                          style="line-height: 1.2; font-size: 0.9rem; text-decoration: underline;"
                                                          onclick="abrirModalResultados({{ $muestra->id ?? $index }})"
                                                          data-bs-toggle="modal" 
                                                          data-bs-target="#modalResultadosLaboratorio">
                                                        redactar informe
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                        <!-- DATOS DEL CLIENTE -->
                                        <td class="text-center align-middle">
                                            <div class="d-flex flex-column justify-content-center align-items-center" style="height: 100%; min-height: 40px;">
                                                <span class="text-primary fw-bold cursor-pointer" 
                                                      style="line-height: 1.2; font-size: 0.85rem; text-decoration: underline;"
                                                      onclick="abrirModalCliente({{ $muestra->id ?? $index }})"
                                                      data-bs-toggle="modal" 
                                                      data-bs-target="#modalCliente">
                                                    datos del cliente
                                                </span>
                                            </div>
                                        </td>
                                        <!-- DESVIACIONES -->
                                        <td class="text-center align-middle">
                                            <div class="d-flex flex-column justify-content-center align-items-center" style="height: 100%; min-height: 40px;">
                                                <span class="text-primary fw-bold cursor-pointer" 
                                                      style="line-height: 1.2; font-size: 0.85rem; text-decoration: underline;"
                                                      onclick="abrirModalDesviaciones({{ $muestra->id ?? $index }})"
                                                      data-bs-toggle="modal" 
                                                      data-bs-target="#modalDesviaciones">
                                                    editar desviaciones
                                                </span>
                                            </div>
                                        </td>
                                        <!-- OBSERVACIONES -->
                                        <td class="text-center align-middle">
                                            <div class="d-flex flex-column justify-content-center align-items-center" style="height: 100%; min-height: 40px;">
                                                <span class="text-primary fw-bold cursor-pointer" 
                                                      style="line-height: 1.2; font-size: 0.85rem; text-decoration: underline;"
                                                      onclick="abrirModalObservaciones({{ $muestra->id ?? $index }})"
                                                      data-bs-toggle="modal" 
                                                      data-bs-target="#modalObservaciones">
                                                    editar observaciones
                                                </span>
                                            </div>
                                        </td>
                                        <!-- REGLA DE DECISIÓN -->
                                        <td class="text-center align-middle">
                                            <div class="d-flex flex-column justify-content-center align-items-center" style="height: 100%; min-height: 40px;">
                                                <span class="text-primary fw-bold cursor-pointer" 
                                                      style="line-height: 1.2; font-size: 0.85rem; text-decoration: underline;"
                                                      onclick="abrirModalReglaDecision({{ $muestra->id ?? $index }})"
                                                      data-bs-toggle="modal" 
                                                      data-bs-target="#modalReglaDecision">
                                                    editar regla
                                                </span>
                                            </div>
                                        </td>
                                        <!-- VERSIÓN -->
                                        <td class="text-center align-middle">
                                            <div class="d-flex flex-column justify-content-center align-items-center" style="height: 100%; min-height: 40px;">
                                                <span class="text-primary fw-bold cursor-pointer" 
                                                      style="line-height: 1.2; font-size: 0.85rem; text-decoration: underline;"
                                                      onclick="abrirModalVersion({{ $muestra->id ?? $index }})"
                                                      data-bs-toggle="modal" 
                                                      data-bs-target="#modalVersion">
                                                    editar versión
                                                </span>
                                            </div>
                                        </td>
                                        <!-- CONTROL DEL SERVICIO -->
                                        <td>{{ $muestra->no_conformidades ?? '' }}</td>
                                        <td>{{ $muestra->observaciones ?? '' }}</td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('muestras.informe', $muestra->id ?? $index) }}" target="_blank" class="btn btn-primary btn-sm" data-tooltip="Imprimir informe">
                                                    <i class="fas fa-file-export"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    @endforelse
                        </tbody>
                    </table>
        </div>

                        <!-- Footer de la tabla + paginación -->
                        <div class="bg-light border-top lab-table-footer">
                            <div class="px-3 py-2 text-center text-muted small">
                                <i class="fas fa-info-circle me-1"></i>
                                @if(isset($muestras) && $muestras instanceof \Illuminate\Pagination\AbstractPaginator)
                                    @if($muestras->total() > 0)
                                        Viendo
                                        <strong>{{ $muestras->firstItem() }}</strong>–<strong>{{ $muestras->lastItem() }}</strong>
                                        de <strong>{{ number_format($muestras->total(), 0, ',', '.') }}</strong>
                                        @if($muestras->total() < ($estadisticasMuestras['total'] ?? 0))
                                            (coinciden con filtros; en el sistema hay {{ number_format($estadisticasMuestras['total'] ?? 0, 0, ',', '.') }})
                                        @endif
                                    @else
                                        Sin resultados con los filtros actuales.
                                    @endif
                                @else
                                    Mostrando {{ isset($muestras) ? count($muestras) : 0 }} registros.
                                @endif
                            </div>
                            @if(isset($muestras) && $muestras instanceof \Illuminate\Pagination\AbstractPaginator && $muestras->hasPages())
                                <div class="px-3 pb-2 d-flex flex-wrap justify-content-center align-items-center lab-pagination-bar">
                                    {{ $muestras->onEachSide(1)->links() }}
                                </div>
                            @endif
                            @if(isset($muestras) && $muestras instanceof \Illuminate\Pagination\AbstractPaginator)
                                <div class="px-3 pb-3 d-flex flex-wrap justify-content-center align-items-center">
                                    <form method="get" action="{{ route('admin.dashboard') }}" class="form-inline d-flex align-items-center flex-wrap justify-content-center lab-per-page-form">
                                        @foreach(request()->except(['page', 'per_page']) as $name => $value)
                                            @if(is_array($value))
                                                @foreach($value as $subKey => $subVal)
                                                    @if(is_int($subKey))
                                                        <input type="hidden" name="{{ $name }}[]" value="{{ $subVal }}">
                                                    @else
                                                        <input type="hidden" name="{{ $name }}[{{ $subKey }}]" value="{{ $subVal }}">
                                                    @endif
                                                @endforeach
                                            @else
                                                <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                                            @endif
                                        @endforeach
                                        <label for="per_page_select" class="mb-0 mr-2 small text-muted">Registros por página</label>
                                        <select name="per_page" id="per_page_select" class="form-control form-control-sm" onchange="this.form.submit()">
                                            @foreach([15, 25, 50, 100] as $n)
                                                <option value="{{ $n }}" {{ (int) request('per_page', 25) === $n ? 'selected' : '' }}>{{ $n }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        </main>

    <!-- Modal para Selector de Fechas -->
    <div class="modal fade" id="dateTimeModal" tabindex="-1" aria-labelledby="dateTimeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="dateTimeModalLabel">Seleccionar Fecha de Colección</h5>
                    <button type="button" class="btn-close-custom" onclick="closeModal(this.closest('.modal').id)" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- Sección de Fechas (Izquierda) -->
                        <div class="col-md-6">
                            <h6 class="mb-3">Selección de Fechas</h6>
                            
                            <!-- Campos de Fecha -->
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label class="form-label small">Fecha Inicio</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="fechaInicio" placeholder="DD/MM/AAAA" readonly>
                                        <span class="input-group-text">
                                            <i class="fas fa-calendar-alt"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small">Fecha Finalización</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="fechaFin" placeholder="DD/MM/AAAA" readonly>
                                        <span class="input-group-text">
                                            <i class="fas fa-calendar-alt"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Calendario -->
                            <div class="calendar-container">
                                <div class="calendar-header d-flex justify-content-between align-items-center mb-3">
                                    <div class="d-flex align-items-center">
                                        <span id="currentMonth">Septiembre 2025</span>
                                        <i class="fas fa-chevron-down ms-2 text-muted"></i>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-sm btn-outline-secondary" id="prevMonth">
                                            <i class="fas fa-chevron-left"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-secondary" id="nextMonth">
                                            <i class="fas fa-chevron-right"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="calendar-grid">
                                    <div class="calendar-weekdays">
                                        <div class="weekday">Dom</div>
                                        <div class="weekday">Lun</div>
                                        <div class="weekday">Mar</div>
                                        <div class="weekday">Mié</div>
                                        <div class="weekday">Jue</div>
                                        <div class="weekday">Vie</div>
                                        <div class="weekday">Sáb</div>
                                    </div>
                                    <div class="calendar-days" id="calendarDays">
                                        <!-- Los días se generarán con JavaScript -->
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Sección de Horas (Derecha) -->
                        <div class="col-md-6">
                            <h6 class="mb-3">Selección de Horas</h6>
                            
                            <!-- Campos de Hora -->
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label class="form-label small">Hora Inicio</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="horaInicio" value="00:00" readonly>
                                        <span class="input-group-text">
                                            <i class="fas fa-clock"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small">Hora Finalización</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="horaFin" value="23:59" readonly>
                                        <span class="input-group-text">
                                            <i class="fas fa-clock"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Selectores de Hora -->
                            <div class="row">
                                <div class="col-6">
                                    <label class="form-label small">Hora Inicio</label>
                                    <div class="time-selector" id="horaInicioList">
                                        <!-- Las horas se generarán con JavaScript -->
                                    </div>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small">Hora Finalización</label>
                                    <div class="time-selector" id="horaFinList">
                                        <!-- Las horas se generarán con JavaScript -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Mensaje informativo -->
                    <div class="mt-3 text-center">
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Elija un período de fecha de hasta 3 meses
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal(this.closest('.modal').id)">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="aplicarFiltroFecha()">
                        <i class="fas fa-filter me-1"></i>Aplicar Filtro
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Filtro de Código de Muestra -->
    <div class="modal fade" id="codigoMuestraModal" tabindex="-1" aria-labelledby="codigoMuestraModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="codigoMuestraModalLabel">Filtrar por Código de Muestra</h5>
                    <button type="button" class="btn-close-custom" onclick="closeModal(this.closest('.modal').id)" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="codigoMuestraInput" class="form-label fw-bold">Ingrese el código de muestra:</label>
                                <input type="text" class="form-control form-control-lg" id="codigoMuestraInput" 
                                       placeholder="Filtrar por código de muestra" 
                                       style="border: 2px solid #184866; border-radius: 8px;">
                            </div>
                            
                            <!-- Sugerencias de códigos (opcional) -->
                            <div class="suggestions-container" id="codigoSuggestions" style="display: none;">
                                <h6 class="text-muted mb-2">Sugerencias:</h6>
                                <div class="list-group">
                                    <!-- Las sugerencias se generarán dinámicamente -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('codigoMuestraModal')">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="applyCodigoFilter">Aplicar Filtro</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Filtro de Número de Muestra -->
    <div class="modal fade" id="numeroMuestraModal" tabindex="-1" aria-labelledby="numeroMuestraModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="numeroMuestraModalLabel">Filtrar por Código de Informe</h5>
                    <button type="button" class="btn-close-custom" onclick="closeModal(this.closest('.modal').id)" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="numeroMuestraInput" class="form-label fw-bold">Ingrese el Código de Informe:</label>
                                <input type="text" class="form-control form-control-lg" id="numeroMuestraInput"
                                       placeholder="Filtrar por Código de Informe" 
                                       style="border: 2px solid #184866; border-radius: 8px;">
                            </div>
                            
                            <!-- Sugerencias de números (opcional) -->
                            <div class="suggestions-container" id="numeroSuggestions" style="display: none;">
                                <h6 class="text-muted mb-2">Sugerencias:</h6>
                                <div class="list-group">
                                    <!-- Las sugerencias se generarán dinámicamente -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('numeroMuestraModal')">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="applyNumeroFilter">Aplicar Filtro</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Filtro de Propuesta Comercial -->
    <div class="modal fade" id="propuestaComercialModal" tabindex="-1" aria-labelledby="propuestaComercialModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="propuestaComercialModalLabel">Filtrar por Propuesta Comercial</h5>
                    <button type="button" class="btn-close-custom" onclick="closeModal(this.closest('.modal').id)" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="propuestaComercialInput" class="form-label fw-bold text-dark">Introduzca un número de propuesta:</label>
                                <input type="text" class="form-control form-control-lg" id="propuestaComercialInput" 
                                       placeholder="Filtrar por número de propuesta" 
                                       style="border: 1px solid #dee2e6; border-radius: 8px;">
                            </div>
                            
                            <!-- Sugerencias de propuestas (opcional) -->
                            <div class="suggestions-container" id="propuestaSuggestions" style="display: none;">
                                <h6 class="text-muted mb-2">Sugerencias:</h6>
                                <div class="list-group">
                                    <!-- Las sugerencias se generarán dinámicamente -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal(this.closest('.modal').id)">Cancelar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Filtro de Identificación -->
    <div class="modal fade" id="identificacionModal" tabindex="-1" aria-labelledby="identificacionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="identificacionModalLabel">Filtrar por Identificación</h5>
                    <button type="button" class="btn-close-custom" onclick="closeModal(this.closest('.modal').id)" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="identificacionInput" class="form-label fw-bold text-dark">Ingrese una identificación de muestra:</label>
                                <input type="text" class="form-control form-control-lg" id="identificacionInput" 
                                       placeholder="Filtrar por identificación de muestra" 
                                       style="border: 1px solid #dee2e6; border-radius: 8px;">
                            </div>
                            
                            <!-- Sugerencias de identificaciones (opcional) -->
                            <div class="suggestions-container" id="identificacionSuggestions" style="display: none;">
                                <h6 class="text-muted mb-2">Sugerencias:</h6>
                                <div class="list-group">
                                    <!-- Las sugerencias se generarán dinámicamente -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal(this.closest('.modal').id)">Cancelar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Filtro de Tipo de Muestra -->
    <div class="modal fade" id="tipoMuestraModal" tabindex="-1" aria-labelledby="tipoMuestraModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tipoMuestraModalLabel">Filtrar por Tipo de Muestra</h5>
                    <button type="button" class="btn-close-custom" onclick="closeModal(this.closest('.modal').id)" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="tipoMuestraInput" class="form-label fw-bold text-dark">Ingrese el tipo de muestra:</label>
                                <input type="text" class="form-control form-control-lg" id="tipoMuestraInput" 
                                       placeholder="Filtrar por tipo de muestra" 
                                       style="border: 1px solid #dee2e6; border-radius: 8px;">
                            </div>
                            
                            <!-- Sugerencias de tipos (opcional) -->
                            <div class="suggestions-container" id="tipoSuggestions" style="display: none;">
                                <h6 class="text-muted mb-2">Sugerencias:</h6>
                                <div class="list-group">
                                    <!-- Las sugerencias se generarán dinámicamente -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('tipoMuestraModal')">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="applyTipoFilter">Aplicar Filtro</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Filtro de Conclusión -->
    <div class="modal fade" id="conclusionModal" tabindex="-1" aria-labelledby="conclusionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="conclusionModalLabel">Filtrar por Conclusión</h5>
                    <button type="button" class="btn-close-custom" onclick="closeModal(this.closest('.modal').id)" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="conclusionInput" class="form-label fw-bold text-dark">Ingrese el conclusión de muestra:</label>
                                <input type="text" class="form-control form-control-lg" id="conclusionInput" 
                                       placeholder="Filtrar por conclusión de muestra" 
                                       style="border: 1px solid #dee2e6; border-radius: 8px;">
                            </div>
                            
                            <!-- Sugerencias de conclusiones (opcional) -->
                            <div class="suggestions-container" id="conclusionSuggestions" style="display: none;">
                                <h6 class="text-muted mb-2">Sugerencias:</h6>
                                <div class="list-group">
                                    <!-- Las sugerencias se generarán dinámicamente -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal(this.closest('.modal').id)">Cancelar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Filtro de Estado de la Muestra -->
    <div class="modal fade" id="estadoMuestraModal" tabindex="-1" aria-labelledby="estadoMuestraModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="estadoMuestraModalLabel">Filtrar por Estado de la Muestra</h5>
                    <button type="button" class="btn-close-custom" onclick="closeModal(this.closest('.modal').id)" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <!-- Campo de búsqueda -->
                            <div class="mb-3">
                                <input type="text" class="form-control" id="estadoSearchInput" 
                                       placeholder="Filtrar por estado de la muestra" 
                                       style="border: 1px solid #dee2e6; border-radius: 8px;">
                            </div>
                            
                            <!-- Lista de opciones con checkboxes -->
                            <div class="estado-options" id="estadoOptions">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" value="Recibida" id="estadoRecibida">
                                    <label class="form-check-label" for="estadoRecibida">
                                        Recibida
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" value="En Análisis" id="estadoEnAnalisis">
                                    <label class="form-check-label" for="estadoEnAnalisis">
                                        En Análisis
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" value="Finalizada" id="estadoFinalizada">
                                    <label class="form-check-label" for="estadoFinalizada">
                                        Finalizada
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" value="Publicada" id="estadoPublicada">
                                    <label class="form-check-label" for="estadoPublicada">
                                        Publicada
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Botones de selección rápida -->
                            <div class="mt-3">
                                <button type="button" class="btn btn-sm btn-outline-primary me-2" id="selectAllEstados">Seleccionar Todo</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="clearAllEstados">Limpiar Todo</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal(this.closest('.modal').id)">Cancelar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Filtro de Grupo de Muestra -->
    <div class="modal fade" id="grupoMuestraModal" tabindex="-1" aria-labelledby="grupoMuestraModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="grupoMuestraModalLabel">Filtrar por Grupo de Muestra</h5>
                    <button type="button" class="btn-close-custom" onclick="closeModal(this.closest('.modal').id)" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="grupoMuestraInput" class="form-label fw-bold text-dark">Introduzca un número de grupo:</label>
                                <input type="text" class="form-control form-control-lg" id="grupoMuestraInput" 
                                       placeholder="Filtrar por número de grupo" 
                                       style="border: 1px solid #dee2e6; border-radius: 8px;">
                            </div>
                            
                            <!-- Sugerencias de grupos (opcional) -->
                            <div class="suggestions-container" id="grupoSuggestions" style="display: none;">
                                <h6 class="text-muted mb-2">Sugerencias:</h6>
                                <div class="list-group">
                                    <!-- Las sugerencias se generarán dinámicamente -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal(this.closest('.modal').id)">Cancelar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Filtro de Archivos -->
    <div class="modal fade" id="archivosModal" tabindex="-1" aria-labelledby="archivosModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="archivosModalLabel">Filtrar por Archivos</h5>
                    <button type="button" class="btn-close-custom" onclick="closeModal(this.closest('.modal').id)" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <h6 class="fw-bold text-dark mb-3">Ver por:</h6>
                            
                            <!-- Opciones de radio buttons -->
                            <div class="archivo-options" id="archivoOptions">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="archivoOption" value="Archivos descargados" id="archivoDescargados">
                                    <label class="form-check-label" for="archivoDescargados">
                                        Archivos descargados
                                    </label>
                                </div>
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="archivoOption" value="Archivos no descargados" id="archivoNoDescargados">
                                    <label class="form-check-label" for="archivoNoDescargados">
                                        Archivos no descargados
                                    </label>
                                </div>
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="archivoOption" value="Muestras con archivos" id="muestrasConArchivos">
                                    <label class="form-check-label" for="muestrasConArchivos">
                                        Muestras con archivos
                                    </label>
                                </div>
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="archivoOption" value="Muestras sin archivos" id="muestrasSinArchivos">
                                    <label class="form-check-label" for="muestrasSinArchivos">
                                        Muestras sin archivos
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal(this.closest('.modal').id)">Cancelar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Exportación -->
    <div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exportModalLabel">
                        <i class="fas fa-download text-success me-2"></i>Exportar Muestras Seleccionadas
                    </h5>
                    <button type="button" class="btn-close-custom" onclick="closeModal(this.closest('.modal').id)" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <!-- Información de selección -->
                            <div class="alert alert-info d-flex align-items-center mb-4">
                                <i class="fas fa-info-circle me-2"></i>
                                <div>
                                    <strong>Muestras seleccionadas:</strong> <span id="selectedCount">0</span>
                                    <div class="small text-muted mt-1" id="selectedSamples"></div>
                                </div>
                            </div>

                            <!-- Opciones de formato -->
                            <h6 class="fw-bold text-dark mb-3">Seleccione el formato de exportación:</h6>
                            
                            <div class="row">
                                <!-- PDF -->
                                <div class="col-md-6 mb-3">
                                    <div class="card h-100 export-option" data-format="pdf">
                                        <div class="card-body text-center p-4">
                                            <div class="mb-3">
                                                <i class="fas fa-file-pdf text-danger" style="font-size: 3rem;"></i>
                                            </div>
                                            <h6 class="card-title">PDF</h6>
                                            <p class="card-text small text-muted">
                                                Documento PDF con formato profesional para impresión y presentación
                                            </p>
                                            <div class="mt-3">
                                                <button class="btn btn-outline-danger btn-sm" onclick="exportSamples('pdf')">
                                                    <i class="fas fa-download me-1"></i>Descargar PDF
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Excel -->
                                <div class="col-md-6 mb-3">
                                    <div class="card h-100 export-option" data-format="excel">
                                        <div class="card-body text-center p-4">
                                            <div class="mb-3">
                                                <i class="fas fa-file-excel text-success" style="font-size: 3rem;"></i>
                                            </div>
                                            <h6 class="card-title">Excel</h6>
                                            <p class="card-text small text-muted">
                                                Hoja de cálculo Excel para análisis y manipulación de datos
                                            </p>
                                            <div class="mt-3">
                                                <button class="btn btn-outline-success btn-sm" onclick="exportSamples('excel')">
                                                    <i class="fas fa-download me-1"></i>Descargar Excel
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Opciones avanzadas -->
                            <div class="mt-4">
                                <h6 class="fw-bold text-dark mb-3">Opciones de exportación:</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="includeCharts" checked>
                                            <label class="form-check-label" for="includeCharts">
                                                Incluir gráficos y estadísticas
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="includeDetails" checked>
                                            <label class="form-check-label" for="includeDetails">
                                                Incluir detalles completos
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="includeFilters">
                                            <label class="form-check-label" for="includeFilters">
                                                Incluir filtros aplicados
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="includeMetadata" checked>
                                            <label class="form-check-label" for="includeMetadata">
                                                Incluir metadatos del sistema
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal(this.closest('.modal').id)">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="exportSamples('both')">
                        <i class="fas fa-download me-1"></i>Exportar Ambos Formatos
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Desviaciones -->
    <div class="modal fade" id="modalDesviaciones" tabindex="-1" aria-labelledby="modalDesviacionesLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="modalDesviacionesLabel"><i class="fas fa-exclamation-triangle me-2"></i>Editar Desviaciones</h5>
                    <button type="button" class="btn-close" onclick="closeModal(this.closest('.modal').id)" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formDesviaciones">
                        <input type="hidden" id="desviaciones_muestra_id">
                        <div class="mb-3">
                            <label for="desviaciones_texto" class="form-label"><strong>Desviaciones:</strong></label>
                            <textarea class="form-control" id="desviaciones_texto" rows="8" 
                                      placeholder="El laboratorio de análisis ambiental, no se hace responsable de cualquier desviación relacionada a los parámetro (s) (citar parámetro(s)), Que puedan surgir como consecuencia del incumplimiento de alguna de las especificaciones dadas para variable(s) de la muestra."></textarea>
                            <div class="form-text">Este texto aparecerá en el informe PDF en la sección de Desviaciones.</div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal(this.closest('.modal').id)"><i class="fas fa-times me-1"></i>Cancelar</button>
                    <button type="button" class="btn btn-warning" onclick="guardarDesviaciones()">
                        <i class="fas fa-save me-1"></i>Guardar Desviaciones
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Observaciones -->
    <div class="modal fade" id="modalObservaciones" tabindex="-1" aria-labelledby="modalObservacionesLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-secondary text-white">
                    <h5 class="modal-title" id="modalObservacionesLabel"><i class="fas fa-clipboard-list me-2"></i>Editar Observaciones</h5>
                    <button type="button" class="btn-close btn-close-white" onclick="closeModal(this.closest('.modal').id)" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formObservaciones">
                        <input type="hidden" id="observaciones_muestra_id">
                        <div class="mb-3">
                            <label for="observaciones_personalizadas" class="form-label"><strong>Observaciones:</strong></label>
                            <textarea class="form-control" id="observaciones_personalizadas" rows="12" 
                                      placeholder="1. Los parámetros pH, oxígeno disuelto y conductividad se midieron in situ

*DBO5: Los valores reportados para la DBO5 corresponden a ensayos de inhibición de nitrificación con TCMP. Por tanto se corresponden a la DBO carbonácea (CDBO5)

Las muestras fisicoquímicas serán descartadas por el laboratorio 4 días después de entregado el informe, las microbiológicas se descartarán después de su procesamiento.

Los resultados de los análisis de laboratorio reportados en este documento fueron realizados en las instalaciones del LAA, a excepción de los parámetros in situ.

La incertidumbre de los métodos solo será reportada cuando el cliente así lo solicite o cuando ésta afecte al cumplimiento con los límites de una especificación

Los análisis se realizaron conforme a las referencias normativas relacionadas en el capítulo 3. ítem &quot;Método utilizado&quot;."></textarea>
                            <div class="form-text">Este texto aparecerá en el informe PDF en la sección de Observaciones.</div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal(this.closest('.modal').id)"><i class="fas fa-times me-1"></i>Cancelar</button>
                    <button type="button" class="btn btn-secondary" onclick="guardarObservaciones()">
                        <i class="fas fa-save me-1"></i>Guardar Observaciones
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Regla de Decisión -->
    <div class="modal fade" id="modalReglaDecision" tabindex="-1" aria-labelledby="modalReglaDecisionLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="modalReglaDecisionLabel"><i class="fas fa-gavel me-2"></i>Editar Regla de Decisión</h5>
                    <button type="button" class="btn-close btn-close-white" onclick="closeModal(this.closest('.modal').id)" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formReglaDecision">
                        <input type="hidden" id="regla_decision_muestra_id">
                        <div class="mb-3">
                            <label for="regla_decision_texto" class="form-label"><strong>Regla de Decisión:</strong></label>
                            <textarea class="form-control" id="regla_decision_texto" rows="15" 
                                      placeholder="De acuerdo con los requisitos de la norma NTC-ISO/IEC 17025:2017, nuestro laboratorio informa sobre la gestión de la incertidumbre de la medición al declarar la conformidad de los resultados.

a) Declaración de Conformidad: La columna &quot;Declaración de conformidad&quot; en nuestros informes indica si los resultados de los parámetros analizados cumplen o no con los valores de referencia establecidos, considerando la incertidumbre de medición asociada, cuando no el valor de referencia no se haya definido como un valor numerico establecido (Analisis y Reporte), la declaración de conformidad no es aplicable.

b) Regla de Decisión: La regla de decisión aplicada es la de Aceptación Simple, conforme a la guía ILAC-G8:09/2019. Esta regla se implementa con un bajo riesgo de aceptación falsa (probabilidad de aceptación falsa, PFA, menor al 50%).

c) Anexo para Límites Críticos: Cuando los resultados experimentales se aproximan a los límites normativos, un anexo gráfico será adjuntado (Representación gráfica para aplicación de la regla de decisión, F-MA-111). Este anexo detallará el nivel de riesgo, cuantificando la probabilidad de aceptación o rechazo incorrecto, dado que la incertidumbre de la medición podría afectar la determinación inequívoca de la conformidad."></textarea>
                            <div class="form-text">Este texto aparecerá en el informe PDF en la sección de Regla de Decisión.</div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal(this.closest('.modal').id)"><i class="fas fa-times me-1"></i>Cancelar</button>
                    <button type="button" class="btn btn-danger" onclick="guardarReglaDecision()">
                        <i class="fas fa-save me-1"></i>Guardar Regla de Decisión
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Versión -->
    <div class="modal fade" id="modalVersion" tabindex="-1" aria-labelledby="modalVersionLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="modalVersionLabel"><i class="fas fa-code-branch me-2"></i>Editar Versión</h5>
                    <button type="button" class="btn-close btn-close-white" onclick="closeModal(this.closest('.modal').id)" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formVersion">
                        <input type="hidden" id="version_muestra_id">
                        <div class="mb-3">
                            <label for="version_texto" class="form-label"><strong>Información de Versión:</strong></label>
                            <textarea class="form-control" id="version_texto" rows="6" 
                                      placeholder="Versión xx: Esta versión reemplaza a la versión xx del llab xxxx con fecha aaaa-mm-dd."></textarea>
                            <div class="form-text">Este texto aparecerá en el informe PDF en la sección de Versión.</div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal(this.closest('.modal').id)"><i class="fas fa-times me-1"></i>Cancelar</button>
                    <button type="button" class="btn btn-success" onclick="guardarVersion()">
                        <i class="fas fa-save me-1"></i>Guardar Versión
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Resultados de Laboratorio -->
    <div class="modal fade" id="modalResultadosLaboratorio" tabindex="-1" aria-labelledby="modalResultadosLaboratorioLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="modalResultadosLaboratorioLabel">
                            <i class="fas fa-flask me-2"></i>Resultados de Laboratorio
                        </h5>
                        <button type="button" class="btn-close btn-close-white" onclick="cerrarModalResultados()" aria-label="Close"></button>
                    </div>
                <div class="modal-body">
                    <form id="formResultadosLaboratorio">
                        <input type="hidden" id="muestra_id" name="muestra_id">
                        
                        <!-- Información de la muestra -->
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Muestra:</strong> <span id="codigo_muestra_modal"></span>
                        </div>

                        <!-- Nota sobre métodos analíticos -->
                        <div class="alert alert-light border">
                            <small class="text-muted">
                                <strong>Métodos Analíticos:</strong> Basados en el Standard Methods for the Examination of Water and Wastewater 24TH Edition.
                            </small>
                        </div>

                        <!-- Tabla de resultados -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm">
                                <thead class="table-dark">
                                    <tr>
                                        <th style="width: 12%;">Fecha Análisis<br><small>aaaa-mm-dd</small></th>
                                        <th style="width: 15%;">PARÁMETRO</th>
                                        <th style="width: 10%;">UNIDADES</th>
                                        <th style="width: 15%;">MÉTODO UTILIZADO</th>
                                        <th style="width: 12%;">VALOR DE REFERENCIA</th>
                                        <th style="width: 15%;">IDENTIFICACIÓN DE LA MUESTRA</th>
                                        <th style="width: 8%;">± Incertidumbre</th>
                                        <th style="width: 13%;">Declaración de Conformidad</th>
                                    </tr>
                                </thead>
                                <tbody id="tablaResultados">
                                    <!-- Las filas se generarán dinámicamente -->
                                </tbody>
                            </table>
                        </div>

                        <!-- Botones para agregar/quitar filas -->
                        <div class="d-flex justify-content-between mt-3">
                            <button type="button" class="btn btn-success btn-sm" onclick="agregarFilaResultado()">
                                <i class="fas fa-plus me-1"></i>Agregar Parámetro
                            </button>
                            <button type="button" class="btn btn-danger btn-sm" onclick="eliminarUltimaFila()">
                                <i class="fas fa-minus me-1"></i>Eliminar Último
                            </button>
                        </div>
                    </form>
                </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeModal(this.closest('.modal').id)"><i class="fas fa-times me-1"></i>Cancelar</button>
                        <button type="button" class="btn btn-primary" onclick="guardarResultadosLaboratorio()">
                            <i class="fas fa-save me-1"></i>Guardar Resultados
                    </button>
                </div>
            </div>
        </div>
    </div>

    </div>{{-- .container-fluid --}}
@endsection

@section('adminlte_js')
<script>
// Función para mostrar notificaciones personalizadas (fuera de document.ready para uso global)
function mostrarNotificacion(mensaje, tipo = 'info') {
    const tipos = {
        'success': { icono: 'fa-check-circle', color: '#28a745', titulo: 'Sistema LAAB' },
        'error': { icono: 'fa-exclamation-circle', color: '#dc3545', titulo: 'Sistema LAAB' },
        'warning': { icono: 'fa-exclamation-triangle', color: '#ffc107', titulo: 'Sistema LAAB' },
        'info': { icono: 'fa-info-circle', color: '#17a2b8', titulo: 'Sistema LAAB' }
    };
    
    const config = tipos[tipo] || tipos.info;
    
    // Crear el elemento de notificación
    const toast = document.createElement('div');
    toast.className = 'custom-toast';
    toast.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: white;
        border-left: 4px solid ${config.color};
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        border-radius: 8px;
        padding: 16px 20px;
        min-width: 300px;
        max-width: 400px;
        z-index: 9999;
        animation: slideIn 0.3s ease-out;
        display: flex;
        align-items: center;
        gap: 12px;
    `;
    
    toast.innerHTML = `
        <i class="fas ${config.icono}" style="color: ${config.color}; font-size: 24px;"></i>
        <div style="flex: 1;">
            <div style="font-weight: 600; color: #333; margin-bottom: 4px;">${config.titulo}</div>
            <div style="color: #666; font-size: 14px;">${mensaje}</div>
        </div>
        <button onclick="this.parentElement.remove()" style="background: none; border: none; color: #999; cursor: pointer; font-size: 20px; padding: 0; line-height: 1;">
            ×
        </button>
    `;
    
    document.body.appendChild(toast);
    
    // Remover automáticamente después de 4 segundos
    setTimeout(() => {
        toast.style.animation = 'slideOut 0.3s ease-out';
        setTimeout(() => toast.remove(), 300);
    }, 4000);
}

// Agregar estilos de animación
if (!document.getElementById('toast-animations')) {
    const style = document.createElement('style');
    style.id = 'toast-animations';
    style.textContent = `
        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }
        .custom-toast:hover {
            box-shadow: 0 6px 16px rgba(0,0,0,0.2);
        }
    `;
    document.head.appendChild(style);
}

$(document).ready(function() {
    // Inicializar filtros
    initializeCodigoMuestraFilter();
    initializeNumeroMuestraFilter();
    initializeTipoMuestraFilter();
    
    // Control simple del dropdown de filtros
    let filtersDropdownOpen = false;
    
    // Función para abrir dropdown
    function openFiltersDropdown() {
        $('#filtersDropdown').next('.dropdown-menu').addClass('show').show();
        filtersDropdownOpen = true;
    }
    
    // Función para cerrar dropdown
    function closeFiltersDropdown() {
        $('#filtersDropdown').next('.dropdown-menu').removeClass('show').hide();
        filtersDropdownOpen = false;
    }
    
    // Manejar clic en el botón de filtros
    $('#filtersDropdown').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        if (filtersDropdownOpen) {
            closeFiltersDropdown();
        } else {
            openFiltersDropdown();
        }
    });
    
    // Prevenir que el dropdown se cierre al hacer clic dentro
    $('.dropdown-menu').on('click', function(e) {
        e.stopPropagation();
    });
    
    // Manejar elementos de filtro
    $('.filter-item').on('click', function(e) {
        e.stopPropagation();
        
        var filterType = $(this).data('filter');
        
        // Abrir modales
        if (filterType === 'fecha-coleccion') {
            $('#dateTimeModal').modal('show');
            initializeDateTimePicker('fecha-coleccion');
        } else if (filterType === 'fecha-recepcion') {
            $('#dateTimeModal').modal('show');
            initializeDateTimePicker('fecha-recepcion');
        } else if (filterType === 'fecha-publicacion') {
            $('#dateTimeModal').modal('show');
            initializeDateTimePicker('fecha-publicacion');
        } else if (filterType === 'fecha-estado') {
            $('#dateTimeModal').modal('show');
            initializeDateTimePicker('fecha-estado');
        } else if (filterType === 'codigo-muestra') {
            $('#codigoMuestraModal').modal('show');
        } else if (filterType === 'numero-muestra') {
            $('#numeroMuestraModal').modal('show');
        } else if (filterType === 'propuesta-comercial') {
            // filtro removido
        } else if (filterType === 'identificacion') {
            // filtro removido
        } else if (filterType === 'tipo-muestra') {
            $('#tipoMuestraModal').modal('show');
        } else if (filterType === 'conclusion') {
            // filtro removido
        } else if (filterType === 'estado-muestra') {
            // filtro removido
        } else if (filterType === 'grupo-muestra') {
            // filtro removido
        } else if (filterType === 'archivos') {
            // filtro removido
        }
    });
    
    // Cerrar dropdown cuando se hace clic fuera
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#filtersDropdown').length && !$(e.target).closest('#filtersDropdown').next('.dropdown-menu').length && filtersDropdownOpen) {
            closeFiltersDropdown();
        }
    });
    
    // Los modales ya no reabren automáticamente el dropdown
    
    // Manejar botones de cerrar dropdown
    $('#closeFiltersDropdown').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        closeFiltersDropdown();
    });
    
    $('#cancelFiltersDropdown').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        closeFiltersDropdown();
    });
    
    
    // Manejar tabs dentro del dropdown - PERMITIR FUNCIONALIDAD
    $('#filterTabs button[data-bs-toggle="tab"]').on('click', function(e) {
        e.stopPropagation(); // Prevenir que se cierre el dropdown
        e.preventDefault();
        var target = $(this).data('bs-target');
        $('#filterTabsContent .tab-pane').removeClass('show active');
        $(target).addClass('show active');
        $('#filterTabs .nav-link').removeClass('active');
        $(this).addClass('active');
    });
});

// Función para inicializar el selector de fechas y horas
function initializeDateTimePicker(filterType) {
    var currentDate = new Date();
    var currentMonth = currentDate.getMonth();
    var currentYear = currentDate.getFullYear();
    
    // Actualizar título del modal según el tipo de filtro
    var modalTitle = '';
    switch(filterType) {
        case 'fecha-coleccion':
            modalTitle = 'Seleccionar Fecha de Colección';
            break;
        case 'fecha-recepcion':
            modalTitle = 'Seleccionar Fecha de Recepción';
            break;
        case 'fecha-publicacion':
            modalTitle = 'Seleccionar Fecha de Publicación';
            break;
        default:
            modalTitle = 'Seleccionar Fecha';
    }
    $('#dateTimeModalLabel').text(modalTitle);
    
    // Generar calendario
    generateCalendar(currentMonth, currentYear);
    
    // Generar lista de horas
    generateTimeList('horaInicioList', '00:00');
    generateTimeList('horaFinList', '23:59');
    
    // Event listeners para navegación del calendario
    $('#prevMonth').on('click', function() {
        currentMonth--;
        if (currentMonth < 0) {
            currentMonth = 11;
            currentYear--;
        }
        generateCalendar(currentMonth, currentYear);
    });
    
    $('#nextMonth').on('click', function() {
        currentMonth++;
        if (currentMonth > 11) {
            currentMonth = 0;
            currentYear++;
        }
        generateCalendar(currentMonth, currentYear);
    });
    
    // Event listener para aplicar filtro
    $('#applyDateFilter').on('click', function() {
        var fechaInicio = $('#fechaInicio').val();
        var fechaFin = $('#fechaFin').val();
        var horaInicio = $('#horaInicio').val();
        var horaFin = $('#horaFin').val();
        
        if (fechaInicio && fechaFin) {
            // Aplicar filtro real según el tipo
            var filtros = {};
            switch(filterType) {
                case 'fecha-coleccion':
                    filtros['fecha_coleccion_desde'] = fechaInicio;
                    filtros['fecha_coleccion_hasta'] = fechaFin;
                    break;
                case 'fecha-recepcion':
                    filtros['fecha_asig_desde'] = fechaInicio;
                    filtros['fecha_asig_hasta'] = fechaFin;
                    break;
                case 'fecha-publicacion':
                    filtros['fecha_emision_desde'] = fechaInicio;
                    filtros['fecha_emision_hasta'] = fechaFin;
                    break;
                default:
                    filtros['fecha_ins_desde'] = fechaInicio;
                    filtros['fecha_ins_hasta'] = fechaFin;
            }
            aplicarMultiplesFiltros(filtros);
            $('#dateTimeModal').modal('hide');
        } else {
            mostrarNotificacion('Por favor seleccione un rango de fechas', 'warning');
        }
    });
}

// Función para generar el calendario
function generateCalendar(month, year) {
    var monthNames = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                     'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
    
    $('#currentMonth').text(monthNames[month] + ' ' + year);
    
    var firstDay = new Date(year, month, 1);
    var lastDay = new Date(year, month + 1, 0);
    var startDate = new Date(firstDay);
    startDate.setDate(startDate.getDate() - firstDay.getDay());
    
    var calendarDays = $('#calendarDays');
    calendarDays.empty();
    
    // Generar días del mes anterior
    for (var i = 0; i < firstDay.getDay(); i++) {
        var day = new Date(startDate);
        day.setDate(day.getDate() + i);
        calendarDays.append('<div class="calendar-day other-month">' + day.getDate() + '</div>');
    }
    
    // Generar días del mes actual
    for (var day = 1; day <= lastDay.getDate(); day++) {
        calendarDays.append('<div class="calendar-day" data-day="' + day + '">' + day + '</div>');
    }
    
    // Generar días del mes siguiente
    var remainingDays = 42 - (firstDay.getDay() + lastDay.getDate());
    for (var i = 1; i <= remainingDays; i++) {
        calendarDays.append('<div class="calendar-day other-month">' + i + '</div>');
    }
    
    // Event listeners para selección de días
    $('.calendar-day:not(.other-month)').on('click', function() {
        $('.calendar-day').removeClass('selected');
        $(this).addClass('selected');
        
        var day = $(this).data('day');
        var dateStr = day.toString().padStart(2, '0') + '/' + (month + 1).toString().padStart(2, '0') + '/' + year;
        
        if (!$('#fechaInicio').val()) {
            $('#fechaInicio').val(dateStr);
        } else if (!$('#fechaFin').val()) {
            $('#fechaFin').val(dateStr);
        } else {
            $('#fechaInicio').val(dateStr);
            $('#fechaFin').val('');
        }
    });
}

// Función para generar lista de horas
function generateTimeList(containerId, selectedTime) {
    var container = $('#' + containerId);
    container.empty();
    
    for (var hour = 0; hour < 24; hour++) {
        var timeStr = hour.toString().padStart(2, '0') + ':00';
        var isSelected = timeStr === selectedTime ? 'selected' : '';
        container.append('<div class="time-option ' + isSelected + '" data-time="' + timeStr + '">' + timeStr + '</div>');
    }
    
    // Event listeners para selección de hora
    container.find('.time-option').on('click', function() {
        container.find('.time-option').removeClass('selected');
        $(this).addClass('selected');
        
        var time = $(this).data('time');
        if (containerId === 'horaInicioList') {
            $('#horaInicio').val(time);
        } else {
            $('#horaFin').val(time);
        }
    });
}

// Función para aplicar filtro real al servidor
function aplicarFiltro(tipoFiltro, valor) {
    console.log('Función aplicarFiltro llamada con:', tipoFiltro, valor);
    
    try {
        // Crear URL con parámetros de filtro
        var url = new URL(window.location.href);
        url.searchParams.set(tipoFiltro, valor);
        
        console.log('URL generada:', url.toString());
        
        // Mostrar indicador de carga
        mostrarNotificacion('Aplicando filtro...', 'info');
        
        // Redirigir a la URL con filtros
        console.log('Redirigiendo a:', url.toString());
        window.location.href = url.toString();
    } catch (error) {
        console.error('Error en aplicarFiltro:', error);
        mostrarNotificacion('Error al aplicar filtro', 'error');
    }
}

// Función para aplicar múltiples filtros a la vez
function aplicarMultiplesFiltros(filtros) {
    var url = new URL(window.location.href);
    
    // Agregar todos los filtros a la URL
    for (var key in filtros) {
        if (filtros[key]) {
            url.searchParams.set(key, filtros[key]);
        }
    }
    
    // Mostrar indicador de carga
    mostrarNotificacion('Aplicando filtros...', 'info');
    
    // Redirigir a la URL con filtros
    window.location.href = url.toString();
}

// Función para limpiar todos los filtros
function limpiarFiltros() {
    var url = new URL(window.location.href);
    
    // Limpiar todos los parámetros de filtro
    var parametrosFiltro = [
        'codigo_muestra', 'numero_muestra', 'lugar_toma', 'aspecto', 'tipo_agua', 'recibido_por',
        'parametros', 'asignado_a', 'fecha_ins_desde', 'fecha_ins_hasta', 'fecha_asig_desde', 
        'fecha_asig_hasta', 'fecha_coleccion_desde', 'fecha_coleccion_hasta', 'fecha_emision_desde', 
        'fecha_emision_hasta', 'fecha_disposicion_desde', 'fecha_disposicion_hasta'
    ];
    
    parametrosFiltro.forEach(function(param) {
        url.searchParams.delete(param);
    });
    
    // Mostrar indicador de carga
    mostrarNotificacion('Limpiando filtros...', 'info');
    
    // Redirigir a la URL sin filtros
    window.location.href = url.toString();
}

// Función para agregar filtro activo (visual)
function addActiveFilter(filterName, filterValue) {
    var activeFilterHtml = '<div class="d-flex align-items-center justify-content-between p-2 mb-2 bg-primary text-white rounded">' +
        '<div class="d-flex align-items-center">' +
        '<i class="fas fa-calendar-alt me-2"></i>' +
        '<span>' + filterName + '</span>' +
        '</div>' +
        '<div class="d-flex align-items-center">' +
        '<small class="me-2">' + filterValue + '</small>' +
        '<i class="fas fa-trash cursor-pointer"></i>' +
        '</div>' +
        '</div>';
    
    // Reemplazar el filtro activo existente o agregarlo
    if ($('.filter-list').find('.bg-primary').length > 0) {
        $('.filter-list').find('.bg-primary').replaceWith(activeFilterHtml);
    } else {
        $('.filter-list').prepend(activeFilterHtml);
    }
}

// Función para inicializar el filtro de código de muestra
function initializeCodigoMuestraFilter() {
    // Limpiar el input
    $('#codigoMuestraInput').val('');
    
    // Event listener para el input
    $('#codigoMuestraInput').on('input', function() {
        var value = $(this).val();
        if (value.length > 0) {
            // Aquí puedes agregar lógica para mostrar sugerencias
            // Por ahora solo mostramos el input
        }
    });
    
    // Event listener para aplicar filtro
    $('#applyCodigoFilter').on('click', function() {
        console.log('Botón aplicar filtro clickeado');
        var codigo = $('#codigoMuestraInput').val().trim();
        console.log('Código ingresado:', codigo);
        
        if (codigo) {
            // Aplicar filtro real
            console.log('Aplicando filtro para código:', codigo);
            aplicarFiltro('codigo_muestra', codigo);
            $('#codigoMuestraModal').modal('hide');
        } else {
            console.log('Código vacío, mostrando advertencia');
            mostrarNotificacion('Por favor ingrese un código de muestra', 'warning');
        }
    });
    
    // Event listener para Enter
    $('#codigoMuestraInput').on('keypress', function(e) {
        if (e.which === 13) { // Enter key
            $('#applyCodigoFilter').click();
        }
    });
}

// Función para inicializar el filtro de número de muestra
function initializeNumeroMuestraFilter() {
    // Limpiar el input
    $('#numeroMuestraInput').val('');
    
    // Event listener para aplicar filtro
    $('#applyNumeroFilter').on('click', function() {
        console.log('Botón aplicar filtro número clickeado');
        var numero = $('#numeroMuestraInput').val().trim();
        console.log('Número ingresado:', numero);
        
        if (numero) {
            // Aplicar filtro real
            console.log('Aplicando filtro para número:', numero);
            aplicarFiltro('codigo_informe', numero);
            $('#numeroMuestraModal').modal('hide');
        } else {
            console.log('Número vacío, mostrando advertencia');
            mostrarNotificacion('Por favor ingrese un número de muestra', 'warning');
        }
    });
    
    // Event listener para Enter
    $('#numeroMuestraInput').on('keypress', function(e) {
        if (e.which === 13) { // Enter key
            $('#applyNumeroFilter').click();
        }
    });
}

// Función para inicializar el filtro de propuesta comercial
function initializePropuestaComercialFilter() {
    // Limpiar el input
    // filtro removido
    
    // Event listener para el input
    /*
    $('#propuestaComercialInput').on('input', function() {
        var value = $(this).val();
        if (value.length > 0) {
            // Aquí puedes agregar lógica para mostrar sugerencias
            // Por ahora solo mostramos el input
        }
    });
    
    // Event listener para aplicar filtro
    $('#applyPropuestaFilter').on('click', function() {
        var propuesta = $('#propuestaComercialInput').val().trim();
        
        if (propuesta) {
            // Agregar el filtro activo
            addActiveFilter('Nº Propuesta Comercial', propuesta);
            //$('#propuestaComercialModal').modal('hide');
        } else {
            mostrarNotificacion('Por favor ingrese un número de propuesta', 'warning');
        }
    });
    
    // Event listener para Enter
    $('#propuestaComercialInput').on('keypress', function(e) {
        if (e.which === 13) { // Enter key
            $('#applyPropuestaFilter').click();
        }
    });
    */
}

// Función para inicializar el filtro de identificación
function initializeIdentificacionFilter() {
    // Limpiar el input
    // filtro removido
    
    // Event listener para el input
    /*
    $('#identificacionInput').on('input', function() {
        var value = $(this).val();
        if (value.length > 0) {
            // Aquí puedes agregar lógica para mostrar sugerencias
            // Por ahora solo mostramos el input
        }
    });
    
    // Event listener para aplicar filtro
    $('#applyIdentificacionFilter').on('click', function() {
        var identificacion = $('#identificacionInput').val().trim();
        
        if (identificacion) {
            // Agregar el filtro activo
            addActiveFilter('Identificación', identificacion);
            //$('#identificacionModal').modal('hide');
        } else {
            mostrarNotificacion('Por favor ingrese una identificación de muestra', 'warning');
        }
    });
    
    // Event listener para Enter
    $('#identificacionInput').on('keypress', function(e) {
        if (e.which === 13) { // Enter key
            $('#applyIdentificacionFilter').click();
        }
    });
    */
}

// Función para inicializar el filtro de tipo de muestra
function initializeTipoMuestraFilter() {
    // Limpiar el input
    $('#tipoMuestraInput').val('');
    
    // Event listener para el input
    $('#tipoMuestraInput').on('input', function() {
        var value = $(this).val();
        if (value.length > 0) {
            // Aquí puedes agregar lógica para mostrar sugerencias
            // Por ahora solo mostramos el input
        }
    });
    
    // Event listener para aplicar filtro
    $('#applyTipoFilter').on('click', function() {
        console.log('Botón Aplicar Filtro de Tipo clickeado');
        var tipo = $('#tipoMuestraInput').val().trim();
        console.log('Tipo ingresado:', tipo);
        
        if (tipo) {
            // Aplicar filtro real
            console.log('Aplicando filtro para tipo:', tipo);
            aplicarFiltro('tipo_agua', tipo);
            $('#tipoMuestraModal').modal('hide');
        } else {
            console.log('Tipo vacío, mostrando advertencia');
            mostrarNotificacion('Por favor ingrese un tipo de muestra', 'warning');
        }
    });
    
    // Event listener para Enter
    $('#tipoMuestraInput').on('keypress', function(e) {
        if (e.which === 13) { // Enter key
            $('#applyTipoFilter').click();
        }
    });
}

// Función para inicializar el filtro de conclusión
function initializeConclusionFilter() {
    // Limpiar el input
    // filtro removido
    
    // Event listener para el input
    /*
    $('#conclusionInput').on('input', function() {
        var value = $(this).val();
        if (value.length > 0) {
            // Aquí puedes agregar lógica para mostrar sugerencias
            // Por ahora solo mostramos el input
        }
    });
    
    // Event listener para aplicar filtro
    $('#applyConclusionFilter').on('click', function() {
        var conclusion = $('#conclusionInput').val().trim();
    });
    
    // Event listener para Enter
    $('#conclusionInput').on('keypress', function(e) {});
    */
}

// Función para inicializar el filtro de estado de muestra
function initializeEstadoMuestraFilter() {
    // Limpiar selecciones
    $('#estadoOptions input[type="checkbox"]').prop('checked', false);
    $('#estadoSearchInput').val('');
    
    // Event listener para búsqueda
    $('#estadoSearchInput').on('input', function() {
        var searchTerm = $(this).val().toLowerCase();
        $('#estadoOptions .form-check').each(function() {
            var labelText = $(this).find('label').text().toLowerCase();
            if (labelText.includes(searchTerm)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });
    
    // Event listener para seleccionar todo
    $('#selectAllEstados').on('click', function() {
        $('#estadoOptions input[type="checkbox"]').prop('checked', true);
    });
    
    // Event listener para limpiar todo
    $('#clearAllEstados').on('click', function() {
        $('#estadoOptions input[type="checkbox"]').prop('checked', false);
    });
    
    // Event listener para aplicar filtro
    $('#applyEstadoFilter').on('click', function() {
        var selectedEstados = [];
        $('#estadoOptions input[type="checkbox"]:checked').each(function() {
            selectedEstados.push($(this).val());
        });
        
        if (selectedEstados.length > 0) {
            // Agregar el filtro activo
            addActiveFilter('Estado de la Muestra', selectedEstados.join(', '));
            $('#estadoMuestraModal').modal('hide');
        } else {
            mostrarNotificacion('Por favor seleccione al menos un estado', 'warning');
        }
    });
}

// Función para inicializar el filtro de grupo de muestra
function initializeGrupoMuestraFilter() {
    // filtro removido
}

// Función para inicializar el filtro de archivos
function initializeArchivosFilter() {
    // filtro removido
}

// Funcionalidad de exportación
$(document).ready(function() {
    // Manejar selección de todas las muestras
    $('#selectAll').on('change', function() {
        var isChecked = $(this).is(':checked');
        $('.sample-checkbox').prop('checked', isChecked);
        updateExportButton();
    });

    // Manejar selección individual de muestras
    $(document).on('change', '.sample-checkbox', function() {
        updateExportButton();
        
        // Actualizar estado del checkbox "Seleccionar todo"
        var totalCheckboxes = $('.sample-checkbox').length;
        var checkedCheckboxes = $('.sample-checkbox:checked').length;
        
        if (checkedCheckboxes === 0) {
            $('#selectAll').prop('indeterminate', false).prop('checked', false);
        } else if (checkedCheckboxes === totalCheckboxes) {
            $('#selectAll').prop('indeterminate', false).prop('checked', true);
        } else {
            $('#selectAll').prop('indeterminate', true);
        }
    });

    // Manejar clic en botón de exportar
    $('#exportBtn').on('click', function() {
        var selectedSamples = getSelectedSamples();
        if (selectedSamples.length > 0) {
            updateExportModal(selectedSamples);
            $('#exportModal').modal('show');
        }
    });
});

// Función para actualizar el botón de exportar
function updateExportButton() {
    var selectedCount = $('.sample-checkbox:checked').length;
    var exportBtn = $('#exportBtn');
    
    if (selectedCount > 0) {
        exportBtn.prop('disabled', false);
        exportBtn.html('<i class="fas fa-download me-1"></i>Exportar (' + selectedCount + ')');
    } else {
        exportBtn.prop('disabled', true);
        exportBtn.html('<i class="fas fa-download me-1"></i>Exportar Seleccionadas');
    }
}

// Función para obtener muestras seleccionadas
function getSelectedSamples() {
    var selectedSamples = [];
    $('.sample-checkbox:checked').each(function() {
        selectedSamples.push({
            id: $(this).val(),
            code: $(this).closest('tr').find('td:nth-child(2)').text().trim()
        });
    });
    return selectedSamples;
}

// Función para actualizar el modal de exportación
function updateExportModal(selectedSamples) {
    $('#selectedCount').text(selectedSamples.length);
    
    var samplesList = selectedSamples.map(function(sample) {
        return 'Muestra ' + sample.code;
    }).join(', ');
    
    $('#selectedSamples').text(samplesList);
}

// Función para exportar muestras
function exportSamples(format) {
    var selectedSamples = getSelectedSamples();
    var options = {
        includeCharts: $('#includeCharts').is(':checked'),
        includeDetails: $('#includeDetails').is(':checked'),
        includeFilters: $('#includeFilters').is(':checked'),
        includeMetadata: $('#includeMetadata').is(':checked')
    };

    if (selectedSamples.length === 0) {
        mostrarNotificacion('Por favor seleccione al menos una muestra para exportar', 'warning');
        return;
    }

    // Simular proceso de exportación
    showExportProgress(format);
    
    // Aquí se implementaría la lógica real de exportación
    setTimeout(function() {
        hideExportProgress();
        showExportSuccess(format, selectedSamples.length);
    }, 2000);
}

// Función para mostrar progreso de exportación
function showExportProgress(format) {
    var progressHtml = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary mb-3" role="status">
                <span class="visually-hidden">Procesando...</span>
            </div>
            <h6>Generando ${format.toUpperCase()}...</h6>
            <p class="text-muted small">Por favor espere mientras se procesan las muestras seleccionadas</p>
        </div>
    `;
    
    $('#exportModal .modal-body').html(progressHtml);
}

// Función para ocultar progreso de exportación
function hideExportProgress() {
    // Restaurar contenido original del modal
    location.reload();
}

// Función para mostrar éxito de exportación
function showExportSuccess(format, count) {
    var successHtml = `
        <div class="text-center py-4">
            <div class="mb-3">
                <i class="fas fa-check-circle text-success" style="font-size: 3rem;"></i>
            </div>
            <h6 class="text-success">¡Exportación exitosa!</h6>
            <p class="text-muted">Se han exportado ${count} muestras en formato ${format.toUpperCase()}</p>
            <div class="mt-3">
                <button class="btn btn-success" onclick="$('#exportModal').modal('hide')">
                    <i class="fas fa-check me-1"></i>Continuar
                </button>
            </div>
        </div>
    `;
    
    $('#exportModal .modal-body').html(successHtml);
}

// Función para cerrar modales
// Función simplificada y robusta para cerrar modales
function closeModal(modalId) {
    try {
        // Si no hay modalId, buscar el modal activo
        if (!modalId) {
            const activeModal = document.querySelector('.modal.show');
            if (activeModal) {
                modalId = activeModal.id;
            } else {
                console.log('No hay modal activo');
                return;
            }
        }
        
        const modalElement = document.getElementById(modalId);
        if (!modalElement) {
            console.log('Modal no encontrado:', modalId);
            return;
        }
        
        console.log('Cerrando modal:', modalId);

        // AdminLTE = Bootstrap 4 + jQuery: jQuery primero (más fiable aquí)
        if (typeof $ !== 'undefined' && $.fn.modal) {
            $(modalElement).modal('hide');
            return;
        }

        // Bootstrap 5 (si existiera en otro entorno)
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            const bsModal = bootstrap.Modal.getInstance(modalElement);
            if (bsModal) {
                bsModal.hide();
                return;
            }
        }
        
        // Método 3: Cerrar manualmente
        console.log('Cerrando manualmente');
        modalElement.style.display = 'none';
        modalElement.classList.remove('show');
        modalElement.setAttribute('aria-hidden', 'true');
        
        // Remover backdrop
        const backdrop = document.querySelector('.modal-backdrop');
        if (backdrop) {
            backdrop.remove();
        }
        
        // Restaurar body
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
        
    } catch (error) {
        console.error('Error cerrando modal:', error);
    }
    
    // Limpiar formularios específicos según el modal
    switch(modalId) {
        case 'dateTimeModal':
            // Limpiar selecciones de fecha y hora
            $('#fechaInicio, #fechaFin').val('');
            $('.time-option').removeClass('selected');
            break;
        case 'codigoMuestraModal':
            $('#codigoMuestraInput').val('');
            break;
        case 'numeroMuestraModal':
            // Modal eliminado
            break;
        case 'propuestaComercialModal':
            $('#propuestaComercialInput').val('');
            break;
        case 'identificacionModal':
            $('#identificacionInput').val('');
            break;
        case 'tipoMuestraModal':
            $('#tipoMuestraInput').val('');
            break;
        case 'conclusionModal':
            $('#conclusionInput').val('');
            break;
        case 'estadoMuestraModal':
    // filtro removido (estado de la muestra)
            break;
        case 'grupoMuestraModal':
            // filtro removido
            break;
        case 'archivosModal':
            // filtro removido
            break;
        case 'exportModal':
            // No limpiar nada en el modal de exportación
            break;
    }
}

// Cerrar modal al presionar Escape
$(document).keyup(function(e) {
    if (e.keyCode === 27) { // Escape key
        $('.modal.show').modal('hide');
    }
});

// Cerrar modal al hacer clic fuera de él
$('.modal').on('click', function(e) {
    if (e.target === this) {
        $(this).modal('hide');
    }
});

// Funciones para manejar datos del Excel
function importarDatosExcel() {
    if (confirm('¿Está seguro de que desea importar los datos del archivo Excel?')) {
        // Mostrar indicador de carga
        const btn = event.target;
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Importando...';
        btn.disabled = true;
        
        $.get('{{ route("excel.importar") }}')
            .done(function(response) {
                if (response.success) {
                    // Mostrar mensaje de éxito
                    showAlert('success', 'Datos importados exitosamente. Total: ' + response.total_muestras + ' muestras');
                    // Recargar la página para mostrar los nuevos datos
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else {
                    showAlert('error', 'Error: ' + response.message);
                }
            })
            .fail(function() {
                showAlert('error', 'Error al importar los datos');
            })
            .always(function() {
                // Restaurar botón
                btn.innerHTML = originalText;
                btn.disabled = false;
            });
    }
}

function actualizarDatosExcel() {
    // Mostrar indicador de carga
    const btn = event.target;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Actualizando...';
    btn.disabled = true;
    
    // Simular actualización (en un caso real, harías una petición AJAX)
    setTimeout(() => {
        location.reload();
    }, 1000);
}

function verDetalleMuestra(id) {
    // Redirigir a la vista de detalle de la muestra
    window.location.href = '{{ route("muestras.show", ":id") }}'.replace(':id', id);
}

function editarMuestra(id) {
    // Redirigir a la vista de edición de la muestra
    window.location.href = '{{ route("muestras.edit", ":id") }}'.replace(':id', id);
}

function exportarDatosExcel() {
    // Función para exportar datos del Excel
    showAlert('info', 'Función de exportación en desarrollo...');
}

function limpiarDatosExcel() {
    if (confirm('¿Está seguro de que desea eliminar todos los datos del Excel? Esta acción no se puede deshacer.')) {
        $.ajax({
            url: '{{ route("excel.limpiar") }}',
            type: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        })
        .done(function(response) {
            if (response.success) {
                showAlert('success', 'Datos del Excel eliminados exitosamente');
                setTimeout(() => {
                    location.reload();
                }, 1500);
            } else {
                showAlert('error', 'Error: ' + response.message);
            }
        })
        .fail(function() {
            showAlert('error', 'Error al eliminar los datos');
        });
    }
}

function showAlert(type, message) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle';
    const title = type === 'success' ? '¡Éxito!' : 'Error';
    
    const alertHtml = `
        <div class="alert ${alertClass} alert-dismissible fade show shadow-lg lab-toast-alert" role="alert" style="position: fixed; top: 20px; right: 20px; z-index: 10050; min-width: 350px; max-width: 500px;">
            <div class="d-flex align-items-center">
                <i class="fas ${icon} me-3 fs-4"></i>
                <div class="flex-grow-1 pr-2">
                    <h6 class="alert-heading mb-1">${title}</h6>
                    <p class="mb-0">${message}</p>
                </div>
                <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
            </div>
        </div>
    `;
    
    // Remover alertas existentes
    $('.alert').remove();
    
    // Insertar nueva alerta
    $('body').append(alertHtml);
    
    // Auto-ocultar después de 4 segundos
    setTimeout(() => {
        $('.alert').fadeOut(500, function() {
            $(this).remove();
        });
    }, 4000);
}

// Funcionalidad para eliminar filtros activos
function eliminarFiltro(filtroId) {
    // Obtener el formulario de filtros
    const form = document.getElementById('filtrosForm');
    // Si es el filtro por defecto o no hay formulario, recargar limpio
    if (!form || filtroId === 'fecha-estado-actual') {
        window.location.href = '{{ route("admin.dashboard") }}';
        return;
    }
    
    // Mapeo de filtros a campos del formulario
    const filtroMap = {
        'fecha-coleccion': ['fecha_ins_desde', 'fecha_ins_hasta'],
        'fecha-recepcion': ['fecha_asig_desde', 'fecha_asig_hasta'],
        'fecha-publicacion': ['fecha_emision_desde', 'fecha_emision_hasta'],
        'codigo-muestra': ['codigo_muestra'],
        'numero-muestra': ['numero_muestra'],
        'propuesta-comercial': ['codigo_informe'],
        'identificacion': ['lugar_toma'],
        'tipo-muestra': ['tipo_agua'],
        'conclusion': ['estado'],
        'estado-muestra': ['estado'],
        'grupo-muestra': [],
        'archivos': []
    };
    
    // Limpiar campos del filtro
    const campos = filtroMap[filtroId];
    if (campos) {
        campos.forEach(campo => {
            const input = form.querySelector(`[name="${campo}"]`);
            if (input) {
                input.value = '';
            }
        });
    }
    
    // Enviar formulario para aplicar cambios
    form.submit();
}

// Función específica para eliminar filtros activos
function eliminarFiltroActivo(tipoFiltro) {
    console.log('Eliminando filtro:', tipoFiltro);
    
    // Construir URL sin el filtro específico
    const url = new URL(window.location);
    
    switch(tipoFiltro) {
        case 'fecha_ins':
            url.searchParams.delete('fecha_ins_desde');
            url.searchParams.delete('fecha_ins_hasta');
            break;
        case 'fecha_asig':
            url.searchParams.delete('fecha_asig_desde');
            url.searchParams.delete('fecha_asig_hasta');
            break;
        case 'fecha_emision':
            url.searchParams.delete('fecha_emision_desde');
            url.searchParams.delete('fecha_emision_hasta');
            break;
        case 'codigo_muestra':
            url.searchParams.delete('codigo_muestra');
            break;
        case 'numero_muestra':
            url.searchParams.delete('numero_muestra');
            break;
        case 'lugar_toma':
            url.searchParams.delete('lugar_toma');
            break;
        case 'tipo_agua':
            url.searchParams.delete('tipo_agua');
            break;
        case 'estado':
            url.searchParams.delete('estado');
            break;
        case 'codigo_informe':
            url.searchParams.delete('codigo_informe');
            break;
        case 'observaciones':
            url.searchParams.delete('observaciones');
            break;
        default:
            // Si no se reconoce, limpiar todos los filtros
            url.search = '';
    }
    
    // Redirigir a la nueva URL
    window.location.href = url.toString();
}

// Funcionalidad para aplicar filtros desde la lista
function mostrarFiltro(filtroId) {
    // Obtener el formulario de filtros
    const form = document.getElementById('filtrosForm');
    if (!form) return;
    
    // Mostrar el modal de filtros específico según el tipo
    switch(filtroId) {
        case 'fecha-coleccion':
            mostrarModalFecha('fecha_ins_desde', 'fecha_ins_hasta', 'Fecha de Colección');
            break;
        case 'fecha-recepcion':
            mostrarModalFecha('fecha_asig_desde', 'fecha_asig_hasta', 'Fecha de Recepción');
            break;
        case 'fecha-publicacion':
            mostrarModalFecha('fecha_emision_desde', 'fecha_emision_hasta', 'Fecha de Publicación');
            break;
        case 'codigo-muestra':
            mostrarModalTexto('codigo_muestra', 'Código de la Muestra');
            break;
        case 'numero-muestra':
            mostrarModalTexto('numero_muestra', 'Número de Muestra');
            break;
        case 'estado-muestra':
            mostrarModalLista('estado', 'Estado de la Muestra', ['Bueno', 'Regular', 'Malo']);
            break;
        case 'tipo-muestra':
            mostrarModalTexto('tipo_agua', 'Tipo de Agua');
            break;
        default:
            showAlert('info', 'Filtro en desarrollo...');
    }
}

function mostrarModalFecha(campoDesde, campoHasta, titulo) {
    const modalHtml = `
        <div class="modal fade" id="modalFecha" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">${titulo}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Desde:</label>
                                <input type="date" class="form-control" id="fechaDesde" name="${campoDesde}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Hasta:</label>
                                <input type="date" class="form-control" id="fechaHasta" name="${campoHasta}">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeModal(this.closest('.modal').id)">Cancelar</button>
                        <button type="button" class="btn btn-primary" onclick="aplicarFiltroFecha('${campoDesde}', '${campoHasta}')">Aplicar</button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Remover modal existente si existe
    const modalExistente = document.getElementById('modalFecha');
    if (modalExistente) {
        modalExistente.remove();
    }
    
    // Agregar nuevo modal
    document.body.insertAdjacentHTML('beforeend', modalHtml);
    
    if (typeof $ !== 'undefined' && $.fn.modal) {
        $('#modalFecha').modal('show');
    } else if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        new bootstrap.Modal(document.getElementById('modalFecha')).show();
    }
}

function mostrarModalTexto(campo, titulo) {
    const modalHtml = `
        <div class="modal fade" id="modalTexto" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">${titulo}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Buscar:</label>
                            <input type="text" class="form-control" id="valorTexto" name="${campo}" placeholder="Ingrese el valor a buscar...">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeModal(this.closest('.modal').id)">Cancelar</button>
                        <button type="button" class="btn btn-primary" onclick="aplicarFiltroTexto('${campo}')">Aplicar</button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Remover modal existente si existe
    const modalExistente = document.getElementById('modalTexto');
    if (modalExistente) {
        modalExistente.remove();
    }
    
    // Agregar nuevo modal
    document.body.insertAdjacentHTML('beforeend', modalHtml);
    
    if (typeof $ !== 'undefined' && $.fn.modal) {
        $('#modalTexto').modal('show');
    } else if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        new bootstrap.Modal(document.getElementById('modalTexto')).show();
    }
}

function mostrarModalLista(campo, titulo, opciones) {
    const opcionesHtml = opciones.map(opcion => 
        `<option value="${opcion}">${opcion}</option>`
    ).join('');
    
    const modalHtml = `
        <div class="modal fade" id="modalLista" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">${titulo}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Seleccionar:</label>
                            <select class="form-control" id="valorLista" name="${campo}">
                                <option value="">-- Seleccionar --</option>
                                ${opcionesHtml}
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeModal(this.closest('.modal').id)">Cancelar</button>
                        <button type="button" class="btn btn-primary" onclick="aplicarFiltroLista('${campo}')">Aplicar</button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Remover modal existente si existe
    const modalExistente = document.getElementById('modalLista');
    if (modalExistente) {
        modalExistente.remove();
    }
    
    // Agregar nuevo modal
    document.body.insertAdjacentHTML('beforeend', modalHtml);
    
    if (typeof $ !== 'undefined' && $.fn.modal) {
        $('#modalLista').modal('show');
    } else if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        new bootstrap.Modal(document.getElementById('modalLista')).show();
    }
}

// Función para aplicar filtro de fecha desde el modal de fecha de colección
function aplicarFiltroFecha() {
    const fechaInicio = document.getElementById('fechaInicio').value;
    const fechaFin = document.getElementById('fechaFin').value;
    const horaInicio = document.getElementById('horaInicio').value;
    const horaFin = document.getElementById('horaFin').value;
    
    console.log('Aplicando filtro de fecha:', {
        fechaInicio, fechaFin, horaInicio, horaFin
    });
    
    // Construir parámetros de URL
    const params = new URLSearchParams();
    
    if (fechaInicio) {
        params.set('fecha_coleccion_desde', fechaInicio);
    }
    
    if (fechaFin) {
        params.set('fecha_coleccion_hasta', fechaFin);
    }
    
    // Redirigir con los parámetros
    const currentUrl = new URL(window.location);
    const newUrl = `${currentUrl.pathname}?${params.toString()}`;
    
    console.log('Redirigiendo a:', newUrl);
    window.location.href = newUrl;
}

function aplicarFiltroFecha(campoDesde, campoHasta) {
    const form = document.getElementById('filtrosForm');
    const fechaDesde = document.getElementById('fechaDesde').value;
    const fechaHasta = document.getElementById('fechaHasta').value;
    
    if (fechaDesde) {
        const inputDesde = form.querySelector(`[name="${campoDesde}"]`);
        if (inputDesde) inputDesde.value = fechaDesde;
    }
    
    if (fechaHasta) {
        const inputHasta = form.querySelector(`[name="${campoHasta}"]`);
        if (inputHasta) inputHasta.value = fechaHasta;
    }
    
    if (typeof $ !== 'undefined' && $.fn.modal) {
        $('#modalFecha').modal('hide');
    } else {
        closeModal('modalFecha');
    }

    // Enviar formulario
    form.submit();
}

function aplicarFiltroTexto(campo) {
    const form = document.getElementById('filtrosForm');
    const valor = document.getElementById('valorTexto').value;
    
    if (valor) {
        const input = form.querySelector(`[name="${campo}"]`);
        if (input) input.value = valor;
    }
    
    if (typeof $ !== 'undefined' && $.fn.modal) {
        $('#modalTexto').modal('hide');
    } else {
        closeModal('modalTexto');
    }

    // Enviar formulario
    form.submit();
}

function aplicarFiltroLista(campo) {
    const form = document.getElementById('filtrosForm');
    const valor = document.getElementById('valorLista').value;
    
    if (valor) {
        const input = form.querySelector(`[name="${campo}"]`);
        if (input) input.value = valor;
    }
    
    if (typeof $ !== 'undefined' && $.fn.modal) {
        $('#modalLista').modal('hide');
    } else {
        closeModal('modalLista');
    }

    // Enviar formulario
    form.submit();
}

// Event listeners para los filtros
document.addEventListener('DOMContentLoaded', function() {
    // Eliminar filtros activos al hacer clic en la papelera
    document.addEventListener('click', function(e) {
        console.log('Click detectado:', e.target);
        
        // Detectar clic en papelera o X
        if (e.target.classList.contains('fa-trash') || e.target.closest('.fa-trash') || 
            e.target.classList.contains('fa-times') || e.target.closest('.fa-times')) {
            
            console.log('Clic en papelera/X detectado');
            e.preventDefault();
            e.stopPropagation();
            
            // Redirigir directamente al dashboard limpio
            window.location.href = '{{ route("admin.dashboard") }}';
            return;
        }
        
        // Aplicar filtros desde la lista
        if (e.target.closest('.filter-item')) {
            const filterItem = e.target.closest('.filter-item');
            const filtroId = filterItem.getAttribute('data-filter');
            if (filtroId) {
                mostrarFiltro(filtroId);
            }
        }
    });
});

function handleExportarMuestras(e) {
    e.preventDefault();
    const seleccionadas = Array.from(document.querySelectorAll('.sample-checkbox:checked'));
    if (seleccionadas.length === 0) {
        window.location.href = "{{ route('muestras.exportar') }}";
        return;
    }
    seleccionadas.forEach(cb => {
        const id = cb.value;
        const url = "{{ url('/muestras') }}/" + id + "/informe";
        window.open(url, '_blank');
    });
}

// Funciones para el modal de Resultados de Laboratorio
let contadorFilas = 0;

function abrirModalResultados(muestraId) {
    console.log('Abriendo modal para muestra:', muestraId);

    // Limpiar el formulario
    document.getElementById('muestra_id').value = muestraId;
    document.getElementById('tablaResultados').innerHTML = '';
    contadorFilas = 0;
    
    // Mostrar código de muestra en el modal
    const codigoMuestra = document.querySelector(`[onclick="abrirModalResultados(${muestraId})"]`)?.closest('tr')?.querySelector('[class*="text-primary"]')?.textContent?.trim() || 'N/A';
    document.getElementById('codigo_muestra_modal').textContent = codigoMuestra;
    
    // Cargar datos existentes si los hay
    cargarDatosExistentes(muestraId);
    
    const modalElement = document.getElementById('modalResultadosLaboratorio');
    if (typeof $ !== 'undefined' && $.fn.modal) {
        $('#modalResultadosLaboratorio').modal('show');
    } else if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        const modal = new bootstrap.Modal(modalElement);
        modal.show();
    } else {
        // Fallback: mostrar manualmente
        modalElement.style.display = 'block';
        modalElement.classList.add('show');
        document.body.classList.add('modal-open');
    }
}

function abrirModalCliente(muestraId) {
    console.log('Abriendo modal de cliente para muestra:', muestraId);

    document.getElementById('cliente_muestra_id').value = muestraId;
    // Limpiar inputs
    ['cliente_nombre','cliente_direccion','cliente_telefono','cliente_email'].forEach(id => {
        const el = document.getElementById(id); if (el) el.value = '';
    });
    // Cargar datos existentes
    fetch(`/muestras/obtener-cliente/${muestraId}`)
        .then(r => {
            if (!r.ok) {
                console.error('Error al obtener cliente:', r.status, r.statusText);
                mostrarNotificacion(`Error al cargar datos de la muestra ${muestraId}`, 'error');
                return;
            }
            return r.json();
        })
        .then(data => {
            if (data && data.success && data.cliente) {
                document.getElementById('cliente_nombre').value = data.cliente.cliente ?? '';
                document.getElementById('cliente_direccion').value = data.cliente.direccion ?? '';
                document.getElementById('cliente_telefono').value = data.cliente.telefono ?? '';
                document.getElementById('cliente_email').value = data.cliente.email ?? '';
            } else if (data && !data.success) {
                console.error('Error del servidor:', data.message);
                mostrarNotificacion(data.message || 'Error al cargar datos del cliente', 'error');
            }
        })
        .catch(err => {
            console.error('Error de red al obtener cliente:', err);
            mostrarNotificacion('Error de conexión al cargar datos', 'error');
        });
    
    // Mostrar el modal (jQuery / BS4 primero)
    const modalElement = document.getElementById('modalCliente');
    if (typeof $ !== 'undefined' && $.fn.modal) {
        $('#modalCliente').modal('show');
    } else if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        const modal = new bootstrap.Modal(modalElement);
        modal.show();
    } else {
        // Fallback: mostrar manualmente
        modalElement.style.display = 'block';
        modalElement.classList.add('show');
        document.body.classList.add('modal-open');
    }
}

function guardarDatosCliente() {
    const payload = new URLSearchParams();
    payload.append('muestra_id', document.getElementById('cliente_muestra_id').value);
    payload.append('cliente', document.getElementById('cliente_nombre').value.trim());
    payload.append('direccion', document.getElementById('cliente_direccion').value.trim());
    payload.append('telefono', document.getElementById('cliente_telefono').value.trim());
    payload.append('email', document.getElementById('cliente_email').value.trim());

    const url = `{{ route('muestras.guardar-cliente') }}`;
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    console.log('Guardando datos de cliente', url, Object.fromEntries(payload));

    // Validar que tenga muestra_id
    if (!document.getElementById('cliente_muestra_id').value) {
        mostrarNotificacion('Error: No se ha seleccionado una muestra válida', 'error');
        return;
    }

    fetch(url, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
        },
        body: payload.toString()
    })
    .then(async r => {
        console.log('Respuesta del servidor:', r.status, r.statusText);
        
        let data;
        try {
            const text = await r.text();
            console.log('Respuesta en texto:', text);
            data = JSON.parse(text);
        } catch (parseError) {
            console.error('Error parseando JSON:', parseError);
            mostrarNotificacion('Error: Respuesta del servidor no válida', 'error');
            return;
        }
        
        if (!r.ok || !data.success) {
            console.error('Error al guardar cliente', r.status, data);
            mostrarNotificacion(data.message || `Error del servidor (${r.status})`, 'error');
            return;
        }
        
        mostrarNotificacion('Datos del cliente guardados correctamente', 'success');
        $('#modalCliente').modal('hide');
    })
    .catch(err => {
        console.error('Error de red', err);
        mostrarNotificacion('Error de conexión al guardar', 'error');
    });
}

function cerrarModalCliente() {
    const modalElement = document.getElementById('modalCliente');
    
    // Intentar múltiples métodos para cerrar el modal
    try {
        // Método 1: jQuery si está disponible (más compatible)
        if (typeof $ !== 'undefined' && $.fn.modal) {
            $('#modalCliente').modal('hide');
            return;
        }
    } catch (e) {
        console.log('jQuery modal falló:', e);
    }
    
    try {
        // Método 2: Bootstrap 5 con nueva instancia (evita getInstance)
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            const modal = new bootstrap.Modal(modalElement);
            modal.hide();
            return;
        }
    } catch (e) {
        console.log('Bootstrap modal falló:', e);
    }
    
    // Método 3: Cerrar manualmente (siempre funciona)
    modalElement.style.display = 'none';
    modalElement.classList.remove('show');
    modalElement.classList.remove('modal');
    document.body.classList.remove('modal-open');
    
    // Remover backdrop si existe
    const backdrop = document.querySelector('.modal-backdrop');
    if (backdrop) {
        backdrop.remove();
    }
}

// Función para abrir el modal de agregar muestra
function abrirModalAgregarMuestra() {
    console.log('Intentando abrir modal de agregar muestra');
    
    const modalElement = document.getElementById('agregarMuestraModal');
    if (!modalElement) {
        console.error('Modal no encontrado');
        mostrarNotificacion('Error: Modal no encontrado', 'error');
        return;
    }
    
    // Limpiar formulario antes de abrir
    const form = document.getElementById('formAgregarMuestra');
    if (form) {
        form.reset();
    }
    
    try {
        if (typeof $ !== 'undefined' && $.fn.modal) {
            $('#agregarMuestraModal').modal('show');
            console.log('Modal abierto con jQuery');
            return;
        }
    } catch (e) {
        console.log('jQuery modal falló:', e);
    }

    try {
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            const modal = new bootstrap.Modal(modalElement);
            modal.show();
            console.log('Modal abierto con Bootstrap 5');
            return;
        }
    } catch (e) {
        console.log('Bootstrap 5 falló:', e);
    }
    
    // Método 3: Abrir manualmente
    modalElement.style.display = 'block';
    modalElement.classList.add('show');
    modalElement.classList.add('modal');
    document.body.classList.add('modal-open');
    
    // Agregar backdrop
    const backdrop = document.createElement('div');
    backdrop.className = 'modal-backdrop fade show';
    document.body.appendChild(backdrop);
    
    console.log('Modal abierto manualmente');
}

// Función para cerrar el modal de agregar muestra
function cerrarModalAgregarMuestra() {
    closeModal('agregarMuestraModal');
}

// Función para guardar nueva muestra
function guardarNuevaMuestra() {
    console.log('Iniciando guardado de muestra...');
    
    const form = document.getElementById('formAgregarMuestra');
    if (!form) {
        console.error('Formulario no encontrado');
        mostrarNotificacion('Error: Formulario no encontrado', 'error');
        return;
    }
    
    const formData = new FormData(form);
    
    // Validar campos requeridos
    const codigoMuestra = document.getElementById('nueva_codigo_muestra').value.trim();
    const tipoAgua = document.getElementById('nueva_tipo_agua').value;
    
    console.log('Código muestra:', codigoMuestra);
    console.log('Tipo agua:', tipoAgua);
    
    if (!codigoMuestra) {
        mostrarNotificacion('El código de muestra es obligatorio', 'error');
        return;
    }
    
    if (!tipoAgua) {
        mostrarNotificacion('El tipo de agua es obligatorio', 'error');
        return;
    }
    
    // Mostrar indicador de carga
    const botonGuardar = document.querySelector('button[onclick="guardarNuevaMuestra()"]');
    if (!botonGuardar) {
        console.error('Botón guardar no encontrado');
        mostrarNotificacion('Error: Botón no encontrado', 'error');
        return;
    }
    
    const textoOriginal = botonGuardar.innerHTML;
    botonGuardar.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Guardando...';
    botonGuardar.disabled = true;
    
    console.log('Enviando datos al servidor...');
    
    // Enviar datos al servidor
    fetch('{{ route("muestras.crear") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    })
    .then(response => {
        console.log('Respuesta del servidor:', response.status, response.statusText);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Datos recibidos:', data);
        if (data.success) {
            // Cerrar modal
            cerrarModalAgregarMuestra();
            
            // Limpiar formulario
            form.reset();
            
            // Mostrar mensaje de éxito
            mostrarNotificacion('¡Muestra creada exitosamente!', 'success');
            
            // Recargar página para mostrar la nueva muestra
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            mostrarNotificacion('Error al crear la muestra: ' + (data.message || 'Error desconocido'), 'error');
        }
    })
    .catch(error => {
        console.error('Error completo:', error);
        mostrarNotificacion('Error al crear la muestra: ' + error.message, 'error');
    })
    .finally(() => {
        // Restaurar botón
        botonGuardar.innerHTML = textoOriginal;
        botonGuardar.disabled = false;
    });
}

// Funciones para el modal de Desviaciones
function abrirModalDesviaciones(muestraId) {
    console.log('Abriendo modal de desviaciones para muestra:', muestraId);

    // Limpiar el formulario
    document.getElementById('formDesviaciones').reset();
    document.getElementById('desviaciones_muestra_id').value = muestraId;
    
    // Cargar datos existentes
    cargarDatosDesviaciones(muestraId);
    
    const modalElement = document.getElementById('modalDesviaciones');
    if (typeof $ !== 'undefined' && $.fn.modal) {
        $('#modalDesviaciones').modal('show');
    } else if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        const modal = new bootstrap.Modal(modalElement);
        modal.show();
    } else {
        // Fallback: mostrar manualmente
        modalElement.style.display = 'block';
        modalElement.classList.add('show');
        document.body.classList.add('modal-open');
    }
}

function cargarDatosDesviaciones(muestraId) {
    console.log('Cargando desviaciones para muestra:', muestraId);
    
    fetch(`/muestras/obtener-desviaciones/${muestraId}`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('desviaciones_texto').value = data.data.desviaciones_texto || '';
        } else {
            console.error('Error al cargar desviaciones:', data.message);
        }
    })
    .catch(error => {
        console.error('Error de red al cargar desviaciones:', error);
    });
}

function guardarDesviaciones() {
    const muestraId = document.getElementById('desviaciones_muestra_id').value;
    const desviacionesTexto = document.getElementById('desviaciones_texto').value;
    
    if (!muestraId) {
        mostrarNotificacion('Error: No se encontró el ID de la muestra', 'error');
        return;
    }
    
    console.log('Guardando desviaciones para muestra:', muestraId);
    console.log('Texto a guardar:', desviacionesTexto);
    
    const data = {
        muestra_id: muestraId,
        desviaciones_texto: desviacionesTexto
    };
    
    fetch('/muestras/guardar-desviaciones', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => {
        console.log('Respuesta del servidor:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Datos recibidos:', data);
        if (data.success) {
            mostrarNotificacion('Desviaciones guardadas exitosamente', 'success');
            cerrarModalDesviaciones();
            location.reload(); // Recargar para ver cambios
        } else {
            mostrarNotificacion('Error al guardar: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error de red:', error);
        mostrarNotificacion('Error de red al guardar: ' + error.message, 'error');
    });
}

function cerrarModalDesviaciones() {
    const modalElement = document.getElementById('modalDesviaciones');
    
    // Intentar múltiples métodos para cerrar el modal
    try {
        // Método 1: jQuery si está disponible (más compatible)
        if (typeof $ !== 'undefined' && $.fn.modal) {
            $('#modalDesviaciones').modal('hide');
            return;
        }
    } catch (e) {
        console.log('jQuery modal falló:', e);
    }
    
    try {
        // Método 2: Bootstrap 5 con nueva instancia (evita getInstance)
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            const modal = new bootstrap.Modal(modalElement);
            modal.hide();
            return;
        }
    } catch (e) {
        console.log('Bootstrap modal falló:', e);
    }
    
    // Método 3: Cerrar manualmente (siempre funciona)
    modalElement.style.display = 'none';
    modalElement.classList.remove('show');
    modalElement.classList.remove('modal');
    document.body.classList.remove('modal-open');
    
    // Remover backdrop si existe
    const backdrop = document.querySelector('.modal-backdrop');
    if (backdrop) {
        backdrop.remove();
    }
}

// Funciones para el modal de Observaciones
function abrirModalObservaciones(muestraId) {
    console.log('Abriendo modal de observaciones para muestra:', muestraId);

    document.getElementById('formObservaciones').reset();
    document.getElementById('observaciones_muestra_id').value = muestraId;

    cargarDatosObservaciones(muestraId);

    const modalElement = document.getElementById('modalObservaciones');
    if (typeof $ !== 'undefined' && $.fn.modal) {
        $('#modalObservaciones').modal('show');
    } else if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        const modal = new bootstrap.Modal(modalElement);
        modal.show();
    } else {
        // Fallback: mostrar manualmente
        modalElement.style.display = 'block';
        modalElement.classList.add('show');
        document.body.classList.add('modal-open');
    }
}

function cargarDatosObservaciones(muestraId) {
    console.log('Cargando observaciones para muestra:', muestraId);
    
    fetch(`/muestras/obtener-observaciones/${muestraId}`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('observaciones_personalizadas').value = data.data.observaciones_personalizadas || '';
        } else {
            console.error('Error al cargar observaciones:', data.message);
        }
    })
    .catch(error => {
        console.error('Error de red al cargar observaciones:', error);
    });
}

function guardarObservaciones() {
    const muestraId = document.getElementById('observaciones_muestra_id').value;
    const observacionesTexto = document.getElementById('observaciones_personalizadas').value;
    
    if (!muestraId) {
        mostrarNotificacion('Error: No se encontró el ID de la muestra', 'error');
        return;
    }
    
    console.log('Guardando observaciones para muestra:', muestraId);
    console.log('Texto a guardar:', observacionesTexto);
    
    const data = {
        muestra_id: muestraId,
        observaciones_personalizadas: observacionesTexto
    };
    
    fetch('/muestras/guardar-observaciones', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => {
        console.log('Respuesta del servidor:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Datos recibidos:', data);
        if (data.success) {
            mostrarNotificacion('Observaciones guardadas exitosamente', 'success');
            cerrarModalObservaciones();
            location.reload(); // Recargar para ver cambios
        } else {
            mostrarNotificacion('Error al guardar: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error de red:', error);
        mostrarNotificacion('Error de red al guardar: ' + error.message, 'error');
    });
}

function cerrarModalObservaciones() {
    const modalElement = document.getElementById('modalObservaciones');
    
    // Intentar múltiples métodos para cerrar el modal
    try {
        // Método 1: jQuery si está disponible (más compatible)
        if (typeof $ !== 'undefined' && $.fn.modal) {
            $('#modalObservaciones').modal('hide');
            return;
        }
    } catch (e) {
        console.log('jQuery modal falló:', e);
    }
    
    try {
        // Método 2: Bootstrap 5 con nueva instancia (evita getInstance)
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            const modal = new bootstrap.Modal(modalElement);
            modal.hide();
            return;
        }
    } catch (e) {
        console.log('Bootstrap modal falló:', e);
    }
    
    // Método 3: Cerrar manualmente (siempre funciona)
    modalElement.style.display = 'none';
    modalElement.classList.remove('show');
    modalElement.classList.remove('modal');
    document.body.classList.remove('modal-open');
    
    // Remover backdrop si existe
    const backdrop = document.querySelector('.modal-backdrop');
    if (backdrop) {
        backdrop.remove();
    }
}

// Funciones para el modal de Regla de Decisión
function abrirModalReglaDecision(muestraId) {
    console.log('Abriendo modal de regla de decisión para muestra:', muestraId);

    document.getElementById('formReglaDecision').reset();
    document.getElementById('regla_decision_muestra_id').value = muestraId;

    cargarDatosReglaDecision(muestraId);

    const modalElement = document.getElementById('modalReglaDecision');
    if (typeof $ !== 'undefined' && $.fn.modal) {
        $('#modalReglaDecision').modal('show');
    } else if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        const modal = new bootstrap.Modal(modalElement);
        modal.show();
    } else {
        // Fallback: mostrar manualmente
        modalElement.style.display = 'block';
        modalElement.classList.add('show');
        document.body.classList.add('modal-open');
    }
}

function cargarDatosReglaDecision(muestraId) {
    console.log('Cargando regla de decisión para muestra:', muestraId);
    
    fetch(`/muestras/obtener-regla-decision/${muestraId}`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('regla_decision_texto').value = data.data.regla_decision_texto || '';
        } else {
            console.error('Error al cargar regla de decisión:', data.message);
        }
    })
    .catch(error => {
        console.error('Error de red al cargar regla de decisión:', error);
    });
}

function guardarReglaDecision() {
    const muestraId = document.getElementById('regla_decision_muestra_id').value;
    const reglaDecisionTexto = document.getElementById('regla_decision_texto').value;
    
    if (!muestraId) {
        mostrarNotificacion('Error: No se encontró el ID de la muestra', 'error');
        return;
    }
    
    console.log('Guardando regla de decisión para muestra:', muestraId);
    console.log('Texto a guardar:', reglaDecisionTexto);
    
    const data = {
        muestra_id: muestraId,
        regla_decision_texto: reglaDecisionTexto
    };
    
    fetch('/muestras/guardar-regla-decision', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => {
        console.log('Respuesta del servidor:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Datos recibidos:', data);
        if (data.success) {
            mostrarNotificacion('Regla de decisión guardada exitosamente', 'success');
            cerrarModalReglaDecision();
            location.reload(); // Recargar para ver cambios
        } else {
            mostrarNotificacion('Error al guardar: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error de red:', error);
        mostrarNotificacion('Error de red al guardar: ' + error.message, 'error');
    });
}

function cerrarModalReglaDecision() {
    const modalElement = document.getElementById('modalReglaDecision');
    
    // Intentar múltiples métodos para cerrar el modal
    try {
        // Método 1: jQuery si está disponible (más compatible)
        if (typeof $ !== 'undefined' && $.fn.modal) {
            $('#modalReglaDecision').modal('hide');
            return;
        }
    } catch (e) {
        console.log('jQuery modal falló:', e);
    }
    
    try {
        // Método 2: Bootstrap 5 con nueva instancia (evita getInstance)
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            const modal = new bootstrap.Modal(modalElement);
            modal.hide();
            return;
        }
    } catch (e) {
        console.log('Bootstrap modal falló:', e);
    }
    
    // Método 3: Cerrar manualmente (siempre funciona)
    modalElement.style.display = 'none';
    modalElement.classList.remove('show');
    modalElement.classList.remove('modal');
    document.body.classList.remove('modal-open');
    
    // Remover backdrop si existe
    const backdrop = document.querySelector('.modal-backdrop');
    if (backdrop) {
        backdrop.remove();
    }
}

// Funciones para el modal de Versión
function abrirModalVersion(muestraId) {
    console.log('Abriendo modal de versión para muestra:', muestraId);

    document.getElementById('formVersion').reset();
    document.getElementById('version_muestra_id').value = muestraId;

    cargarDatosVersion(muestraId);

    const modalElement = document.getElementById('modalVersion');
    if (typeof $ !== 'undefined' && $.fn.modal) {
        $('#modalVersion').modal('show');
    } else if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        const modal = new bootstrap.Modal(modalElement);
        modal.show();
    } else {
        // Fallback: mostrar manualmente
        modalElement.style.display = 'block';
        modalElement.classList.add('show');
        document.body.classList.add('modal-open');
    }
}

function cargarDatosVersion(muestraId) {
    console.log('Cargando versión para muestra:', muestraId);
    
    fetch(`/muestras/obtener-version/${muestraId}`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('version_texto').value = data.data.version_texto || '';
        } else {
            console.error('Error al cargar versión:', data.message);
        }
    })
    .catch(error => {
        console.error('Error de red al cargar versión:', error);
    });
}

function guardarVersion() {
    const muestraId = document.getElementById('version_muestra_id').value;
    const versionTexto = document.getElementById('version_texto').value;
    
    if (!muestraId) {
        mostrarNotificacion('Error: No se encontró el ID de la muestra', 'error');
        return;
    }
    
    console.log('Guardando versión para muestra:', muestraId);
    console.log('Texto a guardar:', versionTexto);
    
    const data = {
        muestra_id: muestraId,
        version_texto: versionTexto
    };
    
    fetch('/muestras/guardar-version', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => {
        console.log('Respuesta del servidor:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Datos recibidos:', data);
        if (data.success) {
            mostrarNotificacion('Versión guardada exitosamente', 'success');
            cerrarModalVersion();
            location.reload(); // Recargar para ver cambios
        } else {
            mostrarNotificacion('Error al guardar: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error de red:', error);
        mostrarNotificacion('Error de red al guardar: ' + error.message, 'error');
    });
}

function cerrarModalVersion() {
    const modalElement = document.getElementById('modalVersion');
    
    // Intentar múltiples métodos para cerrar el modal
    try {
        // Método 1: jQuery si está disponible (más compatible)
        if (typeof $ !== 'undefined' && $.fn.modal) {
            $('#modalVersion').modal('hide');
            return;
        }
    } catch (e) {
        console.log('jQuery modal falló:', e);
    }
    
    try {
        // Método 2: Bootstrap 5 con nueva instancia (evita getInstance)
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            const modal = new bootstrap.Modal(modalElement);
            modal.hide();
            return;
        }
    } catch (e) {
        console.log('Bootstrap modal falló:', e);
    }
    
    // Método 3: Cerrar manualmente (siempre funciona)
    modalElement.style.display = 'none';
    modalElement.classList.remove('show');
    modalElement.classList.remove('modal');
    document.body.classList.remove('modal-open');
    
    // Remover backdrop si existe
    const backdrop = document.querySelector('.modal-backdrop');
    if (backdrop) {
        backdrop.remove();
    }
}

function cargarDatosExistentes(muestraId) {
    console.log('Cargando datos existentes para muestra:', muestraId);
    
    // Hacer petición AJAX para obtener los datos detallados
    fetch(`/muestras/obtener-resultados/${muestraId}`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        console.log('Datos recibidos del servidor:', data);
        
        if (data.success && data.resultados && data.resultados.length > 0) {
            console.log('Cargando resultados existentes...');
            data.resultados.forEach((resultado, index) => {
                console.log(`Resultado ${index}:`, resultado);
                console.log(`Identificación en resultado ${index}:`, resultado.identificacion_muestra);
                agregarFilaResultadoConDatos(resultado);
            });
        } else {
            console.log('No hay datos existentes, agregando fila vacía');
            // No hay datos existentes, agregar fila vacía
            agregarFilaResultado();
        }
    })
    .catch(error => {
        console.error('Error al cargar datos:', error);
        // En caso de error, agregar fila vacía
        agregarFilaResultado();
    });
}

function parsearResultadosExistentes(texto) {
    const resultados = [];
    
    console.log('Texto a parsear:', texto);
    
    // Dividir por "|" para obtener cada resultado
    const partes = texto.split('|');
    console.log('Partes divididas:', partes);
    
    partes.forEach((parte, index) => {
        const limpio = parte.trim();
        console.log(`Procesando parte ${index}:`, limpio);
        
        if (limpio) {
            // Buscar el patrón completo: "parametro: valor unidad (Método: metodo) [conformidad]"
            const matchCompleto = limpio.match(/^([^:]+):\s*([^(]+?)(?:\s*\(Método:\s*([^)]+)\))?(?:\s*\[([^\]]+)\])?$/);
            
            if (matchCompleto) {
                const parametro = matchCompleto[1].trim();
                const valorCompleto = matchCompleto[2].trim();
                const metodo = matchCompleto[3] ? matchCompleto[3].trim() : '';
                const conformidad = matchCompleto[4] ? matchCompleto[4].trim() : '';
                
                // Separar valor de unidades
                const valorMatch = valorCompleto.match(/^([^\s]+)(?:\s+(.+))?$/);
                const resultado = valorMatch ? valorMatch[1] : valorCompleto;
                const unidades = valorMatch && valorMatch[2] ? valorMatch[2] : '';
                
                const datosResultado = {
                    parametro: parametro,
                    resultado: resultado,
                    unidades: unidades,
                    metodo: metodo,
                    conformidad: conformidad,
                    // Valores por defecto para campos que no se guardan en el resumen
                    fecha_analisis: '',
                    valor_referencia: '',
                    incertidumbre: ''
                };
                
                console.log('Datos parseados:', datosResultado);
                resultados.push(datosResultado);
            } else {
                // Fallback: intentar parsear solo "parametro: valor unidad"
                const matchSimple = limpio.match(/^([^:]+):\s*([^\s]+(?:\s+[^\s]+)*?)(?:\s+(.+))?$/);
                if (matchSimple) {
                    const parametro = matchSimple[1].trim();
                    const valorCompleto = matchSimple[2].trim();
                    const unidades = matchSimple[3] ? matchSimple[3].trim() : '';
                    
                    const valorMatch = valorCompleto.match(/^([^\s]+)(?:\s+(.+))?$/);
                    const resultado = valorMatch ? valorMatch[1] : valorCompleto;
                    const unidadesExtra = valorMatch && valorMatch[2] ? valorMatch[2] : '';
                    
                    const datosResultado = {
                        parametro: parametro,
                        resultado: resultado,
                        unidades: unidades || unidadesExtra || '',
                        metodo: '',
                        conformidad: '',
                        fecha_analisis: '',
                        valor_referencia: '',
                        incertidumbre: ''
                    };
                    
                    console.log('Datos parseados (simple):', datosResultado);
                    resultados.push(datosResultado);
                } else {
                    console.log('No se pudo parsear:', limpio);
                }
            }
        }
    });
    
    console.log('Resultados finales:', resultados);
    return resultados;
}

function agregarFilaResultadoConDatos(datos) {
    console.log('Agregando fila con datos:', datos);
    console.log('Identificación de muestra en datos:', datos.identificacion_muestra);
    
    contadorFilas++;
    const tbody = document.getElementById('tablaResultados');
    
    // Formatear fecha para el input date
    let fechaFormateada = '';
    if (datos.fecha_analisis) {
        const fecha = new Date(datos.fecha_analisis);
        fechaFormateada = fecha.toISOString().split('T')[0];
    }
    
    const fila = document.createElement('tr');
    fila.innerHTML = `
        <td>
            <input type="date" class="form-control form-control-sm" name="fecha_analisis_${contadorFilas}" value="${fechaFormateada}">
        </td>
        <td>
            <select class="form-select form-select-sm" name="parametro_${contadorFilas}">
                <option value="">Seleccionar...</option>
                <option value="pH" ${datos.parametro === 'pH' ? 'selected' : ''}>pH</option>
                <option value="Turbidez" ${datos.parametro === 'Turbidez' ? 'selected' : ''}>Turbidez</option>
                <option value="Conductividad" ${datos.parametro === 'Conductividad' ? 'selected' : ''}>Conductividad</option>
                <option value="Cloro Residual" ${datos.parametro === 'Cloro Residual' ? 'selected' : ''}>Cloro Residual</option>
                <option value="Coliformes Totales" ${datos.parametro === 'Coliformes Totales' ? 'selected' : ''}>Coliformes Totales</option>
                <option value="E. coli" ${datos.parametro === 'E. coli' ? 'selected' : ''}>E. coli</option>
                <option value="Sólidos Disueltos" ${datos.parametro === 'Sólidos Disueltos' ? 'selected' : ''}>Sólidos Disueltos</option>
                <option value="Dureza Total" ${datos.parametro === 'Dureza Total' ? 'selected' : ''}>Dureza Total</option>
                <option value="Alcalinidad" ${datos.parametro === 'Alcalinidad' ? 'selected' : ''}>Alcalinidad</option>
                <option value="Nitratos" ${datos.parametro === 'Nitratos' ? 'selected' : ''}>Nitratos</option>
                <option value="Fosfatos" ${datos.parametro === 'Fosfatos' ? 'selected' : ''}>Fosfatos</option>
            </select>
        </td>
        <td>
            <input type="text" class="form-control form-control-sm" name="unidades_${contadorFilas}" placeholder="mg/L, NTU, etc." value="${datos.unidades || ''}">
        </td>
        <td>
            <input type="text" class="form-control form-control-sm" name="metodo_${contadorFilas}" placeholder="Método utilizado" value="${datos.metodo_utilizado || ''}">
        </td>
        <td>
            <input type="text" class="form-control form-control-sm" name="valor_referencia_${contadorFilas}" placeholder="Valor de referencia" value="${datos.valor_referencia || ''}">
        </td>
        <td>
            <input type="text" class="form-control form-control-sm" name="identificacion_muestra_${contadorFilas}" placeholder="Identificación de muestra" value="${datos.identificacion_muestra || ''}" title="Identificación de la muestra" style="min-width: 120px;">
        </td>
        <td>
            <input type="text" class="form-control form-control-sm" name="incertidumbre_${contadorFilas}" placeholder="±" value="${datos.incertidumbre || ''}">
        </td>
        <td>
            <select class="form-select form-select-sm" name="conformidad_${contadorFilas}">
                <option value="">Seleccionar...</option>
                <option value="Conforme" ${datos.declaracion_conformidad === 'Conforme' ? 'selected' : ''}>Conforme</option>
                <option value="No Conforme" ${datos.declaracion_conformidad === 'No Conforme' ? 'selected' : ''}>No Conforme</option>
                <option value="Pendiente" ${datos.declaracion_conformidad === 'Pendiente' ? 'selected' : ''}>Pendiente</option>
                <option value="N/R" ${datos.declaracion_conformidad === 'N/R' ? 'selected' : ''}>N/R</option>
            </select>
        </td>
    `;
    
    tbody.appendChild(fila);
}

function agregarFilaResultado() {
    contadorFilas++;
    const tbody = document.getElementById('tablaResultados');
    
    const fila = document.createElement('tr');
    fila.innerHTML = `
        <td>
            <input type="date" class="form-control form-control-sm" name="fecha_analisis_${contadorFilas}">
        </td>
        <td>
            <select class="form-select form-select-sm" name="parametro_${contadorFilas}">
                <option value="">Seleccionar...</option>
                <option value="pH">pH</option>
                <option value="Turbidez">Turbidez</option>
                <option value="Conductividad">Conductividad</option>
                <option value="Cloro Residual">Cloro Residual</option>
                <option value="Coliformes Totales">Coliformes Totales</option>
                <option value="E. coli">E. coli</option>
                <option value="Sólidos Disueltos">Sólidos Disueltos</option>
                <option value="Dureza Total">Dureza Total</option>
                <option value="Alcalinidad">Alcalinidad</option>
                <option value="Nitratos">Nitratos</option>
                <option value="Fosfatos">Fosfatos</option>
            </select>
        </td>
        <td>
            <input type="text" class="form-control form-control-sm" name="unidades_${contadorFilas}" placeholder="mg/L, NTU, etc.">
        </td>
        <td>
            <input type="text" class="form-control form-control-sm" name="metodo_${contadorFilas}" placeholder="Método utilizado">
        </td>
        <td>
            <input type="text" class="form-control form-control-sm" name="valor_referencia_${contadorFilas}" placeholder="Valor de referencia">
        </td>
        <td>
            <input type="text" class="form-control form-control-sm" name="identificacion_muestra_${contadorFilas}" placeholder="Identificación de muestra" style="min-width: 120px;">
        </td>
        <td>
            <input type="text" class="form-control form-control-sm" name="incertidumbre_${contadorFilas}" placeholder="±">
        </td>
        <td>
            <select class="form-select form-select-sm" name="conformidad_${contadorFilas}">
                <option value="">Seleccionar...</option>
                <option value="Conforme">Conforme</option>
                <option value="No Conforme">No Conforme</option>
                <option value="Pendiente">Pendiente</option>
                <option value="N/R">N/R</option>
            </select>
        </td>
    `;
    
    tbody.appendChild(fila);
}

function eliminarUltimaFila() {
    const tbody = document.getElementById('tablaResultados');
    if (tbody.children.length > 0) {
        tbody.removeChild(tbody.lastChild);
        contadorFilas--;
    }
}

function cerrarModalResultados() {
    console.log('Cerrando modal de resultados...');
    const modalElement = document.getElementById('modalResultadosLaboratorio');
    
    // Intentar múltiples métodos para cerrar el modal
    try {
        // Método 1: jQuery si está disponible (más compatible)
        if (typeof $ !== 'undefined' && $.fn.modal) {
            $('#modalResultadosLaboratorio').modal('hide');
            return;
        }
    } catch (e) {
        console.log('jQuery modal falló:', e);
    }
    
    try {
        // Método 2: Bootstrap 5 con nueva instancia (evita getInstance)
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            const modal = new bootstrap.Modal(modalElement);
            modal.hide();
            return;
        }
    } catch (e) {
        console.log('Bootstrap modal falló:', e);
    }
    
    // Método 3: Cerrar manualmente (siempre funciona)
    modalElement.style.display = 'none';
    modalElement.classList.remove('show');
    modalElement.classList.remove('modal');
    document.body.classList.remove('modal-open');
    
    // Remover backdrop si existe
    const backdrop = document.querySelector('.modal-backdrop');
    if (backdrop) {
        backdrop.remove();
    }
}

function guardarResultadosLaboratorio() {
    console.log('Iniciando guardado de resultados...');
    
    const muestraId = document.getElementById('muestra_id').value;
    console.log('Muestra ID:', muestraId);
    
    if (!muestraId) {
        showAlert('error', 'Error: No se encontró el ID de la muestra');
        return;
    }
    
    const formData = new FormData();
    formData.append('muestra_id', muestraId);
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
    
    // Recopilar datos de todas las filas
    const resultados = [];
    const filas = document.querySelectorAll('#tablaResultados tr');
    console.log('Filas encontradas:', filas.length);
    
    filas.forEach((fila, index) => {
        const datos = {
            fecha_analisis: fila.querySelector(`[name="fecha_analisis_${index + 1}"]`)?.value || '',
            parametro: fila.querySelector(`[name="parametro_${index + 1}"]`)?.value || '',
            unidades: fila.querySelector(`[name="unidades_${index + 1}"]`)?.value || '',
            metodo: fila.querySelector(`[name="metodo_${index + 1}"]`)?.value || '',
            valor_referencia: fila.querySelector(`[name="valor_referencia_${index + 1}"]`)?.value || '',
            identificacion_muestra: fila.querySelector(`[name="identificacion_muestra_${index + 1}"]`)?.value || '',
            resultado: fila.querySelector(`[name="parametro_${index + 1}"]`)?.value || '', // Usar parámetro como resultado
            incertidumbre: fila.querySelector(`[name="incertidumbre_${index + 1}"]`)?.value || '',
            conformidad: fila.querySelector(`[name="conformidad_${index + 1}"]`)?.value || ''
        };
        
        // Log específico para identificación de muestra
        const campoIdentificacion = fila.querySelector(`[name="identificacion_muestra_${index + 1}"]`);
        console.log(`Campo identificación fila ${index + 1}:`, campoIdentificacion);
        console.log(`Valor del campo:`, campoIdentificacion?.value);
        console.log(`Identificación de muestra fila ${index + 1}:`, datos.identificacion_muestra);
        console.log(`Datos fila ${index + 1}:`, datos);
        resultados.push(datos);
    });
    
    console.log('Resultados a enviar:', resultados);
    formData.append('resultados', JSON.stringify(resultados));
    
    // Mostrar indicador de carga
    const botonGuardar = document.querySelector('button[onclick="guardarResultadosLaboratorio()"]');
    const textoOriginal = botonGuardar.innerHTML;
    botonGuardar.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Guardando...';
    botonGuardar.disabled = true;
    
    // Enviar datos al servidor
    fetch('{{ route("muestras.guardar-resultados") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => {
        console.log('Respuesta del servidor:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('Datos recibidos:', data);
        if (data.success) {
            // Cerrar modal
            cerrarModalResultados();
            
            // Mostrar mensaje de éxito más prominente
            showAlert('success', '¡Excelente! Los resultados de laboratorio se han guardado exitosamente en la base de datos.');
            
            // Recargar página para mostrar cambios
            setTimeout(() => {
                location.reload();
            }, 2000);
        } else {
            showAlert('error', 'Error al guardar: ' + (data.message || 'Error desconocido'));
        }
    })
    .catch(error => {
        console.error('Error completo:', error);
        showAlert('error', 'Error al guardar los resultados: ' + error.message);
    })
    .finally(() => {
        // Restaurar botón
        botonGuardar.innerHTML = textoOriginal;
        botonGuardar.disabled = false;
    });
}

document.addEventListener('DOMContentLoaded', function() {
    // AdminLTE incluye Bootstrap 4 + jQuery; no cargar Bootstrap 5 por CDN (rompe modales).

    // Actualización en tiempo real de estadísticas
    function actualizarEstadisticas() {
        fetch('/admin/dashboard/estadisticas', {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Actualizar números principales con formato español
                document.getElementById('total-analisis').textContent = new Intl.NumberFormat('es-ES').format(data.estadisticas.total || 0);
                document.getElementById('total-cumplen').textContent = new Intl.NumberFormat('es-ES').format(data.estadisticas.completadas || 0);
                document.getElementById('total-en-analisis').textContent = new Intl.NumberFormat('es-ES').format(data.estadisticas.en_proceso || 0);
                document.getElementById('total-buenos').textContent = new Intl.NumberFormat('es-ES').format(data.estadisticas.buenos || 0);
                
                // Actualizar porcentajes
                const total = data.estadisticas.total || 0;
                const porcentajeCumplen = total > 0 ? ((data.estadisticas.completadas || 0) / total * 100).toFixed(1) : 0;
                const porcentajeEnAnalisis = total > 0 ? ((data.estadisticas.en_proceso || 0) / total * 100).toFixed(1) : 0;
                const porcentajeBuenos = total > 0 ? ((data.estadisticas.buenos || 0) / total * 100).toFixed(1) : 0;
                
                document.getElementById('porcentaje-cumplen').textContent = porcentajeCumplen;
                document.getElementById('porcentaje-en-analisis').textContent = porcentajeEnAnalisis;
                document.getElementById('porcentaje-buenos').textContent = porcentajeBuenos;
            }
        })
        .catch(error => {
            console.error('Error al actualizar estadísticas:', error);
        });
    }

    // Actualizar estadísticas cada 30 segundos
    setInterval(actualizarEstadisticas, 30000);
    
        // Actualizar cuando se detecta cambio en el localStorage (otra pestaña hizo cambios)
        window.addEventListener('storage', function(e) {
            if (e.key === 'muestras_actualizadas') {
                actualizarEstadisticas();
            }
        });

        // Función para limpiar todos los datos desde el dashboard
        window.limpiarTodosLosDatos = function() {
            if (confirm('¿Está seguro de que desea eliminar TODAS las muestras de la base de datos? Esta acción no se puede deshacer y eliminará todos los datos actuales.')) {
                if (confirm('Esta acción eliminará permanentemente todas las muestras. ¿Continuar?')) {
                    // Mostrar indicador de carga
                    mostrarNotificacion('Eliminando todas las muestras...', 'info');
                    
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
                        if (data.success) {
                            mostrarNotificacion(data.message, 'success');
                            
                            // Recargar la página para mostrar los cambios
                            setTimeout(() => {
                                window.location.reload();
                            }, 2000);
                        } else {
                            mostrarNotificacion('Error: ' + data.message, 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        mostrarNotificacion('Error de conexión al limpiar los datos', 'error');
                    });
                }
            }
        };
    
    // Eventos adicionales para cerrar modales
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const activeModal = document.querySelector('.modal.show');
            if (activeModal) {
                closeModal(activeModal.id);
            }
        }
    });
    
    // Botón Cancelar universal: cualquier elemento con [data-close-modal]
    document.addEventListener('click', function (e) {
        const trigger = e.target.closest('[data-close-modal]');
        if (!trigger) return;
        e.preventDefault();
        const modalEl = trigger.closest('.modal');
        if (modalEl && modalEl.id) {
            closeModal(modalEl.id);
        } else if (modalEl && typeof $ !== 'undefined' && $.fn.modal) {
            $(modalEl).modal('hide');
        }
    });

    // Compatibilidad con botones que llaman closeModal('id')
});

// Función para confirmar salida del sistema
function confirmarSalida() {
    if (confirm('¿Está seguro de que desea cerrar sesión?')) {
        // Buscar el formulario de logout y enviarlo
        const logoutForm = document.getElementById('logout-form');
        if (logoutForm) {
            logoutForm.submit();
        } else {
            // Si no encuentra el formulario, redirigir manualmente
            window.location.href = '/logout';
        }
    }
}
</script>
@endsection
