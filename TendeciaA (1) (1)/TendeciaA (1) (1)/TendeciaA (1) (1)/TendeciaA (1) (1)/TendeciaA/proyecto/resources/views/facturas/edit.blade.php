@extends('layouts.app')

@section('title', 'Editar Factura')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 style="font-family: 'Orbitron', sans-serif; font-weight: bold; color: #333;">Modificación de Documentos</h1>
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
                                <i class="fas fa-file-invoice-dollar mr-2"></i> Actualizar Registro de Factura: FAC-{{ str_pad($factura->id, 4, '0', STR_PAD_LEFT) }}
                            </h3>
                        </div>

                        <form method="POST" action="{{ route('facturas.update', $factura->id) }}">
                            @csrf
                            @method('PUT')

                            <div class="card-body bg-light">
                                <div class="row">
                                    
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Código de Referencia</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-white"><i class="fas fa-hashtag text-muted"></i></span>
                                                </div>
                                                <input type="text" class="form-control bg-white" value="FAC-{{ str_pad($factura->id, 4, '0', STR_PAD_LEFT) }}" readonly disabled>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Fecha de Emisión <strong style="color:red;">(*)</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-white"><i class="fas fa-calendar-alt text-muted"></i></span>
                                                </div>
                                                <input type="date" class="form-control" name="fecha" value="{{ old('fecha', $factura->fecha) }}" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Tipo de Pago <strong style="color:red;">(*)</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-white"><i class="fas fa-credit-card text-muted"></i></span>
                                                </div>
                                                <input type="text" class="form-control" name="tipopago" placeholder="Ej. Efectivo, Crédito" value="{{ old('tipopago', $factura->tipopago) }}" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mt-2">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Proveedor <strong style="color:red;">(*)</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-white"><i class="fas fa-truck text-muted"></i></span>
                                                </div>
                                                <select class="form-control" name="proveedor_id" required>
                                                    <option value="">-- Seleccione Proveedor --</option>
                                                    @foreach($proveedores as $prov)
                                                        <option value="{{ $prov->id }}" {{ old('proveedor_id', $factura->proveedor_id) == $prov->id ? 'selected' : '' }}>
                                                            {{ $prov->nombre }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mt-2">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Monto Total ($) <strong style="color:red;">(*)</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-white"><i class="fas fa-dollar-sign text-muted"></i></span>
                                                </div>
                                                <input type="number" step="0.01" class="form-control" name="total" placeholder="0.00" value="{{ old('total', $factura->total) }}" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4 mt-2">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Saldo Pendiente ($) <strong style="color:red;">(*)</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-white"><i class="fas fa-hand-holding-usd text-muted"></i></span>
                                                </div>
                                                <input type="number" step="0.01" class="form-control" name="saldopendiente" placeholder="0.00" value="{{ old('saldopendiente', $factura->saldopendiente) }}" required>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="card-footer bg-white border-top d-flex justify-content-end">
                                <a href="{{ route('facturas.index') }}" class="btn btn-default btn-flat font-weight-bold mr-2 px-4 shadow-sm">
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