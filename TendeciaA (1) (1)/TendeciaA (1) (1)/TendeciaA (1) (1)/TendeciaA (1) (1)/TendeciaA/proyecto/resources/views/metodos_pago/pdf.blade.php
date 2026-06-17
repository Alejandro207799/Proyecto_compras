<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte_Metodo_Pago_{{ $metodo->id }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #1e293b;
            margin: 0;
            padding: 30px;
            font-size: 13px;
        }
        .invoice-card {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 25px;
        }
        .header {
            border-bottom: 2px solid #10b981; /* Verde esmeralda acorde a finanzas */
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            color: #065f46;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0 0;
            color: #64748b;
            font-size: 11px;
        }
        .meta-info {
            margin-bottom: 25px;
            font-size: 12px;
            color: #475569;
            line-height: 1.6;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-table th {
            background-color: #f0fdf4;
            color: #065f46;
            text-align: left;
            padding: 12px;
            border: 1px solid #bbf7d0;
            width: 30%;
            font-weight: bold;
        }
        .info-table td {
            padding: 12px;
            border: 1px solid #cbd5e1;
            color: #334155;
        }
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
            color: white;
        }
        .badge-activo { background-color: #10b981; }
        .badge-inactivo { background-color: #ef4444; }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 11px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 15px;
        }
    </style>
</head>
<body>

    <div class="invoice-card">
        <div class="header">
            <h1>Configuración de Método de Pago</h1>
            <p>Core Inventory & Billing System — Parámetros Financieros</p>
        </div>

        <div class="meta-info">
            <strong>ID de Control Interno:</strong> #00{{ $metodo->id }}<br>
            <strong>Fecha y Hora de Impresión:</strong> {{ date('d/m/Y g:i a') }}
        </div>

        <table class="info-table">
            <tr>
                <th>Código ID</th>
                <td>{{ $metodo->id }}</td>
            </tr>
            <tr>
                <th>Nombre / Plataforma</th>
                <td><strong>{{ $metodo->nombre }}</strong></td>
            </tr>
            <tr>
                <th>Descripción Operativa</th>
                <td>{{ $metodo->descripcion }}</td>
            </tr>
            <tr>
                <th>Estado de Disponibilidad</th>
                <td>
                    <span class="badge {{ strtolower($metodo->estado) == 'activo' ? 'badge-activo' : 'badge-inactivo' }}">
                        {{ strtoupper($metodo->estado) }}
                    </span>
                </td>
            </tr>
        </table>

        <div class="footer">
            Este documento certifica la vigencia del canal de recaudo indexado en el ecosistema transaccional.
        </div>
    </div>

</body>
</html>