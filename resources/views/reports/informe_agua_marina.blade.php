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
            bottom: 10px; /* exactamente al borde inferior visible */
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
        // Usar el archivo del logo LAA
        $pathLaab = public_path('images/milaab.png');
        $srcLaab = file_exists($pathLaab) ? ('data:image/png;base64,' . base64_encode(file_get_contents($pathLaab))) : asset('images/milaab.png');
    @endphp

    <div class="header">
        <div style="width:20%; text-align:left;">
            <img src="{{ $srcLaab }}" alt="LAA" class="logo" style="display:block; max-height:70px; width:auto;">
        </div>
        <div style="width:80%;">
            <div class="header-title">INFORME DE RESULTADOS</div>
            <div class="header-sub">PROCESO MUESTREO Y ANÁLISIS</div>
            <div class="header-sub" style="margin-top:4px;">
                Informe No. {{ $m->codigo_informe ?? 'ILAB XXXX-XX' }}
                &nbsp;&nbsp;versión XX
                &nbsp;&nbsp;Fecha Emisión: <span class="badge">{{ $fecha_emision }}</span>
            </div>
        </div>
    </div>

    <div class="section-title">1. INFORMACIÓN DEL CLIENTE</div>
    <table class="table">
        <tr>
            <th style="width:15%">Cliente</th><td colspan="3">{{ $m->cliente ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Dirección</th><td>{{ $m->direccion ?? 'N/A' }}</td>
            <th>Teléfono</th><td>{{ $m->telefono ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>e-mail</th><td colspan="3">{{ $m->email ?? 'N/A' }}</td>
        </tr>
    </table>

    <div class="section-title">2. INFORMACIÓN DE LA MUESTRA</div>
    <table class="table">
        <tr>
            <th style="width:15%">Tipo de agua</th>
            <td style="width:35%">{{ $tipo_agua_normalizado }}</td>
            <th style="width:20%">Responsable muestreo</th>
            <td>{{ $m->responsable ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Identificación de la muestra</th>
            <td>{{ $m->codigo_muestra ?? 'N/A' }}</td>
            <th>Fecha de toma (aaaa-mm-dd)</th>
            <td>{{ $m->fecha_ins ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Hora de toma (hh:mm)</th>
            <td>{{ $m->hora_ins ?? 'N/A' }}</td>
            <th>Fecha de recepción (aaaa-mm-dd)</th>
            <td>{{ $m->fecha_asig ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Hora de recepción (hh:mm)</th>
            <td>{{ $m->hora_asig ?? 'N/A' }}</td>
            <th>Punto de recolección</th>
            <td>{{ $m->lugar_toma ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Aspecto de la muestra</th>
            <td colspan="3">{{ $m->aspecto ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td colspan="4" class="muted">El muestreo se desarrolló con base en el procedimiento vigente del LAA.</td>
        </tr>
    </table>

    <div class="section-title">3. RESULTADOS DE LABORATORIO</div>
    <div class="muted">Métodos Analíticos: Basados en Standard Methods for the Examination of Water and Wastewater 24TH Edition.</div>

    <table class="table" style="margin-top:6px;">
        <thead>
            <tr>
                <th style="width:12%">Fecha Análisis aaaa-mm-dd</th>
                <th style="width:15%">PARÁMETRO</th>
                <th style="width:10%">UNIDADES</th>
                <th style="width:15%">MÉTODO UTILIZADO</th>
                <th style="width:12%">VALOR DE REFERENCIA</th>
                <th style="width:15%">IDENTIFICACIÓN DE LA MUESTRA</th>
                <th style="width:8%">± Incertidumbre</th>
                <th style="width:13%">Declaración de Conformidad</th>
            </tr>
        </thead>
        <tbody>
        @forelse($r as $d)
            <tr>
                <td>{{ optional($d->fecha_analisis)->format('Y-m-d') ?? 'N/A' }}</td>
                <td>{{ $d->parametro }}</td>
                <td>{{ $d->unidades ?? 'N/A' }}</td>
                <td>{{ $d->metodo_utilizado ?? 'N/A' }}</td>
                <td>{{ $d->valor_referencia ?? 'N/A' }}</td>
                <td>{{ $d->identificacion_muestra ?? 'N/A' }}</td>
                <td>{{ $d->incertidumbre ?? 'N/A' }}</td>
                <td>{{ $d->declaracion_conformidad ?? 'N/A' }}</td>
            </tr>
        @empty
            <tr><td colspan="8" style="text-align:center;">Sin resultados registrados</td></tr>
        @endforelse
        </tbody>
    </table>

    <p class="muted" style="margin-top:10px;">
        Los parámetros con (*) se encuentran acreditados por el IDEAM. La incertidumbre de los resultados se reporta con un nivel de confianza del 95%.
    </p>

    <div class="section-title">4. CONFIDENCIALIDAD</div>
    <p>Este informe de laboratorio es válido únicamente para las muestras analizadas y relacionadas en él. Cualquier reproducción parcial requiere autorización del LAA.</p>

    <div class="section-title">5. RESPONSABILIDAD</div>
    <p>Este informe solo será válido si se encuentra firmado por el Analista fisicoquímico y el Coordinador del Laboratorio.</p>

    <div class="section-title">5.1 DESCARGO DE RESPONSABILIDAD</div>
    <p><strong>Externo:</strong> la toma de la muestra no fue realizada por el LAA. El análisis de la muestra partió tal y como fue recibida.</p>
    <div style="background-color: #ffffcc; padding: 10px; margin: 10px 0; border-left: 4px solid #ffcc00;">
        <strong>Desviaciones:</strong> 
        @if(!empty($m->desviaciones_texto))
            {{ $m->desviaciones_texto }}
        @else
            El laboratorio de análisis ambiental, no se hace responsable de cualquier desviación relacionada a los parámetro (s) (citar parámetro(s)), Que puedan surgir como consecuencia del incumplimiento de alguna de las especificaciones dadas para variable(s) de la muestra.
        @endif
    </div>

    <div class="section-title">6. OBSERVACIONES</div>
    @if(!empty($m->observaciones_personalizadas))
        <div style="white-space: pre-line;">{{ $m->observaciones_personalizadas }}</div>
    @else
        <ol>
            <li>Los parámetros pH, oxígeno disuelto y conductividad se midieron in situ</li>
            <li style="background-color: #ffffcc; padding: 8px; margin: 5px 0; border-left: 4px solid #ffcc00;">
                <strong>DBO5:</strong> Los valores reportados para la DBO5 corresponden a ensayos de inhibición de nitrificación con TCMP. Por tanto se corresponden a la DBO carbonácea (CDBO5)
            </li>
            <li>Las muestras fisicoquímicas serán descartadas por el laboratorio 4 días después de entregado el informe, las microbiológicas se descartarán después de su procesamiento.</li>
            <li>Los resultados de los análisis de laboratorio reportados en este documento fueron realizados en las instalaciones del LAA, a excepción de los parámetros in situ.</li>
            <li>La incertidumbre de los métodos solo será reportada cuando el cliente así lo solicite o cuando ésta afecte al cumplimiento con los límites de una especificación</li>
            <li>Los análisis se realizaron conforme a las referencias normativas relacionadas en el capítulo 3. ítem "Método utilizado".</li>
        </ol>
    @endif
    <p>{{ $m->observaciones ?? '' }}</p>


    <div class="section-title">7. REGLA DE DECISIÓN</div>
    @if(!empty($m->regla_decision_texto))
        <div style="background-color: #ffffcc; padding: 15px; margin: 15px 0; border-left: 4px solid #ffcc00; white-space: pre-line;">{{ $m->regla_decision_texto }}</div>
    @else
        <div style="background-color: #ffffcc; padding: 15px; margin: 15px 0; border-left: 4px solid #ffcc00;">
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



