
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <title>Reporte financiero - TaskCash</title>

    <style>
        @page {
            margin: 35px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #102633;
            margin: 0;
        }

        .encabezado {
            border-bottom: 3px solid #009B77;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .logo {
            width: 210px;
            height: auto;
        }

        h1 {
            font-size: 23px;
            margin: 10px 0 5px;
            color: #102633;
        }

        .subtitulo {
            color: #64748b;
            font-size: 11px;
        }

        .informacion {
            background-color: #F5F9FC;
            border: 1px solid #dce5eb;
            padding: 12px;
            margin-bottom: 20px;
        }

        .informacion p {
            margin: 5px 0;
        }

        .resumen {
            width: 100%;
            border-spacing: 6px;
            margin-bottom: 20px;
        }

        .resumen td {
            width: 33%;
            padding: 12px;
            vertical-align: top;
        }

        .ingresos {
            background-color: #E1F5EC;
            color: #00866A;
        }

        .gastos {
            background-color: #FCE7EC;
            color: #BE3455;
        }

        .balance {
            background-color: #E3EEFF;
            color: #2563EB;
        }

        .etiqueta {
            font-size: 11px;
        }

        .valor {
            font-size: 16px;
            font-weight: bold;
            margin-top: 8px;
        }

        .negativo {
            color: #BE3455;
        }

        h2 {
            font-size: 15px;
            margin-bottom: 12px;
        }

        .detalle {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }

        .detalle th {
            background-color: #102633;
            color: white;
            padding: 10px 7px;
            text-align: left;
        }

        .detalle td {
            padding: 9px 7px;
            border-bottom: 1px solid #dce5eb;
            overflow-wrap: break-word;
        }

        .detalle tbody tr:nth-child(even) {
            background-color: #F5F9FC;
        }

        .detalle thead {
            display: table-header-group;
        }

        .detalle tr {
            page-break-inside: avoid;
        }

        .derecha {
            text-align: right !important;
        }

        .verde {
            color: #00866A;
        }

        .rojo {
            color: #BE3455;
        }

        .sin-datos {
            text-align: center;
            padding: 25px !important;
            color: #64748b;
        }

        .pie {
            margin-top: 25px;
            padding-top: 12px;
            border-top: 2px solid #009B77;
            text-align: center;
            color: #64748b;
            font-size: 9px;
        }
    </style>
</head>

<body>

    {{-- Encabezado corporativo --}}
    <div class="encabezado">

        @if (file_exists(public_path('images/taskcash-logo.jpeg')))
            <img
                class="logo"
                src="{{ public_path('images/taskcash-logo.jpeg') }}"
                alt="TaskCash"
            >
        @else
            <h2>TaskCash</h2>
        @endif

        <h1>Reporte financiero</h1>

        <div class="subtitulo">
            Consulta y análisis de movimientos financieros
        </div>

    </div>

    {{-- Información del reporte --}}
    <div class="informacion">

        <p>
            <strong>Usuario:</strong>
            {{ $usuario }}
        </p>

        <p>
            <strong>Fecha de generación:</strong>
            {{ $fechaGeneracion }}
        </p>

        <p>
            <strong>Periodo consultado:</strong>

            {{ \Carbon\Carbon::parse($filtros['fechaInicio'])->format('d/m/Y') }}

            al

            {{ \Carbon\Carbon::parse($filtros['fechaFin'])->format('d/m/Y') }}
        </p>

        <p>
            <strong>Tipo de movimiento:</strong>

            {{ match ($filtros['tipo'] ?? '') {
                'INGRESO' => 'Ingresos',
                'GASTO' => 'Gastos',
                default => 'Todos'
            } }}
        </p>

        <p>
            <strong>Categoría:</strong>
            {{ $categoriaSeleccionada ?? 'No disponible' }}
        </p>

        <p>
            <strong>Movimientos encontrados:</strong>
            {{ $cantidad }}
        </p>

        <p>
            <strong>Moneda:</strong> COP
        </p>

    </div>

    {{-- Resumen financiero --}}
    <h2>Resumen financiero</h2>

    <table class="resumen">
        <tr>

            <td class="ingresos">

                <div class="etiqueta">
                    Total ingresos
                </div>

                <div class="valor">
                    $ {{ number_format((float) $ingresos, 2, ',', '.') }}
                </div>

            </td>

            <td class="gastos">

                <div class="etiqueta">
                    Total gastos
                </div>

                <div class="valor">
                    $ {{ number_format((float) $gastos, 2, ',', '.') }}
                </div>

            </td>

            <td class="balance">

                <div class="etiqueta">
                    Balance
                </div>

                <div class="valor {{ $balance < 0 ? 'negativo' : '' }}">

                    {{ $balance < 0 ? '-' : '' }}$
                    {{ number_format(abs((float) $balance), 2, ',', '.') }}

                </div>

            </td>

        </tr>
    </table>

    {{-- Detalle de movimientos --}}
    <h2>Detalle de movimientos</h2>

    <table class="detalle">

        <thead>
            <tr>
                <th>Fecha</th>
                <th>Concepto</th>
                <th>Categoría</th>
                <th>Tipo</th>
                <th class="derecha">Valor</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($movimientos as $movimiento)

                <tr>

                    <td>
                        {{ $movimiento->fecha->format('d/m/Y') }}
                    </td>

                    <td>
                        {{ $movimiento->concepto }}
                    </td>

                    <td>
                        {{ $movimiento->categoria->nombre }}
                    </td>

                    <td>
                        {{ $movimiento->categoria->tipo_movimiento === 'INGRESO' ? 'Ingreso' : 'Gasto' }}
                    </td>

                    <td class="derecha {{ $movimiento->categoria->tipo_movimiento === 'INGRESO' ? 'verde' : 'rojo' }}">

                        $ {{ number_format((float) $movimiento->valor, 2, ',', '.') }}

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="5" class="sin-datos">
                        No se encontraron movimientos para los filtros seleccionados.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    {{-- Pie del documento --}}
    <div class="pie">

        <strong>TaskCash</strong>

        <p>Tu dinero, tus metas, tu futuro.</p>

        <p>
            Documento generado automáticamente por TaskCash.
        </p>

        <p>
            Información financiera de carácter personal.
        </p>

        <p>
            &copy; {{ date('Y') }} TaskCash
        </p>

    </div>

</body>
</html>
