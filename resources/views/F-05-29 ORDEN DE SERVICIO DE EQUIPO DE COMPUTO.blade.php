<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>ORDEN DE SERVICIO DE EQUIPO DE CÓMPUTO</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 18px 28px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #001028;
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td, th {
            border: 1px solid #888;
        }

        .header {
            height: 70px;
            margin-bottom: 16px;
        }

        .logo-cell {
            width: 21%;
            text-align: center;
            vertical-align: middle;
            border: 2px solid #888;
        }

        .logo {
            max-width: 95%;
            max-height: 58px;
        }

        .header-info {
            width: 79%;
            text-align: center;
            vertical-align: middle;
            border: 2px solid #888;
        }

        .company {
            color: #0073B5;
            font-size: 13px;
            margin: 0 0 12px;
        }

        .document-title {
            font-size: 12px;
            font-weight: bold;
            margin: 0 0 3px;
        }

        .document-code {
            background: #f1a878;
            color: #fff;
            font-weight: bold;
            font-size: 9px;
            padding: 3px;
            margin: 0;
            text-align: center;
        }

        .general {
            margin-bottom: 45px;
        }

        .general td {
            height: 34px;
            padding: 4px;
            vertical-align: top;
        }

        .field-label {
            display: block;
            font-size: 11px;
            margin-bottom: 5px;
        }

        .field-value {
            font-size: 11px;
            font-weight: bold;
        }

        .center {
            text-align: center;
        }

        .maintenance-type {
            vertical-align: middle !important;
        }

        .check {
            display: inline-block;
            width: 12px;
            height: 12px;
            border: 1px solid #222;
            vertical-align: middle;
            margin: 0 8px 0 3px;
            text-align: center;
            line-height: 11px;
        }

        .check.checked {
            font-weight: bold;
        }

        .activities {
            margin-bottom: 18px;
        }

        .activities td {
            height: 23px;
            padding: 3px 8px;
            width: 50%;
        }

        .activity-check {
            display: inline-block;
            width: 12px;
            height: 12px;
            border: 1px solid #222;
            margin-right: 7px;
            vertical-align: middle;
            text-align: center;
            line-height: 11px;
        }

        .section-box td {
            vertical-align: top;
            padding: 4px;
        }

        .section-title {
            height: 23px;
            background: #1E4E79;
            color: white;
            text-align: center;
            font-weight: bold;
            padding: 5px !important;
        }

        .summary-box {
            height: 165px;
        }

        .materials-box {
            height: 125px;
        }

        .observations-box {
            height: 125px;
        }

        .content-text {
            padding-top: 5px;
            font-size: 11px;
        }

        .signatures {
            margin-top: 18px;
            page-break-inside: avoid;
        }

        .signatures td {
            width: 33.33%;
            height: 118px;
            text-align: center;
            vertical-align: bottom;
            padding: 5px;
        }

        .signature-space {
            height: 85px;
            vertical-align: bottom;
            text-align: center;
        }

        .signature-img {
            max-height: 65px;
            max-width: 170px;
        }

        .signature-name {
            font-size: 10px;
            margin-bottom: 5px;
        }

        .signature-label {
            background: #1E4E79;
            color: white;
            height: 22px !important;
            padding: 4px !important;
            text-align: center;
            font-size: 11px;
        }

        .no-border {
            border: none !important;
        }

        .small {
            font-size: 9px;
        }

        tr {
            page-break-inside: avoid;
        }
        
        pre {
            white-space: pre-wrap;      /* conserva saltos de línea */
            word-wrap: break-word;      /* compatibilidad */
            overflow-wrap: break-word;  /* corta palabras largas */
            word-break: break-word;     /* fuerza cortes */
            margin: 0;
            font-family: "DejaVu Sans", sans-serif;
            font-size: inherit;
        }
    </style>
</head>

<body>

@php
    $typeMtto = strtoupper(trim($orderData->type_mtto ?? ''));

    $autorizoNombre = $autorizo
        ? trim(($autorizo->name ?? '') . ' ' . ($autorizo->a_paterno ?? '') . ' ' . ($autorizo->a_materno ?? ''))
        : '';

    $realizoNombre = $realizo
        ? trim(($realizo->name ?? '') . ' ' . ($realizo->a_paterno ?? '') . ' ' . ($realizo->a_materno ?? ''))
        : '';

    $creadorNombre = $creador
        ? trim(($creador->name ?? '') . ' ' . ($creador->a_paterno ?? '') . ' ' . ($creador->a_materno ?? ''))
        : '';

    $usuarioEquipo = $orderData->equipment_user ?? '';
@endphp

{{-- ENCABEZADO --}}
<table class="header">
    <tr>
        <td class="logo-cell">
            @if($logoImage)
                <img src="{{ $logoImage }}" class="logo">
            @else
                <strong>TRAMUSA</strong>
            @endif
        </td>
        <td class="header-info">
            <p class="company">TRAMUSA CARRIER S.A. DE C.V.</p>
            <p class="document-title">
                ORDEN DE SERVICIO DE EQUIPO DE CÓMPUTO
            </p>
            <p class="document-code">
                MANTENIMIENTO &nbsp; F-05-29
                &nbsp; PERIODICIDAD: SEGÚN NECESIDAD
                &nbsp; RESGUARDO: 2 AÑOS / IMPRESO
            </p>
        </td>
    </tr>
</table>

{{-- INFORMACIÓN GENERAL --}}
<table class="general">
    <tr>
        <td colspan="2" style="width: 50%;">
            <span class="field-label">Fecha y hora de entrada a mantenimiento:</span>
            <span class="field-value">
                {{ optional($orderData->started_at)->format('d/m/Y H:i') ?? '' }}
            </span>
        </td>
        <td colspan="2" style="width: 50%;">
            <span class="field-label">Fecha y hora de salida de mantenimiento:</span>
            <span class="field-value">
                {{ optional($orderData->finished_at)->format('d/m/Y H:i') ?? '' }}
            </span>
        </td>
    </tr>
    <tr>
        <td colspan="2" style="width: 50%;">
            <span class="field-label">Área:</span>
            <span class="field-value">{{ $orderData->area ?? '' }}</span>
        </td>
        <td style="width: 28%;" class="maintenance-type">
            <span class="field-label center">Tipo de mantenimiento</span>
            <div class="center">
                <span>
                    Preventivo
                    <span class="check">
                        {{ $typeMtto === 'PREVENTIVO' ? 'X' : 'X' }}
                    </span>
                </span>
                <span>
                    Correctivo
                    <span class="check">
                        {{ $typeMtto === 'CORRECTIVO' ? 'X' : '' }}
                    </span>
                </span>
            </div>
        </td>
        <td style="width: 22%;">
            <span class="field-label">Folio:</span>
            <span class="field-value">OS-{{ $orderData->id }}</span>
        </td>
    </tr>
    <tr>
        <td colspan="2" style="width: 50%;">
            <span class="field-label">Responsable del mantenimiento:</span>
            <span class="field-value">{{ $realizoNombre }}</span>
        </td>
        <td style="width: 25%;">
            <span class="field-label">Tipo de equipo:</span>
            <span class="field-value">{{ $orderData->equipment ?? '' }}</span>
        </td>
        <td style="width: 25%;">
            <span class="field-label">Marca / Modelo:</span>
            <span class="field-value">{{ $orderData->equipment_model ?? '' }}</span>
        </td>
    </tr>
</table>

{{-- ACTIVIDADES --}}
<table class="activities">
    @forelse($activities->chunk(2) as $row)
        <tr>
            @foreach($row as $activity)
                <td>
                    {{ $activity->description }}
                </td>
            @endforeach

            @if($row->count() === 1)
                <td></td>
            @endif
        </tr>
    @empty
        <tr>
            <td colspan="2" class="center">
                No hay actividades registradas.
            </td>
        </tr>
    @endforelse
</table>

{{-- RESUMEN --}}
<table class="section-box">
    <tr>
        <td class="summary-box">
            <span class="field-label">Resumen del mantenimiento:</span>

            <div class="content-text">
                <pre>{{ $orderData->summary ?? '' }}</pre>
            </div>
        </td>
    </tr>
</table>

{{-- MATERIALES --}}
<table class="section-box">
    <tr>
        <td class="materials-box">
            <span class="field-label">Refacciones empleadas:</span>

            <div class="content-text">
                <pre>{{ $orderData->materials ?? '' }}</pre>
            </div>
        </td>
    </tr>
</table><br><br>

{{-- COMENTARIOS --}}
<table class="section-box">
    <tr>
        <td class="section-title">
            Comentarios u observaciones
        </td>
    </tr>

    <tr>
        <td class="observations-box">
            <div class="content-text">
                <pre>{{ $orderData->observations ?? '' }}</pre>
            </div>
        </td>
    </tr>
</table>

{{-- FIRMAS --}}
<table class="signatures">
    <tr>
        <td>
            <div class="signature-space">
                @if($autorizoFirma)
                    <img src="{{ $autorizoFirma }}" class="signature-img">
                @elseif($autorizoNombre)
                    <div class="signature-name">{{ $autorizoNombre }}</div>
                @endif
            </div>

            <div class="signature-label">AUTORIZÓ</div>
        </td>

        <td>
            <div class="signature-space">
                @if($realizoFirma)
                    <img src="{{ $realizoFirma }}" class="signature-img">
                @elseif($realizoNombre)
                    <div class="signature-name">{{ $realizoNombre }}</div>
                @endif
            </div>

            <div class="signature-label">REALIZÓ</div>
        </td>

        <td>
            <div class="signature-space">
                {{-- Espacio para firma del usuario del equipo --}}
                <div class="signature-name">{{ $usuarioEquipo }}</div>
            </div>

            <div class="signature-label">USUARIO</div>
        </td>
    </tr>
</table>

</body>
</html>
