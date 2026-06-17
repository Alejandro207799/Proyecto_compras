@extends('layouts.app')

@section('content')
<div class="content-wrapper">
    <section class="content">
        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title">Detalles de la Factura #{{ $factura->id }}</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Precio Unitario</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($detalles as $d)
                        <tr>
                            <td>{{ $d->nombre_producto }}</td>
                            <td>{{ $d->cantidad }}</td>
                            <td>${{ number_format($d->precio_unitario, 2) }}</td>
                            <td>${{ number_format($d->cantidad * $d->precio_unitario, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
@endsection