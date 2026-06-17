<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Core System - Nueva Factura</title>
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

        /* Contenedor Principal con Resplandor Neón Cian */
        .cyber-panel {
            width: 100%;
            max-width: 850px;
            background: rgba(3, 7, 18, 0.95);
            border: 2px solid #00f2fe;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 0 25px rgba(0, 242, 254, 0.25), 
                        inset 0 0 15px rgba(0, 242, 254, 0.1);
            position: relative;
        }

        /* Cabecera del Formulario */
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

        /* Estructura de la Grilla */
        .cyber-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .full-width {
            grid-column: span 2;
        }

        /* Bloques de Input Estilizados */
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

        /* Inputs, Selects y Date Pickers integrados al tema oscuro */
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

        /* Personalización del Selector Desplegable */
        select.cyber-input {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%2300f2fe' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 16px;
            padding-right: 40px;
        }

        select.cyber-input option {
            background-color: #0f172a;
            color: #ffffff;
        }

        /* Botonera de Comandos Inferiores */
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

        /* Botón Abortar / Volver */
        .btn-abort {
            background: transparent;
            border: 1px solid #00f2fe;
            color: #00f2fe;
        }

        .btn-abort:hover {
            background: rgba(0, 242, 254, 0.1);
            box-shadow: 0 0 15px rgba(0, 242, 254, 0.3);
        }

        /* Botón Ejecutar Registro */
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

        /* Notificaciones Flotantes de error internas del Formulario */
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

        /* Soporte para pantallas móviles */
        @media (max-width: 768px) {
            .cyber-grid {
                grid-template-columns: 1fr;
            }
            .full-width {
                grid-column: span 1;
            }
            .cyber-actions {
                flex-direction: column-reverse;
            }
            .btn-cyber {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

    <div class="cyber-panel">
        
        <div class="cyber-header">
            <i class="fas fa-file-invoice"></i>
            <h2>Nueva Factura</h2>
        </div>

        @if(session('error'))
            <div class="cyber-alert-error">
                <i class="fas fa-exclamation-triangle mr-2"></i> {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('facturas.store') }}">
            @csrf

            <div class="cyber-grid">
                
                <div class="form-group">
                    <label>Fecha y Hora de Emisión</label>
                    <input type="datetime-local" class="cyber-input" name="fecha" id="fecha_auto" required>
                </div>

                <div class="form-group">
                    <label>Monto Total ($)</label>
                    <input type="number" step="0.01" class="cyber-input" name="total" placeholder="0.00" value="{{ old('total') }}" required>
                </div>

                <div class="form-group">
                    <label>Proveedor Relacionado</label>
                    <select class="cyber-input" name="proveedor_id" required>
                        <option value="" disabled selected>Seleccione Proveedor</option>
                        @foreach($proveedores as $prov)
                            <option value="{{ $prov->id }}" {{ old('proveedor_id') == $prov->id ? 'selected' : '' }}>
                                {{ $prov->nombre }} (ID: {{ $prov->id }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Tipo de Pago</label>
                    <input type="text" class="cyber-input" name="tipopago" placeholder="Ej. contado / credito" value="{{ old('tipopago') }}" autocomplete="off" required>
                </div>

                <div class="form-group full-width">
                    <label>Saldo Pendiente ($)</label>
                    <input type="number" step="0.01" class="cyber-input" name="saldopendiente" placeholder="0.00" value="{{ old('saldopendiente', '0.00') }}" required>
                </div>

            </div>

            <div class="cyber-actions">
                <a href="{{ route('facturas.index') }}" class="btn-cyber btn-abort">
                    <i class="fas fa-arrow-left"></i> Abortar
                </a>
                <button type="submit" class="btn-cyber btn-execute">
                    <i class="fas fa-microchip"></i> Ejecutar Registro
                </button>
            </div>

        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const inputFecha = document.getElementById('fecha_auto');
            
            // Instancia de fecha y hora del sistema cliente en tiempo de renderizado
            const ahora = new Date();
            
            // Cálculo del desfase de zona horaria local en milisegundos (para sincronizar hora exacta)
            const offset = ahora.getTimezoneOffset() * 60000;
            
            // Conversión y formateo limpio a ISO estándar cortando en el carácter 16 (YYYY-MM-DDTHH:MM)
            const horaLocalISO = new Date(ahora.getTime() - offset).toISOString().slice(0, 16);
            
            // Inyección automática en la propiedad value del input cian
            inputFecha.value = horaLocalISO;
        });
    </script>
</body>
</html>