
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
            color: #333;
        }

        /* ENCABEZADO */
        .header {
            width: 100%;
            border-bottom: 2px solid #17365D;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .header table {
            width: 100%;
            border-collapse: collapse;
        }

        .logo {
            width: 95px;
            max-height: 65px;
        }

        .company {
            text-align: center;
        }

        .company h2 {
            margin: 0;
            font-size: 16px;
            color: #17365D;
        }

        .company h3 {
            margin: 5px 0 0;
            font-size: 11px;
            color: #444;
        }

        .document-info {
            text-align: right;
            font-size: 8px;
            line-height: 1.5;
        }

        /* TÍTULO */
        .title {
            text-align: center;
            margin: 15px 0;
        }

        .title h2 {
            color: #17365D;
            font-size: 15px;
            margin: 0 0 5px;
        }

        .subtitle {
            font-size: 9px;
            color: #666;
        }

        /* FILTROS */
        .filters {
            margin-bottom: 12px;
            padding: 8px;
            background: #F1F4F8;
            border: 1px solid #D5DDE5;
        }

        .filters table {
            width: 100%;
            border-collapse: collapse;
        }

        .filters td {
            padding: 3px 5px;
            font-size: 9px;
        }

        /* TABLA */
        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table thead {
            display: table-header-group;
        }

        .table th {
            background: #17365D;
            color: #fff;
            padding: 7px 5px;
            font-size: 8px;
            border: 1px solid #17365D;
            text-align: center;
        }

        .table td {
            padding: 6px 5px;
            border: 1px solid #D5DDE5;
            font-size: 8px;
            vertical-align: middle;
        }

        .table tr:nth-child(even) {
            background: #F4F6F9;
        }

        .center {
            text-align: center;
        }

        .description {
            text-align: left;
            width: 35%;
            line-height: 1.4;
        }

        .status {
            font-weight: bold;
            text-align: center;
        }

        /* PIE DE PÁGINA */
        .footer {
            position: fixed;
            bottom: -20px;
            left: 0;
            right: 0;
            border-top: 1px solid #CCC;
            padding-top: 5px;
            text-align: right;
            font-size: 8px;
            color: #777;
        }

        .total {
            margin-top: 10px;
            text-align: right;
            font-size: 9px;
            font-weight: bold;
            color: #17365D;
        }

        .no-data {
            text-align: center;
            padding: 15px;
            color: #777;
        }
    </style>
</head>

<body>

    {{-- ENCABEZADO --}}
    <div class="header">
        <table>
            <tr>
                <td width="18%">
                    @if($logoImage)
                        <img src="{{ $logoImage }}" class="logo">
                    @endif
                </td>

                <td width="55%" class="company">
                    <h2>TRAMUSA CARRIER S.A. DE C.V.</h2>
                    <h3>CONTROL DE MANTENIMIENTO</h3>
                </td>

                <td width="27%" class="document-info">
                    <strong>CONCENTRADO DE FALLAS</strong><br>
                    Fecha de emisión:<br>
                    {{ $fecha }}<br>
                    Registros: {{ $earrings->count() }}
                </td>
            </tr>
        </table>
    </div>

    {{-- TÍTULO --}}
    <div class="title">
        <h2>REPORTE DE FALLAS</h2>

        <div class="subtitle">
            Concentrado de fallas de mantenimiento
        </div>
    </div>

    {{-- FILTROS APLICADOS --}}
    <div class="filters">
        <table>
            <tr>
                <td>
                    <strong>Logística:</strong>
                    {{ $tipo ?: 'Todas' }}
                </td>

                <td>
                    <strong>Tipo de mantenimiento:</strong>
                    {{ $typeMtto ?: 'Todos' }}
                </td>

                <td>
                    <strong>Cliente:</strong>
                    {{ $customer ?: 'Todos' }}
                </td>

                <td>
                    <strong>Total de fallas:</strong>
                    {{ $earrings->count() }}
                </td>
            </tr>
        </table>
    </div>

    {{-- TABLA DE FALLAS --}}
    <table class="table">
        <thead>
            <tr>
                <th width="5%">No.</th>
                <th width="8%">Folio</th>
                <th width="10%">No. económico</th>
                <th width="12%">Tipo de unidad</th>
                <th width="11%">Fecha</th>
                <th width="10%">Estado</th>
                <th class="description">Descripción de la falla</th>
            </tr>
        </thead>

        <tbody>
            @forelse($earrings as $index => $earring)
                <tr>
                    <td class="center">
                        {{ $index + 1 }}
                    </td>

                    <td class="center">
                        {{ $earring['id'] ?? '-' }}
                    </td>

                    <td class="center">
                        {{ $earring['no_economic'] ?? '-' }}
                    </td>

                    <td class="center">
                        {{ $types[$earring['type'] ?? 0] ?? 'Sin especificar' }}
                    </td>

                    <td class="center">
                        @if(!empty($earring['created_at']))
                            {{ \Carbon\Carbon::parse($earring['created_at'])->format('d/m/Y') }}
                        @else
                            -
                        @endif
                    </td>

                    <td class="status">
                        @switch((int) ($earring['status'] ?? -1))
                            @case(0)
                                Finalizada
                                @break

                            @case(1)
                                Pendiente
                                @break

                            @case(2)
                                En proceso
                                @break

                            @default
                                Sin estado
                        @endswitch
                    </td>

                    <td class="description">
                        {{ $earring['description'] ?? '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="no-data">
                        No hay fallas para mostrar.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- TOTAL --}}
    <div class="total">
        TOTAL DE REGISTROS: {{ $earrings->count() }}
    </div>

    {{-- PIE DE PÁGINA --}}
    <div class="footer">
        TRAMUSA CARRIER S.A. DE C.V. |
        Concentrado de fallas de mantenimiento
    </div>

</body>
</html>
