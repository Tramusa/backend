
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Programa de mantenimiento a vehículos</title>

    <style>
        @page {
            margin: 20px 18px;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 8px;
            color: #334155;
            margin: 0;
        }

        /* =========================================
           ENCABEZADO
        ========================================= */

        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
            border: none;
        }

        .header-table td {
            border: none;
            vertical-align: middle;
            padding: 7px;
        }

        .logo-container {
            width: 17%;
            text-align: center;
            border-right: 3px solid #2563eb !important;
        }

        .logo {
            max-width: 130px;
            max-height: 55px;
        }

        .company {
            font-size: 16px;
            font-weight: bold;
            color: #17365D;
            text-align: center;
            letter-spacing: 0.5px;
        }

        .title {
            font-size: 12px;
            font-weight: bold;
            color: #2563eb;
            text-align: center;
            margin-top: 5px;
        }

        .subtitle {
            font-size: 8px;
            color: #000000;
            background: #F4B083;
            text-align: center;
            margin-top: 7px;
            padding: 5px;
            font-weight: bold;
        }

        .header-line {
            height: 3px;
            background: #2563eb;
            margin-bottom: 10px;
        }

        /* =========================================
           INFORMACIÓN
        ========================================= */

        .info-table {
            width: 30%;
            margin-left: auto;
            margin-bottom: 10px;
            border-collapse: collapse;
        }

        .info-table th {
            background: #17365D;
            color: #fff;
            padding: 6px;
            font-size: 8px;
            border: 1px solid #17365D;
        }

        .info-table td {
            background: #f1f5f9;
            color: #334155;
            padding: 6px;
            text-align: center;
            font-weight: bold;
            border: 1px solid #cbd5e1;
        }

        /* =========================================
           TABLA PRINCIPAL
        ========================================= */

        .schedule-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .schedule-table th,
        .schedule-table td {
            border: 1px solid #cbd5e1;
            padding: 3px 1px;
            text-align: center;
            vertical-align: middle;
        }

        /* COLUMNA DE ACTIVIDADES */

        .activity-header {
            width: 25%;
            text-align: left !important;
            padding-left: 8px !important;
        }

        .activity {
            width: 25%;
            text-align: left !important;
            padding: 6px 8px !important;
            background: #ffffff;
            color: #334155;
            font-size: 8.5px;
            line-height: 1.4;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        /* =========================================
           ENCABEZADOS DE MESES
        ========================================= */

        .month-header th {
            background: #17365D;
            color: #ffffff;
            font-size: 8px;
            font-weight: bold;
            padding: 6px 1px;
            border-color: #ffffff;
        }

        /* =========================================
           ENCABEZADOS DE SEMANAS
        ========================================= */

        .week-header th {
            background: #e2e8f0;
            color: #475569;
            font-size: 7px;
            font-weight: bold;
            padding: 3px 0;
        }

        .week-cell {
            font-size: 7px;
            color: #64748b;
            padding: 3px 0 !important;
        }

        .month-grey {
            background: #f1f5f9;
        }

        .month-white {
            background: #ffffff;
        }

        /* =========================================
           UNIDADES
        ========================================= */

        .unit-header th {
            background: #dbeafe;
            color: #1e40af;
            text-align: left;
            font-size: 9px;
            padding: 6px 8px;
            border-top: 2px solid #93c5fd;
            border-bottom: 1px solid #bfdbfe;
        }

        /* =========================================
           SEMANA ACTUAL
        ========================================= */

        .current-week {
            background: #fef08a !important;
            color: #854d0e !important;
            font-weight: bold;
            border: 1px solid #eab308 !important;
        }

        .current-week-body {
            background: #fef9c3;
            border-left: 1px solid #eab308 !important;
            border-right: 1px solid #eab308 !important;
        }

        /* =========================================
           ESTADOS
        ========================================= */

        .x-cell-done {
            background: #16a34a;
            color: #ffffff;
            font-weight: bold;
        }

        .x-cell-process {
            background: #2563eb;
            color: #ffffff;
            font-weight: bold;
        }

        .x-cell-pending {
            background: #f59e0b;
            color: #ffffff;
            font-weight: bold;
        }

        /* =========================================
           ACTIVIDADES INACTIVAS
        ========================================= */

        .inactive-row td {
            background: #fee2e2;
            color: #b91c1c;
        }

        .inactive-row .activity {
            font-weight: bold;
        }

        .inactive-label {
            display: inline-block;
            font-size: 6px;
            font-weight: bold;
            background: #fecaca;
            color: #991b1b;
            padding: 2px 4px;
            border-radius: 3px;
            margin-left: 3px;
        }

        /* =========================================
           LEYENDA
        ========================================= */

        .legend-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
            border: none;
        }

        .legend-table td {
            border: none;
            padding: 4px 5px;
            font-size: 7px;
            color: #475569;
        }

        .legend-title {
            font-weight: bold;
            color: #17365D;
        }

        .legend-color {
            display: inline-block;
            width: 9px;
            height: 9px;
            border-radius: 2px;
            vertical-align: middle;
            margin-right: 3px;
        }

        .legend-done {
            background: #16a34a;
        }

        .legend-process {
            background: #2563eb;
        }

        .legend-pending {
            background: #f59e0b;
        }

        .legend-current {
            background: #fef08a;
            border: 1px solid #eab308;
        }

        .legend-inactive {
            background: #fecaca;
        }

        /* =========================================
           PIE DE PÁGINA
        ========================================= */

        .footer {
            margin-top: 8px;
            padding-top: 5px;
            border-top: 1px solid #cbd5e1;
            text-align: right;
            font-size: 7px;
            color: #94a3b8;
        }

    </style>
</head>

<body>

    <!-- =========================================
         ENCABEZADO
    ========================================= -->

    <table class="header-table">
        <tr>
            <td class="logo-container">
                @if($logoImage)
                    <img class="logo" src="{{ $logoImage }}">
                @endif
            </td>

            <td width="83%">
                <div class="company">
                    TRAMUSA CARRIER S.A. DE C.V.
                </div>

                <div class="title">
                    PROGRAMA DE MANTENIMIENTO A VEHÍCULOS
                </div>

                <div class="subtitle">
                    ÁREA: MANTENIMIENTO &nbsp; | &nbsp;
                    PR-05-01-R1 &nbsp; | &nbsp;
                    PERIODICIDAD: ANUAL
                </div>
            </td>
        </tr>
    </table>

    <div class="header-line"></div>

    <!-- =========================================
         INFORMACIÓN DEL REPORTE
    ========================================= -->

    <table class="info-table">
        <tr>
            <th>FECHA DE EMISIÓN</th>
            <th>SEMANA ACTUAL</th>
        </tr>

        <tr>
            <td>{{ $fecha }}</td>
            <td>{{ $currentWeek }}</td>
        </tr>
    </table>

    <!-- =========================================
         CONFIGURACIÓN DE MESES Y SEMANAS
    ========================================= -->

    @php
        $months = [
            ['name'=>'ENE','weeks'=>5,'class'=>'month-white'],
            ['name'=>'FEB','weeks'=>4,'class'=>'month-grey'],
            ['name'=>'MAR','weeks'=>4,'class'=>'month-white'],
            ['name'=>'ABR','weeks'=>4,'class'=>'month-grey'],
            ['name'=>'MAY','weeks'=>5,'class'=>'month-white'],
            ['name'=>'JUN','weeks'=>4,'class'=>'month-grey'],
            ['name'=>'JUL','weeks'=>5,'class'=>'month-white'],
            ['name'=>'AGO','weeks'=>4,'class'=>'month-grey'],
            ['name'=>'SEP','weeks'=>4,'class'=>'month-white'],
            ['name'=>'OCT','weeks'=>5,'class'=>'month-grey'],
            ['name'=>'NOV','weeks'=>4,'class'=>'month-white'],
            ['name'=>'DIC','weeks'=>4,'class'=>'month-grey'],
        ];

        $weekClasses = [];
        $week = 1;

        foreach ($months as $month) {
            for ($i = 0; $i < $month['weeks']; $i++) {
                $weekClasses[$week] = $month['class'];
                $week++;
            }
        }
    @endphp

    <!-- =========================================
         PROGRAMA DE ACTIVIDADES
    ========================================= -->

    <table class="schedule-table">

        <!-- DISTRIBUCIÓN DE ANCHOS:
             ACTIVIDAD = 30%
             SEMANAS = 70% / 52
        -->

        <colgroup>
            <col style="width: 30%;">

            @for($i = 1; $i <= 52; $i++)
                <col style="width: 1.34615%;">
            @endfor
        </colgroup>

        <thead>

            <!-- MESES -->
            <tr class="month-header">

                <th rowspan="2" class="activity-header">
                    ACTIVIDAD
                </th>

                @foreach($months as $month)
                    <th colspan="{{ $month['weeks'] }}">
                        {{ $month['name'] }}
                    </th>
                @endforeach

            </tr>

            <!-- SEMANAS -->
            <tr class="week-header">

                @for($i = 1; $i <= 52; $i++)

                    <th class="{{ $i == $currentWeek ? 'current-week' : ($weekClasses[$i] ?? '') }}">
                        {{ $i }}
                    </th>

                @endfor

            </tr>

        </thead>

        <tbody>

            @php
                $prevUnit = null;
            @endphp

            @foreach($activities as $activity)

                <!-- UNIDAD -->
                @if($prevUnit !== $activity['no_economic'])

                    <tr class="unit-header">
                        <th colspan="53">
                            UNIDAD: {{ $activity['no_economic'] }}
                        </th>
                    </tr>

                @endif

                @php
                    $weeksNumbers = collect($activity['weeks'])
                        ->pluck('week')
                        ->toArray();

                    $weeksStatus = collect($activity['weeks'])
                        ->keyBy('week');

                    $isInactive = (int) $activity['active'] === 0;
                @endphp

                <!-- ACTIVIDAD -->
                <tr class="{{ $isInactive ? 'inactive-row' : '' }}">

                    <td class="activity">

                        {{ $activity['activity'] }}

                        @if($isInactive)
                            <span class="inactive-label">
                                INACTIVA
                            </span>
                        @endif

                    </td>

                    <!-- SEMANAS -->
                    @for($i = 1; $i <= 52; $i++)

                        @php
                            $exists = in_array($i, $weeksNumbers);

                            $status = $weeksStatus[$i]['status'] ?? null;

                            $cellClass = '';

                            if ($isInactive) {
                                $cellClass = 'inactive-row';

                            } elseif ($exists) {

                                if ($status === 'process') {
                                    $cellClass = 'x-cell-process';

                                } elseif ($status === 'done' || $status === 'late') {
                                    $cellClass = 'x-cell-done';

                                } else {
                                    $cellClass = 'x-cell-pending';
                                }

                            } elseif ($i == $currentWeek) {
                                $cellClass = 'current-week-body';

                            } else {
                                $cellClass = $weekClasses[$i] ?? '';
                            }
                        @endphp

                        <td class="week-cell {{ $cellClass }}">

                            @if(!$isInactive && $exists)
                                X
                            @endif

                        </td>

                    @endfor

                </tr>

                @php
                    $prevUnit = $activity['no_economic'];
                @endphp

            @endforeach

        </tbody>

    </table>

    <!-- =========================================
         LEYENDA
    ========================================= -->

    <table class="legend-table">
        <tr>

            <td class="legend-title" width="12%">
                SIMBOLOGÍA:
            </td>

            <td>
                <span class="legend-color legend-done"></span>
                Finalizada
            </td>

            <td>
                <span class="legend-color legend-process"></span>
                En proceso
            </td>

            <td>
                <span class="legend-color legend-pending"></span>
                Pendiente
            </td>

            <td>
                <span class="legend-color legend-current"></span>
                Semana actual
            </td>

            <td>
                <span class="legend-color legend-inactive"></span>
                Actividad inactiva
            </td>

        </tr>
    </table>

    <!-- =========================================
         PIE DE PÁGINA
    ========================================= -->

    <div class="footer">
        TRAMUSA CARRIER S.A. DE C.V. |
        PROGRAMA ANUAL DE MANTENIMIENTO
    </div>

</body>
</html>