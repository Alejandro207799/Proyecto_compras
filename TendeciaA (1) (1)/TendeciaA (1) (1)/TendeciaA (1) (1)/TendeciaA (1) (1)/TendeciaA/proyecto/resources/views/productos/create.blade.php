<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Core System - Indexar Componente</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: #030712;
            font-family: 'Orbitron', sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow-x: hidden;
            padding: 20px;
        }

        .cyber-panel {
            width: 100%;
            max-width: 900px;
            background: rgba(3, 7, 18, 0.95);
            border: 2px solid #00f2fe;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 0 25px rgba(0, 242, 254, 0.25), 
                        inset 0 0 15px rgba(0, 242, 254, 0.1);
            position: relative;
        }

        .cyber-header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 35px;
        }

        .cyber-header i {
            font-size: 2rem;
            color: #00f2fe;
            filter: drop-shadow(0 0 8px #00f2fe);
        }

        .cyber-header h2 {
            color: #ffffff;
            font-size: 1.8rem;
            font-weight: 900;
            letter-spacing: 3px;
            text-transform: uppercase;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
        }

        .cyber-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 20px;
        }

        .col-3 { grid-column: span 3; }
        .col-2 { grid-column: span 2; }
        .col-4 { grid-column: span 4; }
        .col-6 { grid-column: span 6; }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group label {
            color: #00f2fe;
            font-size: 0.75rem;
            font-weight: bold;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .cyber-input {
            width: 100%;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid #00f2fe;
            border-radius: 6px;
            padding: 14px 16px;
            color: #ffffff;
            font-family: 'Orbitron', sans-serif;
            font-size: 0.9rem;
            letter-spacing: 1px;
            outline: none;
            transition: all 0.3s ease;
        }

        .cyber-input:focus {
            border-color: #00f2fe;
            box-shadow: 0 0 12px rgba(0, 242, 254, 0.6);
            background: rgba(15, 23, 42, 0.9);
        }

        .cyber-input::placeholder {
            color: rgba(255, 255, 255, 0.3);
        }

        .cyber-input[type="file"] {
            padding: 10px 16px;
            cursor: pointer;
        }

        textarea.cyber-input {
            resize: vertical;
            min-height: 100px;
        }

        .cyber-actions {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .btn-cyber {
            font-family: 'Orbitron', sans-serif;
            font-weight: 700;
            font-size: 0.85rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            text-decoration: none;
            padding: 15px 30px;
            border-radius: 6px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }

        .btn-abort {
            background: transparent;
            border: 1px solid #00f2fe;
            color: #00f2fe;
        }

        .btn-abort:hover {
            background: rgba(0, 242, 254, 0.1);
            box-shadow: 0 0 15px rgba(0, 242, 254, 0.3);
        }

        .btn-execute {
            background: #00f2fe;
            border: none;
            color: #030712;
            box-shadow: 0 0 15px rgba(0, 242, 254, 0.5);
        }

        .btn-execute:hover {
            background: #ffffff;
            color: #030712;
            box-shadow: 0 0 25px rgba(255, 255, 255, 0.8);
            transform: translateY(-2px);
        }

        .cyber-alert-error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid #ef4444;
            box-shadow: 0 0 10px rgba(239, 68, 68, 0.2);
            color: #f87171;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 25px;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
        }

        @media (max-width: 768px) {
            .cyber-grid { grid-template-columns: 1fr; }
            .col-3, .col-2, .col-4, .col-6 { grid-column: span 1; }
            .cyber-actions { flex-direction: column-reverse; }
            .btn-cyber { width: 100%; justify-content: center; }
        }
    </style>
</head>
<body>

    <div class="cyber-panel">
        
        <div class="cyber-header">
            <i class="fas fa-boxes"></i>
            <h2>Indexar Componente / Producto</h2>
        </div>

        @if(session('error'))
            <div class="cyber-alert-error">
                <i class="fas fa-exclamation-triangle" style="margin-right: 8px;"></i> {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('productos.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="cyber-grid">
                
                <div class="form-group col-6">
                    <label>Nombre del Producto <strong style="color:red;">(*)</strong></label>
                    <input type="text" class="cyber-input" name="nombre" placeholder="Ej. Memoria RAM DDR5 16GB" value="{{ old('nombre') }}" autocomplete="off" required>
                </div>

                <div class="form-group col-3">
                    <label>Precio de Venta ($) <strong style="color:red;">(*)</strong></label>
                    <input type="number" step="0.01" class="cyber-input" name="precio_venta" placeholder="0.00" value="{{ old('precio_venta') }}" required>
                </div>

                <div class="form-group col-3">
                    <label>Precio de Compra ($) <strong style="color:red;">(*)</strong></label>
                    <input type="number" step="0.01" class="cyber-input" name="precio_compra" placeholder="0.00" value="{{ old('precio_compra') }}" required>
                </div>

                <div class="form-group col-3">
                    <label>Stock Actual <strong style="color:red;">(*)</strong></label>
                    <input type="number" class="cyber-input" name="stock" placeholder="0" value="{{ old('stock') }}" required>
                </div>

                <div class="form-group col-3">
                    <label>Stock Máximo <strong style="color:red;">(*)</strong></label>
                    <input type="number" class="cyber-input" name="stockMaximo" placeholder="Ej. 500" value="{{ old('stockMaximo') }}" required>
                </div>

                <div class="form-group col-6">
                    <label>Descripción del Producto <strong style="color:red;">(*)</strong></label>
                    <textarea class="cyber-input" name="descripcion" placeholder="Detalles técnicos del producto..." required>{{ old('descripcion') }}</textarea>
                </div>

                <div class="form-group col-6">
                    <label>Imagen del Componente</label>
                    <input type="file" class="cyber-input" name="imagen" accept="image/*">
                </div>

            </div>

            <div class="cyber-actions">
                <a href="{{ route('productos.index') }}" class="btn-cyber btn-abort">
                    <i class="fas fa-arrow-left"></i> Abortar Operación
                </a>
                <button type="submit" class="btn-cyber btn-execute">
                    <i class="fas fa-database"></i> Indexar Registro
                </button>
            </div>

        </form>
    </div>

</body>
</html>