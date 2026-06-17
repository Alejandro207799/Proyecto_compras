<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Nuevo Método de Pago - Sistema Cyberpunk</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Reset total para limpiar márgenes del sistema base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #00060c; /* Negro ultra oscuro */
            font-family: 'Orbitron', sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            padding: 20px;
        }

        /* Contenedor Cyberpunk */
        .cyber-container {
            background-color: #000b14;
            border: 2px solid #00f2ff;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 0 25px rgba(0, 242, 255, 0.3);
            width: 100%;
            max-width: 800px;
            color: #00f2ff;
        }

        .cyber-title {
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 5px;
            margin-bottom: 35px;
            font-weight: 700;
            font-size: 2rem;
            text-shadow: 0 0 12px #00f2ff;
        }

        .cyber-group {
            margin-bottom: 25px;
        }

        .cyber-label {
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 2px;
            margin-bottom: 8px;
            display: block;
            color: #00f2ff;
        }

        .cyber-input {
            background: rgba(0, 11, 20, 0.7);
            border: 1px solid #00f2ff;
            color: #fff;
            border-radius: 6px;
            padding: 12px 15px;
            width: 100%;
            font-family: sans-serif;
            font-size: 1rem;
            box-shadow: inset 0 0 8px rgba(0, 242, 255, 0.1);
            transition: all 0.3s ease;
        }

        .cyber-input:focus {
            background: rgba(0, 242, 255, 0.05);
            border-color: #fff;
            outline: none;
            box-shadow: 0 0 18px rgba(0, 242, 255, 0.6);
        }

        .cyber-input::placeholder {
            color: rgba(255, 255, 255, 0.3);
            font-family: 'Orbitron', sans-serif;
            font-size: 0.85rem;
            letter-spacing: 1px;
        }

        /* Alertas de error integradas en el diseño */
        .cyber-alert {
            background: rgba(255, 0, 85, 0.1);
            border: 1px solid #ff0055;
            color: #ff0055;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 25px;
            font-size: 0.9rem;
            text-shadow: 0 0 5px rgba(255, 0, 85, 0.3);
            box-shadow: 0 0 10px rgba(255, 0, 85, 0.2);
        }

        .cyber-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 35px;
        }

        /* Botón ABORTAR */
        .btn-abortar {
            background: transparent;
            border: 1px solid #00f2ff;
            color: #00f2ff;
            text-transform: uppercase;
            padding: 12px 35px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            letter-spacing: 2px;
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

        /* Botón EJECUTAR REGISTRO */
        .btn-ejecutar {
            background: #00f2ff;
            border: none;
            color: #000;
            text-transform: uppercase;
            font-weight: bold;
            padding: 12px 35px;
            border-radius: 6px;
            letter-spacing: 2px;
            box-shadow: 0 0 15px #00f2ff;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-family: 'Orbitron', sans-serif;
        }

        .btn-ejecutar:hover {
            background: #fff;
            box-shadow: 0 0 25px #fff;
            color: #000;
        }
    </style>
</head>
<body>

    <div class="cyber-container">
        <h2 class="cyber-title"><i class="fa-solid fa-square-plus"></i> Nuevo Método</h2>
        
        @if ($errors->any())
            <div class="cyber-alert">
                <i class="fa-solid fa-triangle-exclamation"></i> 
                @foreach ($errors->all() as $error)
                    {{ $error }}
                @endforeach
            </div>
        @endif

        @if (session('error'))
            <div class="cyber-alert">
                <i class="fa-solid fa-radiation"></i> {{ session('error') }}
            </div>
        @endif
        
        <form action="{{ route('metodos_pago.store') }}" method="POST">
            @csrf
            
            <div class="cyber-group">
                <label class="cyber-label">Identificación del Método</label>
                <input type="text" name="nombre" class="cyber-input" placeholder="NOMBRE DEL MÉTODO (EJ. TRANSFERENCIA)" required autocomplete="off">
            </div>

            <div class="cyber-group">
                <label class="cyber-label">Especificaciones de Datos</label>
                <textarea name="descripcion" class="cyber-input" rows="5" placeholder="DESCRIPCIÓN TÉCNICA O NOTAS ADICIONALES"></textarea>
            </div>

            <div class="cyber-actions">
                <a href="{{ route('metodos_pago.index') }}" class="btn-abortar">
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