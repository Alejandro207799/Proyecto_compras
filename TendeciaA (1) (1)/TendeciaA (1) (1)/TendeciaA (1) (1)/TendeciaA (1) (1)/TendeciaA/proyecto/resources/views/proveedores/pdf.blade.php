<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ficha del Proveedor</title>
    <style>
        body { font-family: 'Helvetica', Arial, sans-serif; color: #333; margin: 20px; }
        .header { text-align: center; border-bottom: 2px solid #343a40; padding-bottom: 10px; margin-bottom: 30px; }
        .title { font-size: 22px; margin: 0; text-transform: uppercase; }
        .table-info { width: 100%; border-collapse: collapse; }
        .table-info th, .table-info td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        .table-info th { background-color: #f4f6f9; width: 30%; }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="title">Ficha Informativa de Proveedor</h1>
        <p style="font-size: 12px; color: #666;">Generado el: {{ date('d/m/Y g:i A') }}</p>
    </div>
    <table class="table-info">
        <tr><th>ID Registro</th><td>{{ $proveedor->id }}</td></tr>
        <tr><th>Nombre / Empresa</th><td><strong>{{ $proveedor->nombre }}</strong></td></tr>
        <tr><th>Dirección</th><td>{{ $proveedor->direccion }}</td></tr>
        <tr><th>Teléfono</th><td>{{ $proveedor->telefono ?? 'N/A' }}</td></tr>
        <tr><th>Email de Contacto</th><td>{{ $proveedor->email ?? 'N/A' }}</td></tr>
        <tr><th>Estado Actual</th><td>{{ ucfirst($proveedor->estado) }}</td></tr>
        <tr><th>Registrado Por</th><td>{{ $proveedor->registradopor ?? 'Sistema' }}</td></tr>
    </table>
</body>
</html>