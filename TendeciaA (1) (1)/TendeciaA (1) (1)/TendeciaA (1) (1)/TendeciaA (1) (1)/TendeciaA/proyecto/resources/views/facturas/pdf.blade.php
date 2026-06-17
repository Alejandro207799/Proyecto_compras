<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante de Factura #{{ $factura->id }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #222;
            line-height: 1.5;
            padding: 10px;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #00cbd6; /* Línea divisoria ejecutiva */
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        .title {
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0;
            color: #111;
            font-size: 1.6rem;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .details-table th {
            background-color: #f2f2f2;
            text-align: left;
            padding: 12px 10px;
            border: 1px solid #ddd;
            font-size: 0.85rem;
            text-transform: uppercase;
            color: #333;
        }
        .details-table td {
            padding: 12px 10px;
            border: 1px solid #ddd;
            font-size: 0.95rem;
        }
        .total-box {
            text-align: right;
            margin-top: 40px;
            font-size: 1.1rem;
            padding-right: 10px;
        }
        .footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 0.75rem;
            color: #666;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2 class="title">REPORTE DIGITAL DE FACTURACIÓN</h2>
        <p style="margin: 5px 0 0 0; font-size: 0.9rem; color: #666;">Sistema Corporativo de Gestión de Inventario</p>
    </div>

    <table class="details-table">
        <thead>
            <tr>
                <th colspan="2">Información Estructurada del Registro</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="width: 40%; font-weight: bold; background-color: #fafafa;">ID Factura (Llave Primaria):</td>
                <td># {{ $factura->id }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold; background-color: #fafafa;">Fecha de Emisión:</td>
                <td>{{ $factura->fecha }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold; background-color: #fafafa;">ID del Proveedor Relacionado:</td>
                <td>{{ $factura->proveedor_id }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold; background-color: #fafafa;">Método / Tipo de Pago:</td>
                <td style="text-transform: uppercase;">{{ $factura->tipopago }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold; background-color: #fafafa;">Estado de la Transacción:</td>
                <td style="text-transform: uppercase; font-weight: bold; color: #007bc4;">{{ $factura->estado }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold; background-color: #fafafa;">Operario Encargado:</td>
                <td>{{ $factura->registradopor }}</td>
            </tr>
        </tbody>
    </table>

    <div class="total-box">
        <p style="margin: 0 0 5px 0; color: #555;">Saldo Pendiente: <strong>${{ number_format($factura->saldopendiente, 2) }}</strong></p>
        <p style="margin: 0; color: #000; font-size: 1.3rem; font-weight: bold;">TOTAL LIQUIDADO: ${{ number_format($factura->total, 2) }}</p>
    </div>

    <div class="footer">
        <p>Documento oficial emitido bajo auditoría del sistema de bases de datos.</p>
        <p>Fecha de impresión técnica: {{ date('Y-m-d H:i:s') }}</p>
    </div>

</body>
</html>