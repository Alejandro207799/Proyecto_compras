@extends('layouts.app')

@section('title', 'Editar Método de Pago')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 style="font-family: 'Orbitron', sans-serif; font-weight: bold; color: #333;">Gestión de Pagos</h1>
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
                        <div class="card-header text-white" style="background-color: #343a40;">
                            <h3 class="card-title text-uppercase font-weight-bold mb-0" style="font-size: 1.1rem; letter-spacing: 1px;">
                                <i class="fas fa-credit-card mr-2"></i> Actualizar Método de Pago: #{{ $metodo->id }}
                            </h3>
                        </div>

                        <form method="POST" action="{{ route('metodos_pago.update', $metodo->id) }}">
                            @csrf
                            @method('PUT')

                            <div class="card-body bg-light">
                                <div class="row">
                                    
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Nombre del Método / Canal <strong style="color:red;">(*)</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-white"><i class="fas fa-wallet text-muted"></i></span>
                                                </div>
                                                <input type="text" class="form-control" name="nombre" placeholder="Ej. Efectivo, Tarjeta de Crédito, Transferencia Bancaria" autocomplete="off" value="{{ old('nombre', $metodo->nombre) }}" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group mb-0">
                                            <label class="font-weight-bold">Descripción / Condiciones de Pago <strong style="color:red;">(*)</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-white"><i class="fas fa-align-left text-muted"></i></span>
                                                </div>
                                                <textarea class="form-control" name="descripcion" rows="3" placeholder="Añade los detalles o especificaciones de este método..." style="resize: none;" required>{{ old('descripcion', $metodo->descripcion) }}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="card-footer bg-white border-top d-flex justify-content-end">
                                <a href="{{ route('metodos_pago.index') }}" class="btn btn-default btn-flat font-weight-bold mr-2 px-4 shadow-sm">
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