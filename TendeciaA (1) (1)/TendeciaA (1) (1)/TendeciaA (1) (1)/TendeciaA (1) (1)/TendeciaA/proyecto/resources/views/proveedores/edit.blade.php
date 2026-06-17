@extends('layouts.app')

@section('title', 'Editar Proveedor')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 style="font-family: 'Orbitron', sans-serif; font-weight: bold; color: #333;">Módulo de Proveedores</h1>
                </div>
            </div>
        </div>
    </section>

    @include('layouts.partial.msg')

    <section class="content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    
                    <div class="card shadow-lg border-0">
                        <div class="card-header text-white" style="background-color: #007bff;">
                            <h3 class="card-title text-uppercase font-weight-bold mb-0" style="font-size: 1.1rem; letter-spacing: 1px;">
                                <i class="fas fa-user-edit mr-2"></i> Actualizar Ficha de Proveedor: #{{ $proveedor->id }}
                            </h3>
                        </div>

                        <form method="POST" action="{{ route('proveedores.update', $proveedor->id) }}">
                            @csrf
                            @method('PUT')

                            <div class="card-body bg-light">
                                <div class="row">
                                    
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Nombre Comercial / Razón Social <strong style="color:red;">(*)</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-white"><i class="fas fa-building text-muted"></i></span>
                                                </div>
                                                <input type="text" class="form-control" name="nombre" placeholder="Ej. Distribuidores Globales S.A.S." autocomplete="off" value="{{ old('nombre', $proveedor->nombre) }}" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Teléfono de Contacto <strong style="color:red;">(*)</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-white"><i class="fas fa-phone text-muted"></i></span>
                                                </div>
                                                <input type="text" class="form-control" name="telefono" placeholder="Ej. +57 300 123 4567" autocomplete="off" value="{{ old('telefono', $proveedor->telefono) }}" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group mb-0">
                                            <label class="font-weight-bold">Correo Electrónico Corporativo <strong style="color:red;">(*)</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-white"><i class="fas fa-envelope text-muted"></i></span>
                                                </div>
                                                <input type="email" class="form-control" name="email" placeholder="Ej. contacto@proveedor.com" autocomplete="off" value="{{ old('email', $proveedor->email) }}" required>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <input type="hidden" name="registradopor" value="{{ Auth::id() ?? 1 }}">
                            </div>

                            <div class="card-footer bg-white border-top d-flex justify-content-end">
                                <a href="{{ route('proveedores.index') }}" class="btn btn-default btn-flat font-weight-bold mr-2 px-4 shadow-sm">
                                    <i class="fas fa-arrow-left mr-1"></i> Regresar
                                </a>
                                <button type="submit" class="btn btn-primary btn-flat font-weight-bold px-4 shadow-sm" style="background-color: #007bff; border-color: #007bff;">
                                    <i class="fas fa-save mr-1"></i> Guardar Cambios
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection