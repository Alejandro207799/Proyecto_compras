<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Nuevo Proveedor - Sistema Cyberpunk</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #00060c;
            font-family: 'Orbitron', sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .cyber-wrapper {
            background-color: #000b14;
            padding: 40px;
            border-radius: 20px;
            border: 2px solid #00f2ff;
            box-shadow: 0 0 25px rgba(0, 242, 255, 0.3);
            width: 100%;
            max-width: 800px;
            color: #00f2ff;
        }

        .cyber-title {
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 30px;
            font-size: 1.8rem;
            text-shadow: 0 0 10px #00f2ff;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .cyber-group {
            margin-bottom: 20px;
        }

        .cyber-label {
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 2px;
            margin-bottom: 8px;
            display: block;
        }

        .cyber-input {
            background: rgba(0, 11, 20, 0.8);
            border: 1px solid #00f2ff;
            color: #fff;
            border-radius: 6px;
            padding: 12px;
            width: 100%;
            font-family: sans-serif;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .cyber-input:focus {
            outline: none;
            border-color: #fff;
            box-shadow: 0 0 15px rgba(0, 242, 255, 0.5);
        }

        .cyber-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .cyber-alert {
            background: rgba(255, 0, 85, 0.1);
            border: 1px solid #ff0055;
            color: #ff0055;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-family: sans-serif;
        }

        .cyber-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }

        .btn-abortar {
            background: transparent;
            border: 1px solid #00f2ff;
            color: #00f2ff;
            text-transform: uppercase;
            padding: 12px 25px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-abortar:hover {
            background: rgba(0, 242, 255, 0.2);
            color: #fff;
            box-shadow: 0 0 10px rgba(0, 242, 255, 0.4);
        }

        .btn-ejecutar {
            background: #00f2ff;
            border: none;
            color: #000;
            text-transform: uppercase;
            font-weight: bold;
            padding: 12px 30px;
            border-radius: 6px;
            cursor: pointer;
            box-shadow: 0 0 15px #00f2ff;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-family: 'Orbitron', sans-serif;
        }

        .btn-ejecutar:hover {
            background: #fff;
            box-shadow: 0 0 20px #fff;
            color: #000;
        }
    </style>
</head>
<body>

<div class="cyber-wrapper">
    <h2 class="cyber-title"><i class="fa-solid fa-truck"></i> Nuevo Proveedor</h2>

    @if ($errors->any())
        <div class="cyber-alert">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('proveedores.store') }}" method="POST">
        @csrf

        <div class="cyber-group">
            <label class="cyber-label">Nombre / Empresa del Proveedor</label>
            <input type="text" name="nombre" class="cyber-input" placeholder="EJ. KUTCH-PURDY" value="{{ old('nombre') }}" required autocomplete="off">
        </div>

        <div class="cyber-group">
            <label class="cyber-label">Dirección Operacional</label>
            <input type="text" name="direccion" class="cyber-input" placeholder="EJ. CALLE 45 #12-34, CENTRAL" value="{{ old('direccion') }}" required autocomplete="off">
        </div>

        <div class="cyber-grid">
            <div class="cyber-group">
                <label class="cyber-label">Línea de Teléfono</label>
                <input type="text" name="telefono" class="cyber-input" placeholder="EJ. 1-334-437-6238" value="{{ old('telefono') }}" autocomplete="off">
            </div>

            <div class="cyber-group">
                <label class="cyber-label">Correo Electrónico</label>
                <input type="email" name="email" class="cyber-input" placeholder="EJ. PROVEEDOR@CYBER.COM" value="{{ old('email') }}" autocomplete="off">
            </div>
        </div>

        <div class="cyber-actions">
            <a href="{{ route('proveedores.index') }}" class="btn-abortar">
                <i class="fa-solid fa-arrow-left"></i> Abortar
            </a>
            <button type="submit" class="btn-ejecutar">
                <i class="fa-solid fa-microchip"></i> Ejecutar Registro
            </button>
        </div>
    </form>
</div>

</body>
</html>