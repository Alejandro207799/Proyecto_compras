<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte_Producto_{{ $producto->id }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: #1e293b;
            margin: 0;
            padding: 40px;
            background-color: #ffffff;
            font-size: 14px;
            line-height: 1.5;
        }
        .invoice-card {
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 30px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            font-size: 22px;
            color: #1e3a8a;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .header p {
            margin: 5px 0 0 0;
            color: #64748b;
            font-size: 12px;
        }
        .meta-info {
            margin-bottom: 25px;
            font-size: 13px;
            color: #475569;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .info-table th {
            background-color: #f8fafc;
            color: #1e3a8a;
            text-align: left;
            padding: 12px 15px;
            border: 1px solid #cbd5e1;
            width: 35%;
            font-weight: 600;
        }
        .info-table td {
            padding: 12px 15px;
            border: 1px solid #cbd5e1;
            color: #334155;
        }
        .badge {
            background-color: #10b981;
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 11px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 15px;
        }
        
        /* Optimización estricta para la impresión del PDF */
        @media print {
            body { padding: 0; }
            .invoice-card { border: none; padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <div class="invoice-card">
        <div class="header">
            <div>
                <h1>Ficha Técnica del Componente</h1>
                <p>Core Inventory System — Reporte de Registro</p>
            </div>
            <div style="text-align: right;">
                <span class="badge">SISTEMA ACTIVO</span>
            </div>
        </div>

        <div class="meta-info">
            <strong>ID del Reporte:</strong> #000{{ $producto->id }}<br>
            <strong>Fecha de Generación:</strong> {{ date('d/m/Y g:i a') }}
        </div>

        <table class="info-table">
            <tr>
                <th>ID Único del Producto</th>
                <td>{{ $producto->id }}</td>
            </tr>
            <tr>
                <th>Nombre del Componente</th>
                <td><strong>{{ $producto->nombre }}</strong></td>
            </tr>
            <tr>
                <th>Precio de Venta al Público</th>
                <td>$ {{ number_format($producto->precio_venta, 2) }}</td>
            </tr>
            <tr>
                <th>Costo de Compra de Inventario</th>
                <td>$ {{ number_format($producto->precio_compra, 2) }}</td>
            </tr>
            <tr>
                <th>Existencias en Stock</th>
                <td>{{ $producto->stock }} unidades</td>
            </tr>
            <tr>
                <th>Capacidad Máxima Permitida</th>
                <td>{{ $producto->stockMaximo }} unidades</td>
            </tr>
            <tr>
                <th>Descripción Técnica</th>
                <td>{{ $producto->descripcion }}</td>
            </tr>
        </table>

        <div class="footer">
            Este documento representa un extracto fidedigno de los registros indexados en el módulo de inventariado.
        </div>
    </div>

    <script>
        window.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                window.print();
            }, 500);
        });
    </script>

</body>
</html>