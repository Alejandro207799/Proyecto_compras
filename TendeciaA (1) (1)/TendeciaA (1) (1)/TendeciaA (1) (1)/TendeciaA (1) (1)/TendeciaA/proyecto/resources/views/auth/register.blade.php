@extends('layouts.app_authentication')

@section('content')
<!-- Importamos FontAwesome para que los iconos carguen sí o sí -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    /* Reset de Interfaz */
    .main-sidebar, .main-header, .navbar, aside { display: none !important; }
    .content-wrapper { margin-left: 0 !important; background: #010409 !important; }

    body {
        background-color: #010409 !important;
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
        height: 100vh !important;
        margin: 0;
    }

    /* Caja Compacta y Neón */
    .register-box-neon {
        background: #010409;
        border: 2px solid #00d4ff;
        border-radius: 15px;
        padding: 30px;
        width: 360px; /* Tamaño optimizado */
        box-shadow: 0 0 30px rgba(0, 212, 255, 0.4); 
        text-align: center;
    }

    /* Logo con Glow */
    .logo-container {
        width: 90px;
        height: 90px;
        background: radial-gradient(circle, rgba(0, 212, 255, 0.2) 0%, rgba(1, 4, 9, 0) 70%);
        margin: 0 auto 10px auto;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .logo-container img {
        width: 70px;
        filter: drop-shadow(0 0 8px #00d4ff);
    }

    .title-neon {
        color: #fff;
        font-size: 20px;
        font-weight: bold;
        letter-spacing: 1.5px;
        margin-bottom: 25px;
        text-transform: uppercase;
    }
    .title-neon span { color: #00d4ff; }

    /* Inputs con Iconos a la DERECHA (Igual a tu imagen de Login) */
    .input-neon-group {
        display: flex;
        border: 1px solid #00d4ff;
        border-radius: 8px;
        margin-bottom: 15px;
        background: rgba(15, 23, 42, 0.6);
        overflow: hidden;
    }

    .input-neon-group input {
        flex: 1;
        background: transparent;
        border: none;
        color: white;
        padding: 12px 15px;
        outline: none;
        font-size: 13px;
    }

    /* Área del Icono a la derecha */
    .icon-area {
        width: 45px;
        background: rgba(0, 212, 255, 0.1);
        border-left: 1px solid #00d4ff; /* Borde separador */
        display: flex;
        align-items: center;
        justify-content: center;
        color: #00d4ff;
    }

    /* Botón Profesional */
    .btn-neon-blue {
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: 8px;
        background: linear-gradient(90deg, #00d4ff, #0056b3);
        color: white;
        font-weight: bold;
        text-transform: uppercase;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(0, 212, 255, 0.3);
        margin-top: 5px;
    }

    .login-link {
        display: block;
        margin-top: 20px;
        color: #00d4ff;
        text-decoration: none;
        font-size: 12px;
    }
</style>

<div class="register-box-neon">
    <div class="logo-container">
        <img src="{{ asset('dist/img/logo-shopping.png') }}" alt="Logo">
    </div>

    <h2 class="title-neon">MI <span>SISTEMA</span></h2>

    <form action="{{ route('register') }}" method="POST">
        @csrf
        
        <!-- Nombre -->
        <div class="input-neon-group">
            <input type="text" name="name" placeholder="NOMBRE COMPLETO" required>
            <div class="icon-area"><i class="fas fa-user"></i></div>
        </div>

        <!-- Correo Electrónico -->
        <div class="input-neon-group">
            <input type="email" name="email" placeholder="CORREO ELECTRÓNICO" required>
            <div class="icon-area"><i class="fas fa-envelope"></i></div>
        </div>

        <!-- Contraseña -->
        <div class="input-neon-group">
            <input type="password" name="password" placeholder="CONTRASEÑA" required>
            <div class="icon-area"><i class="fas fa-lock"></i></div>
        </div>

        <!-- Repetir Contraseña -->
        <div class="input-neon-group">
            <input type="password" name="password_confirmation" placeholder="REPETIR CONTRASEÑA" required>
            <div class="icon-area"><i class="fas fa-lock"></i></div>
        </div>

        <button type="submit" class="btn-neon-blue">REGISTRARSE</button>
    </form>

    <a href="{{ route('login') }}" class="login-link">¿Ya tienes una cuenta? Inicia sesión aquí</a>
</div>
@endsection