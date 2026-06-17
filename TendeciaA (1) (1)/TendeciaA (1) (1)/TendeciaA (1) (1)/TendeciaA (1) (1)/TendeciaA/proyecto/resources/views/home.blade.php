@extends('layouts.app')

@section('title', 'Panel De Control')

@section('content')
<div class="container-fluid pt-3">
    <div class="row mb-3">
        <div class="col-sm-6">
            <h1 class="m-0" style="font-family: 'Orbitron', sans-serif; font-weight: bold;">Panel De Control</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info shadow">
                <div class="inner">
                    <h3>{{ $totalProveedores ?? '0' }}</h3> 
                    <p>Proveedores Registrados</p>
                </div>
                <div class="icon">
                    <i class="fas fa-truck"></i>
                </div>
                <a href="{{ route('proveedores.index') }}" class="small-box-footer">
                    Ver Proveedores <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success shadow">
                <div class="inner">
                    <h3>{{ $totalProductos ?? '0' }}</h3>
                    <p>Productos en Catálogo</p>
                </div>
                <div class="icon">
                    <i class="fas fa-boxes"></i>
                </div>
                <a href="{{ route('productos.index') }}" class="small-box-footer">
                    Ver Inventario <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning shadow">
                <div class="inner">
                    <h3>{{ $totalFacturas ?? '0' }}</h3>
                    <p>Facturas Emitidas</p>
                </div>
                <div class="icon">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
                <a href="{{ route('facturas.index') }}" class="small-box-footer">
                    Ver Facturación <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger shadow">
                <div class="inner">
                    <h3>{{ $pagosPendientes ?? '0' }}</h3>
                    <p>Pagos por Completar</p>
                </div>
                <div class="icon">
                    <i class="fas fa-clock"></i>
                </div>
                <a href="{{ route('detalles_pago.index') }}" class="small-box-footer">
                    Gestionar Pagos <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection