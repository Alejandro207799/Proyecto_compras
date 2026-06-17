@extends('layouts.app')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>Detalles de Facturación</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h3 class="card-title">Listado de Ítems</h3>
                </div>
                
                <div class="card-body p-0">
                    <table class="table table-striped table-bordered mb-0">
                        <thead>
                            <tr>
                                <th style="width: 50px">ID</th>
                                <th>Factura ID</th>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Precio Unit.</th>
                                <th>Subtotal</th>
                                <th class="text-center" style="width: 100px">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($detalles as $d)
                            <tr>
                                <td>{{ $d->id }}</td>
                                <td>#{{ $d->factura_id }}</td>
                                <td>{{ $d->producto_id }}</td> <!-- Aquí luego podrías hacer un Join para ver el nombre -->
                                <td>{{ $d->cantidad }}</td>
                                <td>${{ number_format($d->precio_unitario, 2) }}</td>
                                <td>${{ number_format($d->subtotal, 2) }}</td>
                                <td class="text-center">
                                    <!-- Formulario de Eliminación Directa -->
                                    <form action="{{ route('detalle_facturas.destroy', $d->id) }}" method="POST" onsubmit="return confirm('¿Eliminar esta línea de la factura?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </td>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">No hay detalles registrados.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection