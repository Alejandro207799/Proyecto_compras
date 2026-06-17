@extends('layouts.app_authentication')

@section('title', 'Restablecer Contraseña')

@section('content')
<style>
    /* Bloqueo de menús y fondo profundo */
    .main-sidebar, .main-header, .navbar, aside { display: none !important; }
    
    .login-page {
        background: #010409 !important;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
        padding: 20px;
    }

    /* Contenedor Neón Proporcional */
    .neon-container {
        background: #010409;
        border: 2px solid #00d4ff;
        border-radius: 12px;
        padding: 50px 40px;
        width: 100%;
        max-width: 420px; /* Ancho ideal para que no se vea flaco ni gordo */
        box-shadow: 0 0 25px rgba(0, 212, 255, 0.3);
        text-align: center;
        position: relative;
    }

    /* Ajuste del Logo para que no se rompa */
    .logo-img {
        width: 90px; 
        height: auto;
        margin-bottom: 20px;
        filter: drop-shadow(0 0 8px rgba(0, 212, 255, 0.6));
        display: block;
        margin-left: auto;
        margin-right: auto;
    }

    .system-title {
        color: #00d4ff;
        font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        font-weight: 800;
        font-size: 1.8rem;
        letter-spacing: 3px;
        margin-bottom: 5px;
        text-transform: uppercase;
    }

    .system-subtitle {
        color: #ffffff;
        font-size: 0.75rem;
        letter-spacing: 1px;
        margin-bottom: 35px;
        text-transform: uppercase;
        opacity: 0.9;
    }

    /* Inputs estilo Cyberpunk */
    .custom-input {
        background: rgba(15, 23, 42, 0.8) !important;
        border: 1px solid #00d4ff !important;
        color: #ffffff !important;
        border-radius: 6px !important;
        height: 50px;
        font-size: 0.9rem;
        margin-bottom: 25px;
        padding-left: 15px;
        transition: 0.3s;
    }

    .custom-input:focus {
        box-shadow: 0 0 10px rgba(0, 212, 255, 0.5) !important;
        outline: none;
    }

    /* Botón de alto impacto */
    .btn-action {
        background: linear-gradient(135deg, #00d4ff 0%, #0056b3 100%) !important;
        border: none !important;
        color: #ffffff !important;
        font-weight: 700 !important;
        height: 50px;
        width: 100%;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        border-radius: 6px !important;
        cursor: pointer;
        box-shadow: 0 5px 15px rgba(0, 86, 179, 0.4);
    }

    .btn-action:hover {
        transform: translateY(-2px);
        filter: brightness(1.1);
        box-shadow: 0 8px 20px rgba(0, 212, 255, 0.4);
    }

    .back-link {
        display: block;
        margin-top: 25px;
        color: #00d4ff;
        font-size: 0.8rem;
        text-decoration: none;
        transition: 0.3s;
    }

    .back-link:hover {
        text-shadow: 0 0 5px #00d4ff;
        text-decoration: underline;
    }
</style>

<div class="login-page">
    <div class="neon-container">
        <!-- Logo con fallback por si la ruta falla -->
        <img src="{{ asset('backend/dist/img/logo_audysoft.png') }}" 
             alt="Logo" 
             class="logo-img"
             onerror="this.src='https://via.placeholder.com/90/010409/00d4ff?text=LOGO'">

        <h1 class="system-title">MI SISTEMA</h1>
        <p class="system-subtitle">Restablecer Contraseña</p>

        @if (session('status'))
            <div class="alert alert-success" style="background: rgba(0, 212, 255, 0.1); border: 1px solid #00d4ff; color: #00d4ff; font-size: 0.8rem; border-radius: 5px; margin-bottom: 20px;">
                {{ session('status') }}
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST">
            @csrf
            <div class="form-group">
                <input type="email" name="email" class="form-control custom-input @error('email') is-invalid @enderror" 
                       placeholder="INTRODUCE TU EMAIL" value="{{ old('email') }}" required autofocus>
                
                @error('email')
                    <span class="invalid-feedback" role="alert" style="color: #ff4d4d; font-size: 0.75rem; display: block; margin-top: -18px; margin-bottom: 15px; text-align: left;">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <button type="submit" class="btn btn-action">
                Enviar Enlace de Recuperación
            </button>
        </form>

        <a href="{{ route('login') }}" class="back-link">
            ¿Recordaste tu cuenta? Volver al Inicio
        </a>
    </div>
</div>
@endsection