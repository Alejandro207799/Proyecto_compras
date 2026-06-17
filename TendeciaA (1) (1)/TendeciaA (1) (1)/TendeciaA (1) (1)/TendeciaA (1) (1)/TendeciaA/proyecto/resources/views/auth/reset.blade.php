@extends('layouts.app_authentication')

@section('title','Restablecer Contraseña')

@section('content')
<div class="login-box" style="display: flex; justify-content: center; align-items: center; min-height: 100vh; background: #010409 !important;">
    {{-- Contenedor Neón --}}
    <div style="background: #0f172a; border: 2px solid #00d4ff; border-radius: 15px; padding: 40px; box-shadow: 0 0 20px rgba(0, 212, 255, 0.5); width: 100%; max-width: 400px;">
        
        <div class="text-center" style="margin-bottom: 30px;">
            <img src="{{asset('backend/dist/img/logo_audysoft.png')}}" alt="Logo" style="width: 70px; filter: drop-shadow(0 0 5px #00d4ff);">
            <h2 style="color: #00d4ff; font-family: sans-serif; letter-spacing: 2px; margin-top: 15px; font-weight: bold;">MI SISTEMA</h2>
        </div>

        <div class="card-body">
            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                {{-- Input Email --}}
                <div class="form-group" style="position: relative; margin-bottom: 20px;">
                    <i class="fas fa-envelope" style="position: absolute; left: 15px; top: 12px; color: #00d4ff;"></i>
                    <input id="email" type="email" name="email" 
                           class="form-control @error('email') is-invalid @enderror" 
                           placeholder="EMAIL" 
                           style="background: transparent; border: 1px solid #00d4ff; border-radius: 5px; color: white; padding-left: 45px; height: 45px;"
                           value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>
                    @error('email')
                        <span class="invalid-feedback" role="alert" style="color: #ff4d4d;"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                {{-- Input Nueva Contraseña --}}
                <div class="form-group" style="position: relative; margin-bottom: 20px;">
                    <i class="fas fa-lock" style="position: absolute; left: 15px; top: 12px; color: #00d4ff;"></i>
                    <input id="password" type="password" name="password" 
                           class="form-control @error('password') is-invalid @enderror" 
                           placeholder="NUEVA CONTRASEÑA" 
                           style="background: transparent; border: 1px solid #00d4ff; border-radius: 5px; color: white; padding-left: 45px; height: 45px;"
                           required>
                    @error('password')
                        <span class="invalid-feedback" role="alert" style="color: #ff4d4d;"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                {{-- Confirmar Contraseña --}}
                <div class="form-group" style="position: relative; margin-bottom: 25px;">
                    <i class="fas fa-lock" style="position: absolute; left: 15px; top: 12px; color: #00d4ff;"></i>
                    <input id="password-confirm" type="password" name="password_confirmation" 
                           class="form-control" 
                           placeholder="CONFIRMAR CONTRASEÑA" 
                           style="background: transparent; border: 1px solid #00d4ff; border-radius: 5px; color: white; padding-left: 45px; height: 45px;"
                           required>
                </div>

                <button type="submit" class="btn btn-block" 
                        style="background: linear-gradient(90deg, #00d4ff, #0056b3); border: none; color: white; font-weight: bold; height: 45px; text-transform: uppercase;">
                    RESTABLECER
                </button>
            </form>
        </div>
    </div>      
</div>

{{-- ESTO MATA EL MENÚ Y EL FONDO BLANCO --}}
<style>
    .main-sidebar, .main-header, .main-footer { display: none !important; }
    .content-wrapper { margin-left: 0 !important; background: #010409 !important; }
    body { background-color: #010409 !important; }
</style>
@endsection