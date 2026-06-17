<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido | Sistema de Compras </title>
    <!-- Google Fonts: Orbitron para estilo futurista -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Poppins:wght@300;400&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            /* Fondo Negro Profundo Cyberpunk */
            background-color: #030a12;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Poppins', sans-serif;
            overflow: hidden;
            position: relative;
        }

        /* Efecto de luz ambiental en el fondo */
        body::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(0, 212, 255, 0.1);
            filter: blur(100px);
            border-radius: 50%;
            z-index: 0;
        }

        .cyber-card {
            background: rgba(10, 20, 30, 0.8);
            border: 2px solid #00d4ff;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            width: 100%;
            max-width: 450px;
            position: relative;
            z-index: 1;
            /* Resplandor Cian (Neon Glow) */
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.4), inset 0 0 10px rgba(0, 212, 255, 0.2);
            /* Animación de entrada */
            animation: fadeInNeon 1.5s ease-out;
        }

        @keyframes fadeInNeon {
            0% { opacity: 0; box-shadow: 0 0 0px rgba(0, 212, 255, 0); transform: scale(0.9); }
            100% { opacity: 1; box-shadow: 0 0 20px rgba(0, 212, 255, 0.4); transform: scale(1); }
        }

        .logo-neon {
            width: 100px;
            height: 100px;
            margin: 0 auto 20px;
            background: radial-gradient(circle, rgba(0, 212, 255, 0.3) 0%, rgba(3, 10, 18, 0.1) 70%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 30px rgba(0, 212, 255, 0.6);
            animation: pulseNeon 2s infinite;
        }

        @keyframes pulseNeon {
            0% { box-shadow: 0 0 20px rgba(0, 212, 255, 0.5); }
            50% { box-shadow: 0 0 40px rgba(0, 212, 255, 0.8); }
            100% { box-shadow: 0 0 20px rgba(0, 212, 255, 0.5); }
        }

        .logo-neon img {
            width: 70%;
            filter: drop-shadow(0 0 5px #00d4ff);
        }

        h1 {
            font-family: 'Orbitron', sans-serif;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 10px;
            font-size: 1.8rem;
        }

        h1 span {
            color: #00d4ff;
            text-shadow: 0 0 10px #00d4ff;
        }

        .tagline {
            color: #00d4ff;
            font-size: 0.9rem;
            margin-bottom: 30px;
            opacity: 0.8;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .cyber-btn {
            padding: 15px;
            border-radius: 5px;
            text-decoration: none;
            font-family: 'Orbitron', sans-serif;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
            border: 1px solid #00d4ff;
        }

        /* Botón Registro (Estilo secundario neon) */
        .btn-register {
            background: transparent;
            color: #00d4ff;
        }

        .btn-register:hover {
            background: rgba(0, 212, 255, 0.1);
            box-shadow: 0 0 15px rgba(0, 212, 255, 0.5);
        }

        /* Botón Login (Estilo principal sólido como el botón ACCEDER) */
        .btn-login {
            background: linear-gradient(90deg, #007bff, #00d4ff);
            color: white;
            box-shadow: 0 0 15px rgba(0, 123, 255, 0.6);
        }

        .btn-login:hover {
            transform: scale(1.02);
            box-shadow: 0 0 25px rgba(0, 212, 255, 0.8);
        }

        .btn-login i, .btn-register i {
            margin-right: 10px;
        }

        .footer-link {
            margin-top: 25px;
            display: block;
            color: #00d4ff;
            font-size: 0.8rem;
            text-decoration: underline;
            opacity: 0.6;
        }

        .footer-link:hover {
            opacity: 1;
        }
    </style>
</head>
<body>

    <div class="cyber-card">
        <div class="logo-neon">
            <img src="{{ asset('dist/img/logo-shopping.png') }}" alt="Logo">
        </div>
        
        <h1>SISTEMA DE <span>COMPRAS</span></h1>
        <p class="tagline">Elige una opción para continuar</p>

        <div class="btn-container">
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="cyber-btn btn-register">
                    <i class="fas fa-user-plus"></i> Registrarse
                </a>
            @endif

            <a href="{{ route('login') }}" class="cyber-btn btn-login">
                <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
            </a>
        </div>

        <a href="#" class="footer-link">¿Problemas? Contáctanos</a>
    </div>

</body>
</html>