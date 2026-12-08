<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>F-05-01-R2 ORDEN DE SERVICIO</title>

    <style>
        .clearfix:after {
            content: "";
            display: table;
            clear: both;
        }

        header {
            padding: 10px 0;
        }

        .column-1 {
            width: 20%;
            float: left;
            text-align: center;
            border: 2.5px solid #D1D1D1;
        }

        .column-2 {
            width: 79%;
            float: left;
            border: 2.5px solid #D1D1D1;
        }

        pre {
            white-space: pre-wrap;
            word-wrap: break-word;
            overflow-wrap: break-word;
            word-break: break-word;
            margin: 0;
            font-family: inherit;
            font-size: inherit;
        }

        .column-50 {
            width: 50%;
            float: left;
        }

        .row {
            display: table;
            width: 100%;
            clear: both;
        }

        .column-2-1 {
            width: 50%;
            float: left;
        }

        .column-2-2 {
            width: 50%;
            float: left;
            border: 1px solid #000;
        }

        a {
            color: #5D6975;
            text-decoration: underline;
        }

        body {
            position: relative;
            width: 19cm;
            height: 29.7cm;
            margin: 0 auto;
            color: #001028;
            background: #FFFFFF;
            font-size: 11px;
            font-family: "Arial Narrow", Arial, sans-serif;
        }

        #logo {
            flex: 3;
            text-align: left;
        }

        .logoImg {
            width: 100%;
            margin: 10px 0;
        }

        h2 {
            font-family: "Arial Narrow", Arial, sans-serif;
            color: #FFFFFF;
            font-size: 0.8em;
            line-height: 1.4em;
            font-weight: bold;
            text-align: center;
            margin: 0;
            background: #F4B083;
        }

        .blueTitle {
            font-family: "Arial Narrow", Arial, sans-serif;
            color: #0073B5;
            font-size: 1.2em;
            font-weight: bold;
            text-align: center;
            margin: 10px 0;
        }

        .title {
            font-family: "Arial Narrow", Arial, sans-serif;
            color: #000000;
            font-size: 1.2em;
            line-height: 1.4em;
            font-weight: bold;
            text-align: center;
            margin: 0;
        }

        table {
            border-collapse: collapse;
            border-spacing: 0;
            margin-bottom: 10px;
            page-break-inside: auto;
        }

        table th {
            font-family: "Arial Narrow", Arial, sans-serif;
            text-align: center;
            padding: 4px 5px;
            color: #FFFFFF;
            font-size: 1.1em;
            border: 1px solid #000;
            font-weight: bold;
            background: #1E4E79;
        }

        table td {
            padding: 4px 5px;
            border: 1px solid #000;
        }

        table.column-2-2 td {
            border: 1px solid;
            padding: 4px;
            text-align: left;
        }

        table.column-2-1 th {
            border: 1px solid;
            padding: 3px;
        }

        table.firmas td {
            width: 33%;
            text-align: center;
            vertical-align: top;
            padding: 6px;
            border: 2px solid;
        }

        /* Tabla de fallas */
        .faults-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }

        .faults-table th {
            background: #1E4E79;
            color: #FFFFFF;
            text-align: center;
            padding: 4px;
            font-weight: bold;
        }

        .faults-table td {
            padding: 6px;
            vertical-align: top;
        }

        .faults-table .fault-id {
            width: 12%;
            text-align: right;
            font-weight: bold;
        }

        .faults-table .fault-description {
            width: 80%;
            text-align: left;
        }

        .no-faults {
            text-align: center;
            padding: 8px;
        }

        /* Caja fija para firma */
        .firma-box {
            height: 78px;
            margin-bottom: 2px;
        }

        .firma-img {
            max-height: 65px;
            max-width: 180px;
        }

        .signature {
            font-family: 'Courier New', monospace;
            font-style: italic;
            font-weight: bold;
            font-size: 12px;
            color: #000080;
        }

        .firma-linea {
            border-top: 1px solid #000;
            margin: 1px 25px;
        }

        .firma-nombre {
            font-size: 11px;
            margin-top: 2px;
        }

        .firma-rol {
            font-size: 10px;
            font-weight: bold;
        }

        .firmas-footer {
            position: absolute;
            bottom: 120px;
            left: 0;
            width: 100%;
        }

        .total-cell {
            padding: 4px 8px;
        }

        .total-label {
            text-align: left;
            display: block;
            margin-bottom: 1px;
        }

        .total-value {
            font-weight: bold;
            text-align: right;
            display: block;
            margin-left: 5px;
            margin-bottom: 4px;
        }

        .break-text {
            word-wrap: break-word;
            overflow-wrap: break-word;
            word-break: break-word;
            white-space: normal;
        }

        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }

        td {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>
    <header class="clearfix">
        <div class="column-1">
            <div id="logo">
                <img class="logoImg" src="{{ $logoImage }}">
            </div>
        </div>
        <div class="column-2">
            <p class="blueTitle">TRAMUSA CARRIER S.A. DE C.V.</p>
            <p class="title">ORDEN DE SERVICIO</p>
            <h2>
                ÁREA: MANTENIMIENTO
                PERIODICIDAD DE INSPECCIÓN: CUANDO SE PRESENTE
                F-05-01/R2 REVISIÓN: SEPTIEMBRE 2018
            </h2>
        </div>
    </header>

    <main>
        {{-- ================ ORDEN DE SERVICIO ASOCIADA =================== --}}
        <div class="row">
            <div class="column-2-1">
                <p class="title">ORDEN DE SERVICIO ASOCIADA A:</p>
            </div>
            <table class="column-2-2">
                <tr>
                    <th>NO. DE REQUISICIÓN</th>
                    <th>
                        FOLIO DE REVISIÓN DE <br>
                        CONDICIONES FÍSICO-MECÁNICAS
                    </th>
                </tr>
                <tr>
                    <td class="break-text">
                        {{ $orderData->requisitions ?? 'N/A' }}
                    </td>
                    <td>
                        {{ $fm ?? 'N/A' }}
                    </td>
                </tr>
            </table>
        </div>

        {{-- =================== INFORMACIÓN DE LA UNIDAD ======================== --}}
        <div class="row">
            @php
                $tiposSinOdometro = [3, 4, 5];
            @endphp
            <table style="width: 100%; border: 2px solid;">
                <tr>
                    <td>
                        MARCA:<br>
                        {{ $unit->brand ?? 'N/A' }}
                    </td>
                    <td>
                        NUMERO ECONOMICO:<br>
                        {{ $unit->no_economic ?? 'N/A' }}
                    </td>
                    <td>
                        PLACAS:<br>
                        {{ $unit->no_placas ?? 'N/A' }}
                    </td>
                    <td>
                        FOLIO:<br>
                        {{ $orderData->id }}
                    </td>
                </tr>
                <tr>
                    <td>
                        MODELO:<br>
                        {{ $unit->model ?? $unit->year ?? 'N/A' }}
                    </td>
                    <td>
                        N° MOTOR:<br>
                        {{ $unit->no_motor ?? 'N/A' }}
                    </td>
                    <td>
                        TIPO DE MANTENIMIENTO:<br>
                        {{ $type_mtto ?? 'PREVENTIVO/CORRECTIVO' }}
                    </td>
                    <td>
                        KILOMETRAJE:<br>
                        @if ($type_unit !== null && !in_array($type_unit, $tiposSinOdometro))
                            {{ $orderData->odometro ?? ($unit->odometro ?? 'N/A') }}
                        @else
                            N/A
                        @endif
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        FECHA Y HORA DE ENTRADA:<br>
                        {{ $orderData->date_in }}
                    </td>
                    <td colspan="2">
                        FECHA Y HORA DE SALIDA:<br>
                        {{ $orderData->date_attended }}
                    </td>
                </tr>
            </table>
        </div>

        {{-- =============== FALLAS, REPARACIÓN Y REFACCIONES ======================= --}}
        <div>
            @php
                // ===== FALLAS
                $brFallas = $cantidadFallas > 5 ? '<br>' : '<br><br>';
                // ===== REPARACIÓN
                $repArray = array_filter(explode("\n", trim($orderData->repair ?? '')));

                $brReparacion = count($repArray) > 5 ? '<br>' : '<br><br>';

                // ===== REFACCIONES
                $refArray = array_filter(explode("\n", trim($orderData->spare_parts ?? '')));

                $brRefacciones = count($refArray) > 5 ? '<br>' : '<br><br>';
            @endphp

            <table style="width: 100%; border: 2px solid;">
                {{-- ================ TABLA DE FALLAS ======================= --}}
                <tr>
                    <td colspan="2" style="padding: 0;">
                        <table class="faults-table">
                            <thead>
                                <tr>
                                    <th style="width: 12%;">
                                        No. FALLA
                                    </th>
                                    <th style="width: 88%;">
                                        RESUMEN DE LAS FALLAS
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($fallas as $falla)
                                    <tr>
                                        <td class="fault-id">
                                            {{ $falla['id'] }}
                                        </td>
                                        <td class="fault-description">
                                            {{ $loop->iteration }}.-
                                            {{ $falla['description'] ?? 'Sin descripción' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="no-faults">
                                            No hay fallas en esta orden.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </td>
                </tr>

                {{-- =============  RESUMEN DE LA REPARACIÓN ================= --}}
                <tr>
                    <td colspan="2">
                        RESUMEN DE LA REPARACIÓN:
                        {!! $brReparacion !!}
                        <pre>{{ $orderData->repair }}</pre>
                        {!! $brReparacion !!}
                    </td>
                </tr>
                {{-- ================ REFACCIONES EMPLEADAS ===================== --}}
                <tr>
                    <td colspan="2">
                        REFACCIONES EMPLEADAS:
                        {!! $brRefacciones !!}
                        <pre>{{ $orderData->spare_parts }}</pre>
                        {!! $brRefacciones !!}
                    </td>
                </tr>
                {{-- ================= TOTALES =================== --}}
                <tr class="total-cell">
                    <td>
                        <span class="total-label">
                            TOTAL EFECTIVO DE REFACCIONES:
                        </span>
                        <span class="total-value">
                            $ {{ number_format($orderData->total_parts ?? 0, 2) }}
                        </span>
                    </td>
                    <td>
                        <span class="total-label">
                            TOTAL EFECTIVO DE MANO DE OBRA:
                        </span>
                        <span class="total-value">
                            $ {{ number_format($orderData->total_mano ?? 0, 2) }}
                        </span>
                    </td>
                </tr>
                <tr class="total-cell">
                    <td colspan="2">
                        <span class="total-label">
                            TOTAL EFECTIVO DEL SERVICIO:
                        </span>
                        <span class="total-value">
                            $
                            {{ number_format(
                                ($orderData->total_mano ?? 0) +
                                ($orderData->total_parts ?? 0), 2
                            ) }}
                        </span>
                    </td>
                </tr>
            </table>
        </div>

        {{-- ===================  FIRMAS  ==================== --}}
        <div class="firmas-footer">
            <table class="firmas" style="width: 100%; border: 0;">
                <tr>
                    {{-- AUTORIZÓ --}}
                    <td>
                        <div class="firma-box">
                            @if($autorizoFirma)
                                <img src="{{ $autorizoFirma }}" class="firma-img">
                            @else
                                <p class="signature">
                                    {{ $autorizo->name ?? '' }}
                                    {{ $autorizo->a_paterno ?? '' }}
                                    {{ $autorizo->a_materno ?? '' }}
                                </p>
                            @endif
                        </div>
                        <div class="firma-linea"></div>
                        <div class="firma-nombre">
                            {{ $autorizo->name ?? '' }}
                            {{ $autorizo->a_paterno ?? '' }}
                            {{ $autorizo->a_materno ?? '' }}
                        </div>
                        <div class="firma-rol">AUTORIZÓ</div>
                    </td>
                    {{-- REALIZÓ --}}
                    <td>
                        <div class="firma-box">
                            @if($realizoFirma)
                                <img src="{{ $realizoFirma }}" class="firma-img">
                            @else
                                <p class="signature">
                                    {{ $realizo->name ?? '' }}
                                    {{ $realizo->a_paterno ?? '' }}
                                    {{ $realizo->a_materno ?? '' }}
                                </p>
                            @endif
                        </div>
                        <div class="firma-linea"></div>
                        <div class="firma-nombre">
                            {{ $realizo->name ?? '' }}
                            {{ $realizo->a_paterno ?? '' }}
                            {{ $realizo->a_materno ?? '' }}
                        </div>
                        <div class="firma-rol">REALIZÓ</div>
                    </td>
                    {{-- OPERADOR --}}
                    <td>
                        <div class="firma-box"></div>
                        <div class="firma-linea"></div>
                        <div class="firma-nombre">
                            {{ $operator->name ?? '' }}
                            {{ $operator->a_paterno ?? '' }}
                            {{ $operator->a_materno ?? '' }}
                        </div>
                        <div class="firma-rol">OPERADOR</div>
                    </td>
                </tr>
            </table>
        </div>
    </main>
</body>
</html>
