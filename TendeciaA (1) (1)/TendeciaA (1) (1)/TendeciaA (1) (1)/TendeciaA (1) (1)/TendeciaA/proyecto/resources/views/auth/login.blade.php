@extends('layouts.app_authentication')

@section('title', 'Iniciar Sesión')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Rajdhani:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<style>
    body.login-page {
        background: radial-gradient(circle at center, #0a0b1e 0%, #010208 100%) !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        height: 100vh !important;
        margin: 0 !important;
        font-family: 'Rajdhani', sans-serif;
    }

    .login-box {
        width: 380px !important;
    }

    .card {
        background: rgba(16, 18, 35, 0.95) !important;
        border: 2px solid #00d4ff !important;
        box-shadow: 0 0 30px rgba(0, 212, 255, 0.3) !important;
        border-radius: 15px 0 15px 0 !important;
        padding: 15px;
    }

    /* CENTRADO DE LOGO SIN CAMBIAR TAMAÑO */
    .login-logo-img {
        height: 80px !important;
        width: auto; /* Mantiene la proporción original */
        filter: drop-shadow(0 0 10px #00d4ff);
        margin: 0 auto 15px auto; /* Centrado automático */
        display: block; /* Necesario para que el margin auto funcione */
    }

    /* CENTRADO DE TÍTULO */
    .system-title {
        color: #fff;
        font-family: 'Orbitron', sans-serif;
        font-size: 1.4rem;
        letter-spacing: 2px;
        margin-bottom: 25px;
        text-align: center; /* Alineación centrada del texto */
        width: 100%;
    }

    .input-container {
        width: 300px;
        margin: 0 auto 20px auto;
    }

    .input-group {
        background: rgba(0, 212, 255, 0.05) !important;
        border: 1px solid rgba(0, 212, 255, 0.5) !important;
        border-radius: 8px !important;
        overflow: hidden;
        display: flex;
        align-items: center;
    }

    .form-control {
        background: transparent !important;
        border: none !important;
        color: #fff !important;
        height: 45px !important;
        padding-left: 15px !important;
        flex: 1;
    }

    .form-control::placeholder {
        color: rgba(0, 212, 255, 0.4) !important;
        text-transform: uppercase;
        font-size: 0.8rem;
    }

    .input-group-text {
        background: rgba(0, 212, 255, 0.1) !important;
        border: none !important;
        color: #00d4ff !important;
        width: 45px;
        height: 45px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-left: 1px solid rgba(0, 212, 255, 0.3) !important;
    }

    .btn-cyber {
        background: linear-gradient(90deg, #00d4ff, #0055ff) !important;
        border: none !important;
        color: white !important;
        font-family: 'Orbitron', sans-serif;
        padding: 12px;
        width: 300px;
        margin: 10px auto;
        display: block;
        border-radius: 5px 15px 5px 15px !important;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn-cyber:hover {
        box-shadow: 0 0 20px rgba(0, 212, 255, 0.6) !important;
        transform: scale(1.02);
    }

    .cyber-link {
        color: #00d4ff !important;
        font-size: 0.8rem;
        text-decoration: underline;
    }
</style>

<div class="login-box">
    <div class="card">
        <div class="text-center">
            <!-- El logo ahora tiene display block y margin auto para centrarse perfectamente -->
            <img src="{{ asset('dist/img/logo-shopping.png') }}" alt="Logo" class="login-logo-img">
            <div class="system-title">MI <span style="color: #00d4ff;">SISTEMA</span></div>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="input-container">
                    <div class="input-group">
                        <input id="email" type="email" class="form-control" name="email" required placeholder="Email">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-envelope"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="input-container">
                    <div class="input-group">
                        <input id="password" type="password" class="form-control" name="password" required placeholder="Password">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-cyber">
                        ACCEDER
                    </button>
                </div>

                <div class="text-center mt-3">
                    <a href="{{ route('password.request') }}" class="cyber-link">¿Olvidaste tu contraseña?</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection