@php
    $m = $muestra;
    $r = $resultados ?? collect();
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informe de Resultados - {{ $m->codigo_informe ?? $m->codigo_muestra }}</title>
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}">
    <style>
        body { font-family: Arial, Helvetica, sans-serif; font-size: 12px; color: #111; }
        
        /* CSS específico para impresión */
        @media print {
            html, body { height: auto; min-height: 100vh; margin: 0; padding: 0; }
            body { display: flex; flex-direction: column; min-height: 100vh; }
            .container { min-height: 92vh; } /* fuerza a ocupar la página */
            .print-spacer { display: block; flex: 1 0 auto; }
            .footer-print-only {
                display: block !important;
                position: static; /* se mantiene dentro del flujo */
                width: 100%;
                margin-top: 0; /* el empuje lo hace el spacer */
                padding: 8px 0;
                color: #666;
                font-size: 10px;
                line-height: 1.2;
                page-break-inside: avoid;
                break-inside: avoid;
                border-top: 1px solid #ddd; /* referencia visual */
                padding-top: 6px; /* un renglón de separación */
            }
        }

        /* Estilos específicos cuando se renderiza como PDF con Dompdf */
        .pdf-mode .footer-print-only {
            position: fixed;
            bottom: 10px;
            left: 30px;
            right: 30px;
            border-top: none;
            padding-top: 0;
        }
        
        /* Ocultar footer en vista normal */
        .footer-print-only {
            display: none;
        }
        .print-spacer { display: none; }
        .container { width: 100%; max-width: 1000px; margin: 0 auto; }
        .section-title { background: #e8f4f8; font-weight: bold; padding: 6px 8px; margin-top: 14px; }
        .muted { color: #666; font-size: 11px; }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { border: 1px solid #999; padding: 6px; }
        .table th { background: #efefef; }
        .header { display:flex; justify-content: space-between; align-items: center; margin-bottom: 8px; }
        .badge { background: #ffe94d; padding: 2px 6px; border-radius: 3px; font-weight: bold; }
        .header-title { text-align: center; line-height: 1.3; font-weight: bold; }
        .header-sub { text-align: center; }
        .logo { height: 70px; }
        @media print {
            .no-print { display: none !important; }
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body class="{{ request()->routeIs('muestras.informe.pdf') ? 'pdf-mode' : '' }}">
<div class="container">
    <div class="no-print" style="text-align:right; margin: 8px 0;">
        <button onclick="window.print()" class="btn btn-primary">
            <i class="fas fa-print"></i> Imprimir
        </button>
    </div>

    @php
        // Usar los archivos exactos que existen: milaab.png y miIdeam.png
        $pathLaab = public_path('images/milaab.png');
        $pathIdeam = public_path('images/miIdeam.png');
        
        $srcLaab = file_exists($pathLaab) ? ('data:image/png;base64,' . base64_encode(file_get_contents($pathLaab))) : asset('images/milaab.png');
        $srcIdeam = file_exists($pathIdeam) ? ('data:image/png;base64,' . base64_encode(file_get_contents($pathIdeam))) : asset('images/miIdeam.png');
    @endphp

    <div class="header">
        <div style="width:20%; text-align:left;">
            <img src="{{ $srcLaab }}" alt="LAA" class="logo" style="display:block; max-height:70px; width:auto;">
        </div>
        <div style="width:60%;">
            <div class="header-title">INFORME DE RESULTADOS</div>
            <div class="header-sub">PROCESO MUESTREO Y ANÁLISIS</div>
            <div class="header-sub" style="margin-top:4px;">
                Informe No. {{ $m->codigo_informe ?? 'ILAB XXXX-XX' }}
                &nbsp;&nbsp;versión XX
                &nbsp;&nbsp;Fecha Emisión: <span class="badge">{{ $fecha_emision }}</span>
            </div>
        </div>
        <div style="width:20%; text-align:right;">
            <img src="{{ $srcIdeam }}" alt="IDEAM" class="logo" style="display:block; max-height:70px; width:auto;">
        </div>
    </div>

    <div class="section-title">1. INFORMACIÓN DEL CLIENTE</div>
    <table class="table">
        <tr>
            <th style="width:15%">Cliente</th><td colspan="3">{{ $m->cliente ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Dirección</th><td colspan="3">{{ $m->direccion ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Teléfono</th><td>{{ $m->telefono ?? 'N/A' }}</td>
            <th style="width:15%">E-mail</th><td>{{ $m->email ?? 'N/A' }}</td>
        </tr>
    </table>

    <div class="section-title">2. INFORMACIÓN DE LA MUESTRA</div>
    <table class="table">
        <tr>
            <th style="width:15%">Código de Muestra</th><td>{{ $m->codigo_muestra ?? 'N/A' }}</td>
            <th style="width:15%">Fecha de Recepción</th><td>{{ $m->fecha_recepcion ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Hora de Recepción</th><td>{{ $m->hora_recepcion ?? 'N/A' }}</td>
            <th>Tipo de Agua</th><td>{{ $m->tipo_agua ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Fecha de Muestreo</th><td>{{ $m->fecha_muestreo ?? 'N/A' }}</td>
            <th>Hora de Muestreo</th><td>{{ $m->hora_muestreo ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Punto de Muestreo</th><td>{{ $m->punto_muestreo ?? 'N/A' }}</td>
            <th>Coordenadas</th><td>{{ $m->coordenadas ?? 'N/A' }}</td>
        </tr>
    </table>

    <div class="section-title">3. RESULTADOS DE LABORATORIO</div>
    @if($r->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>Fecha Análisis</th>
                    <th>Parámetro</th>
                    <th>Unidades</th>
                    <th>Método Utilizado</th>
                    <th>Valor de Referencia</th>
                    <th>Identificación de la Muestra</th>
                    <th>± Incertidumbre</th>
                    <th>Declaración de Conformidad</th>
                </tr>
            </thead>
            <tbody>
                @foreach($r as $resultado)
                <tr>
                    <td>{{ $resultado->fecha_analisis ?? 'N/A' }}</td>
                    <td>{{ $resultado->parametro ?? 'N/A' }}</td>
                    <td>{{ $resultado->unidades ?? 'N/A' }}</td>
                    <td>{{ $resultado->metodo_utilizado ?? 'N/A' }}</td>
                    <td>{{ $resultado->valor_referencia ?? 'N/A' }}</td>
                    <td>{{ $resultado->identificacion_muestra ?? 'N/A' }}</td>
                    <td>{{ $resultado->incertidumbre ?? 'N/A' }}</td>
                    <td>{{ $resultado->declaracion_conformidad ?? 'N/A' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="muted">No hay resultados de laboratorio disponibles.</p>
    @endif

    <div class="section-title">4. CONTROL DEL SERVICIO</div>
    <table class="table">
        <tr>
            <th style="width:15%">No conformidades</th><td colspan="3">{{ $m->no_conformidades ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Observaciones</th><td colspan="3">{{ $m->observaciones ?? 'N/A' }}</td>
        </tr>
    </table>

    <div class="section-title">5.1 DESCARGO DE RESPONSABILIDAD</div>
    <p><strong>Externo:</strong> la toma de la muestra no fue realizada por el LAA. El análisis de la muestra partió tal y como fue recibida.</p>
    
    @if(!empty($m->desviaciones_texto))
        <div style="background-color: #ffffcc; padding: 10px; margin: 10px 0; border-left: 4px solid #ffcc00;">
            <strong>Desviaciones:</strong><br>
            {{ $m->desviaciones_texto }}
        </div>
    @else
        <div style="background-color: #ffffcc; padding: 10px; margin: 10px 0; border-left: 4px solid #ffcc00;">
            <strong>Desviaciones:</strong> No se presentaron desviaciones durante el análisis.
        </div>
    @endif

    <div class="section-title">6. OBSERVACIONES</div>
    @if(!empty($m->observaciones_personalizadas))
        <div style="white-space: pre-line;">{{ $m->observaciones_personalizadas }}</div>
    @else
        <ol>
            <li>Los parámetros pH, oxígeno disuelto y conductividad se midieron in situ.</li>
            <li>Los análisis se realizaron conforme a las referencias normativas relacionadas en el capítulo 3. ítem "Método utilizado".</li>
            <li style="background-color: #ffffcc; padding: 5px; margin: 5px 0;">*DBO5: Los valores reportados para la DBO5 corresponden a ensayos de inhibición de nitrificación con TCMP. Por tanto se corresponden a la DBO carbonacea (CDBO5)</li>
        </ol>
    @endif
    <p>{{ $m->observaciones ?? '' }}</p>

    <div class="section-title">7. REGLA DE DECISIÓN</div>
    @if(!empty($m->regla_decision_texto))
        <div style="background-color: #ffffcc; padding: 15px; margin: 15px 0; border-left: 4px solid #ffcc00; white-space: pre-line;">{{ $m->regla_decision_texto }}</div>
    @else
        <div style="background-color: #ffffcc; padding: 15px; margin: 15px 0; border-left: 4px solid #ffcc00;">
            <p>Los valores reportados en el ítem "Valor de referencia" del capítulo 3. Resultados de laboratorio son tomados del Capítulo 123, Artículo 123 de la Resolución XXX de 123 para vertimientos</p>
            
            <p>De acuerdo con los requisitos de la norma NTC-ISO/IEC 17025:2017, nuestro laboratorio informa sobre la gestión de la incertidumbre de la medición al declarar la conformidad de los resultados.</p>
            
            <p><strong>a) Declaración de Conformidad:</strong> La columna "Declaración de conformidad" en nuestros informes indica si los resultados de los parámetros analizados cumplen o no con los valores de referencia establecidos, considerando la incertidumbre de medición asociada, cuando no el valor de referencia no se haya definido como un valor numerico establecido (Analisis y Reporte), la declaración de conformidad no es aplicable.</p>
            
            <p><strong>b) Regla de Decisión:</strong> La regla de decisión aplicada es la de Aceptación Simple, conforme a la guía ILAC-G8:09/2019. Esta regla se implementa con un bajo riesgo de aceptación falsa (probabilidad de aceptación falsa, PFA, menor al 50%).</p>
            
            <p><strong>c) Anexo para Límites Críticos:</strong> Cuando los resultados experimentales se aproximan a los límites normativos, un anexo gráfico será adjuntado (Representación gráfica para aplicación de la regla de decisión, F-MA-111). Este anexo detallará el nivel de riesgo, cuantificando la probabilidad de aceptación o rechazo incorrecto, dado que la incertidumbre de la medición podría afectar la determinación inequívoca de la conformidad.</p>
        </div>
    @endif

    @if(!empty($m->version_texto))
        <p style="text-align: center; margin: 15px 0;">{{ $m->version_texto }}</p>
    @else
        <p style="text-align: center; margin: 15px 0;"><strong>Versión xx:</strong> Esta versión reemplaza a la versión xx del llab xxxx con fecha aaaa-mm-dd.</p>
    @endif

    <div class="section-title">7.1 FIRMAS</div>
    <table class="table" style="margin-top: 20px;">
        <tr>
            <td style="width: 33%; height: 80px; vertical-align: top; text-align: center; padding: 15px;">
                @php
                    $firmaJhonatan = '';
                    $rutaJhonatan = public_path('images/firmaJhonatan.png');
                    if(file_exists($rutaJhonatan)) {
                        try {
                            $firmaJhonatan = 'data:image/png;base64,' . base64_encode(file_get_contents($rutaJhonatan));
                        } catch (Exception $e) {
                            $firmaJhonatan = asset('images/firmaJhonatan.png');
                        }
                    }
                @endphp
                @if($firmaJhonatan)
                    <div style="margin-bottom: 5px; background: transparent;">
                        <img src="{{ $firmaJhonatan }}" style="height: 45px; width: 120px; object-fit: cover; object-position: center; background: transparent; filter: contrast(2) brightness(1.2) saturate(0.5) hue-rotate(0deg); opacity: 0.9;" alt="Firma Jhonatan">
                    </div>
                @else
                    <div style="border-bottom: 1px solid #000; margin-bottom: 10px; padding-bottom: 5px;">
                        &nbsp;
                    </div>
                @endif
                <strong>Analista Fisicoquímico</strong><br>
                <strong>Jhonatan</strong><br>
                Matrícula No. <br>
                <em>Elaboró</em>
            </td>
            <td style="width: 34%; height: 120px; vertical-align: top; text-align: center; padding: 15px;">
                @php
                    $selloLaab = '';
                    $rutaSello = public_path('images/Sello.png');
                    if(file_exists($rutaSello)) {
                        try {
                            $selloLaab = 'data:image/png;base64,' . base64_encode(file_get_contents($rutaSello));
                        } catch (Exception $e) {
                            $selloLaab = asset('images/Sello.png');
                        }
                    }
                @endphp
                @if($selloLaab)
                    <div style="margin-bottom: 15px; background: transparent;">
                        <img src="{{ $selloLaab }}" style="height: 70px; width: 70px; object-fit: contain; object-position: center; background: transparent; filter: contrast(2) brightness(1.2) saturate(0.5) hue-rotate(0deg); opacity: 0.9; border-radius: 50%;" alt="Sello LAA">
                    </div>
                @endif
                <div style="font-family: Arial, sans-serif; font-weight: 520; font-size: 14px; color: #333; line-height: 1.2;">
                    FIN DEL INFORME DE RESULTADOS
                </div>
            </td>
            <td style="width: 33%; height: 80px; vertical-align: top; text-align: center; padding: 15px;">
                @php
                    $firmaStefania = '';
                    $rutaStefania = public_path('images/firmaStefania.png');
                    if(file_exists($rutaStefania)) {
                        try {
                            $firmaStefania = 'data:image/png;base64,' . base64_encode(file_get_contents($rutaStefania));
                        } catch (Exception $e) {
                            $firmaStefania = asset('images/firmaStefania.png');
                        }
                    }
                @endphp
                @if($firmaStefania)
                    <div style="margin-bottom: 5px; background: transparent;">
                        <img src="{{ $firmaStefania }}" style="height: 45px; width: 120px; object-fit: cover; object-position: center; background: transparent; filter: contrast(2) brightness(1.2) saturate(0.5) hue-rotate(0deg); opacity: 0.9;" alt="Firma Stefania">
                    </div>
                @else
                    <div style="border-bottom: 1px solid #000; margin-bottom: 10px; padding-bottom: 5px;">
                        &nbsp;
                    </div>
                @endif
                <strong>Coordinadora Laboratorio LAA</strong><br>
                <strong>Stefania López</strong><br>
                Matrícula No. <br>
                <em>Revisó y Aprobó</em>
            </td>
        </tr>
    </table>
            <!-- Footer dentro del cuerpo del documento, más abajo -->
            <div style="margin-top: 600px; text-align: center; font-size: 10px; color: #666; line-height: 1.2;">
                Alvernia. El Sitio Km 3 Vía Mapachico, Pasto (N). Celular: 3206666578. E-mail: labanalisis@umariana.edu.co Código: F-MA-32, versión: 09. 2025-09-11
            </div>
        </div>
    </body>
</html>
