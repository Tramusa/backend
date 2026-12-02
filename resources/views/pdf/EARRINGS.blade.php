<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <title>Concentrado de Fallas</title>

    <style>
        @page {
            margin: 25px 30px 35px 30px;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9px;
            color: #263445;
            margin: 0;
        }

        table {
            border-collapse: collapse;
        }

        /* ENCABEZADO */
        .header {
            width: 100%;
            margin-bottom: 12px;
        }

        .header td {
            border: none;
            vertical-align: middle;
        }

        .logo {
            width: 100px;
        }

        .logo img {
            max-width: 90px;
            max-height: 65px;
        }

        .company {
            text-align: center;
        }

        .company-name {
            font-size: 16px;
            font-weight: bold;
            color: #17365D;
        }

        .company-subtitle {
            font-size: 10px;
            font-weight: bold;
            margin-top: 4px;
        }

        .document-title {
            font-size: 14px;
            font-weight: bold;
            color: #17365D;
            margin-top: 7px;
        }

        .date-info {
            width: 130px;
            text-align: right;
            font-size: 9px;
        }

        .header-line {
            border-bottom: 3px solid #17365D;
            margin-bottom: 12px;
        }

        /* INFORMACIÓN DEL REPORTE */
        .report-heading {
            background: #17365D;
            color: white;
            padding: 7px 9px;
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .filters {
            width: 100%;
            margin-bottom: 12px;
        }

        .filters td {
            border: 1px solid #D8E0E9;
            padding: 7px;
            background: #F8FAFC;
            font-size: 9px;
        }

        .filter-label {
            color: #64748B;
            font-size: 8px;
            font-weight: bold;
        }

        .filter-value {
            color: #17365D;
            font-size: 10px;
            font-weight: bold;
            margin-top: 3px;
        }

        /* RESUMEN */
        .summary {
            margin: 12px 0 15px 0;
            page-break-inside: avoid;
        }

        .summary-title {
            background: #17365D;
            color: #FFFFFF;
            font-size: 11px;
            font-weight: bold;
            padding: 7px 10px;
            letter-spacing: .5px;
        }

        .summary-card {
            border: 1px solid #D6DEE8;
            padding: 10px;
            background: #FFFFFF;
        }

        .summary-layout {
            width: 100%;
            border-collapse: collapse;
        }

        .bars-column {
            width: 65%;
            padding-right: 15px;
            vertical-align: middle;
        }

        .effectiveness-column {
            width: 35%;
            border-left: 1px solid #E2E8F0;
            padding-left: 12px;
            vertical-align: middle;
        }

        .summary-row {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 7px;
        }

        .summary-row td {
            border: none;
            padding: 3px;
            vertical-align: middle;
        }

        .summary-label {
            width: 115px;
        }

        .label-pill {
            font-size: 8px;
            font-weight: bold;
            padding: 5px;
            text-align: center;
            border-radius: 3px;
        }

        .label-red {
            background: #FEE2E2;
            color: #B91C1C;
        }

        .label-orange {
            background: #FFEDD5;
            color: #C2410C;
        }

        .label-yellow {
            background: #FEF3C7;
            color: #A16207;
        }

        .label-green {
            background: #DCFCE7;
            color: #15803D;
        }

        .bar-number {
            width: 30px;
            text-align: center;
            font-size: 10px;
            font-weight: bold;
            color: #334155;
        }

        .bar-track {
            width: 100%;
            height: 11px;
            background: #EDF1F5;
            border-radius: 5px;
        }

        .bar-fill {
            height: 11px;
            border-radius: 5px;
        }

        .fill-red {
            background: #DC2626;
        }

        .fill-orange {
            background: #EA580C;
        }

        .fill-yellow {
            background: #EAB308;
        }

        .fill-green {
            background: #16A34A;
        }

        .bar-percent {
            width: 48px;
            text-align: right;
            font-size: 9px;
            font-weight: bold;
        }

        .percent-red {
            color: #B91C1C;
        }

        .percent-orange {
            color: #C2410C;
        }

        .percent-yellow {
            color: #A16207;
        }

        .percent-green {
            color: #15803D;
        }

        .effectiveness-content {
            width: 100%;
            border-collapse: collapse;
        }

        .effectiveness-content td {
            border: none;
            vertical-align: middle;
        }

        .donut-container {
            width: 110px;
            text-align: center;
        }

        .effectiveness-info {
            font-size: 9px;
            line-height: 18px;
            color: #475569;
        }

        .effectiveness-info strong {
            display: block;
            font-size: 11px;
            color: #17365D;
            margin-bottom: 5px;
        }

        .dot {
            display: inline-block;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            margin-right: 4px;
        }

        .dot-green {
            background: #16A34A;
        }

        .dot-gray {
            background: #94A3B8;
        }

        .summary-note {
            margin-top: 8px;
            padding: 6px 8px;
            background: #F8FAFC;
            border-left: 3px solid #EAB308;
            color: #64748B;
            font-size: 8px;
        }

        /* TABLA DE FALLAS */
        .failures-table {
            width: 100%;
            margin-top: 8px;
        }

        .failures-table thead th {
            background: #17365D;
            color: #FFFFFF;
            padding: 8px 5px;
            font-size: 8px;
            text-align: center;
            border: 1px solid #17365D;
        }

        .failures-table tbody td {
            border: 1px solid #D6DEE8;
            padding: 7px 5px;
            font-size: 8px;
            vertical-align: middle;
        }

        .failures-table tbody tr:nth-child(even) {
            background: #F5F8FC;
        }

        .center {
            text-align: center;
        }

        .description {
            text-align: left;
            line-height: 1.4;
        }

        .status {
            display: inline-block;
            padding: 4px 6px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: bold;
        }

        .status-pending {
            background: #FEE2E2;
            color: #B91C1C;
        }

        .status-progress {
            background: #FFEDD5;
            color: #C2410C;
        }

        .status-finished {
            background: #DCFCE7;
            color: #15803D;
        }

        .total-row {
            width: 100%;
            margin-top: 10px;
        }

        .total-row td {
            border: none;
            padding: 6px;
            background: #EAF0F7;
            color: #17365D;
            font-weight: bold;
            font-size: 9px;
        }

        /* PIE */
        .footer {
            position: fixed;
            bottom: -18px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8px;
            color: #94A3B8;
            border-top: 1px solid #D8E0E9;
            padding-top: 5px;
        }

        .empty {
            text-align: center;
            padding: 15px;
            color: #64748B;
        }
    </style>
</head>

<body>

    {{-- ENCABEZADO --}}
    <table class="header">
        <tr>
            <td class="logo">
                @if(!empty($logoImage))
                    <img src="{{ $logoImage }}">
                @endif
            </td>
            <td class="company">
                <div class="company-name">
                    TRAMUSA CARRIER S.A. DE C.V.
                </div>
                <div class="company-subtitle">
                    CONTROL DE MANTENIMIENTO
                </div>
                <div class="document-title">
                    CONCENTRADO DE FALLAS
                </div>
            </td>
            <td class="date-info">
                <strong>FECHA DE EMISIÓN</strong><br>
                {{ $fecha ?? date('d/m/Y') }}<br><br>
                <strong>REGISTROS</strong><br>
                {{ count($earrings) }}
            </td>
        </tr>
    </table>

    <div class="header-line"></div>
    {{-- TÍTULO DEL REPORTE --}}
    <div class="report-heading">
        REPORTE DE FALLAS
    </div>
    {{-- FILTROS --}}
    <table class="filters">
        <tr>
            <td>
                <div class="filter-label">LOGÍSTICA</div>
                <div class="filter-value">{{ ucfirst($tipo ?? 'Todos') }}</div>
            </td>
            <td>
                <div class="filter-label">TIPO DE MANTENIMIENTO</div>
                <div class="filter-value">{{ $typeMtto ?? 'Todos' }}</div>
            </td>
            @if(!empty($customer))
                <td>
                    <div class="filter-label">CLIENTE</div>
                    <div class="filter-value">{{ $customer }}</div>
                </td>
            @endif
            <td>
                <div class="filter-label">TOTAL DE FALLAS</div>
                <div class="filter-value">{{ count($earrings) }}</div>
            </td>
        </tr>
    </table>

    {{-- RESUMEN CORRECTIVO --}}
    @if(mb_strtolower(trim((string) ($typeMtto ?? '')), 'UTF-8') === 'correctivo' && !empty($resumen))
        <div class="summary">
            <div class="summary-title">
                RESUMEN DE FALLAS CORRECTIVAS
            </div>
            <div class="summary-card">
                <table class="summary-layout">
                    <tr>
                        <td class="bars-column">
                            @php
                                $categorias = [
                                    [
                                        'label' => 'NO INICIADA',
                                        'key' => 'no_iniciadas',
                                        'labelColor' => 'label-red',
                                        'barColor' => 'fill-red',
                                        'percentColor' => 'percent-red',
                                    ],
                                    [
                                        'label' => 'EN PROCESO',
                                        'key' => 'iniciadas',
                                        'labelColor' => 'label-orange',
                                        'barColor' => 'fill-orange',
                                        'percentColor' => 'percent-orange',
                                    ],
                                    [
                                        'label' => 'CERRADA DEST.',
                                        'key' => 'cerradas_destiempo',
                                        'labelColor' => 'label-yellow',
                                        'barColor' => 'fill-yellow',
                                        'percentColor' => 'percent-yellow',
                                    ],
                                    [
                                        'label' => 'CERRADA A TIEMPO',
                                        'key' => 'cerradas_tiempo',
                                        'labelColor' => 'label-green',
                                        'barColor' => 'fill-green',
                                        'percentColor' => 'percent-green',
                                    ],
                                ];
                            @endphp

                            @foreach($categorias as $categoria)
                                @php
                                    $cantidad = $resumen[$categoria['key']] ?? 0;
                                    $porcentaje = $resumen['porcentajes'][$categoria['key']] ?? 0;
                                    $ancho = min(100, max(0, (float) $porcentaje));
                                @endphp
                                <table class="summary-row">
                                    <tr>
                                        <td class="summary-label">
                                            <div class="label-pill {{ $categoria['labelColor'] }}">
                                                {{ $categoria['label'] }}
                                            </div>
                                        </td>
                                        <td class="bar-number">
                                            {{ $cantidad }}
                                        </td>
                                        <td>
                                            <div class="bar-track">
                                                <div
                                                    class="bar-fill {{ $categoria['barColor'] }}"
                                                    style="width: {{ $ancho }}%;"
                                                ></div>
                                            </div>
                                        </td>
                                        <td class="bar-percent {{ $categoria['percentColor'] }}">
                                            {{ number_format((float) $porcentaje, 1) }}%
                                        </td>
                                    </tr>
                                </table>
                            @endforeach
                        </td>
                        <td class="effectiveness-column">
                            <table class="effectiveness-content">
                                <tr>
                                    <td class="donut-container">
                                        @if(!empty($graficaCircular))
                                            <img
                                                src="{{ $graficaCircular }}"
                                                style="width: 100px; height: 100px;"
                                            >
                                        @endif
                                    </td>
                                    <td class="effectiveness-info">
                                        <strong>EFECTIVIDAD</strong>
                                        <div>
                                            <span class="dot dot-green"></span>
                                            A tiempo:
                                            {{ $resumen['cerradas_tiempo'] ?? 0 }}
                                        </div>
                                        <div>
                                            <span class="dot dot-gray"></span>
                                            Fuera de tiempo:
                                            {{ $resumen['cerradas_destiempo'] ?? 0 }}
                                        </div>
                                        <div>
                                            Total cerradas:
                                            {{ $resumen['total_cerradas_validas'] ?? 0 }}
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
                @if(($resumen['cerradas_sin_fecha'] ?? 0) > 0)
                    <div class="summary-note">
                        {{ $resumen['cerradas_sin_fecha'] }}
                        fallas finalizadas sin fechas suficientes para determinar
                        si se cerraron a tiempo.
                    </div>
                @endif
            </div>
        </div>
    @endif

    {{-- TABLA DE FALLAS --}}
    <table class="failures-table">
        <thead>
            <tr>
                <th style="width: 4%;">No.</th>
                <th style="width: 8%;">FOLIO</th>
                <th style="width: 12%;">NO. ECONÓMICO</th>
                <th style="width: 12%;">FECHA</th>
                <th style="width: 12%;">ESTADO</th>
                <th style="width: 37%;">DESCRIPCIÓN</th>
            </tr>
        </thead>
        <tbody>
            @forelse($earrings as $index => $earring)
                <tr>
                    <td class="center">
                        {{ $index + 1 }}
                    </td>
                    <td class="center">
                        {{ $earring['id'] ?? '' }}
                    </td>
                    <td class="center">
                        {{ $earring['no_economic'] ?? '' }}
                    </td>
                    <td class="center">
                        {{ !empty($earring['created_at'])
                            ? \Carbon\Carbon::parse($earring['created_at'])->format('d/m/Y') : '' }}
                    </td>
                    <td class="center">
                        @php
                            $estado = (int) ($earring['status'] ?? -1);
                        @endphp
                        @if($estado === 0)
                            <span class="status status-finished">
                                FINALIZADA
                            </span>
                        @elseif($estado === 2)
                            <span class="status status-progress">
                                EN PROCESO
                            </span>
                        @elseif($estado === 1)
                            <span class="status status-pending">
                                PENDIENTE
                            </span>
                        @else
                            <span class="status">
                                SIN ESTADO
                            </span>
                        @endif
                    </td>
                    <td class="description">
                        {{ $earring['description'] ?? $earring['details'] ?? '' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty">
                        No hay fallas para mostrar.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- TOTAL --}}
    <table class="total-row">
        <tr>
            <td style="text-align: right;">
                TOTAL DE REGISTROS: {{ count($earrings) }}
            </td>
        </tr>
    </table>
    {{-- PIE DE PÁGINA --}}
    <div class="footer">
        TRAMUSA CARRIER S.A. DE C.V. | CONTROL DE MANTENIMIENTO
    </div>
</body>
</html>
