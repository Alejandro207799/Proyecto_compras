@extends('layouts.app')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>Detalles de Pago: {{ $metodo->nombre }}</h1>
        </div>
    </section>

    <section class="content">
        <div class="card shadow">
            <div class="card-header bg-dark">
                <h3 class="card-title">Historial de Pagos</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Monto</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pagos as $pago)
                        <tr>
                            <td>{{ $pago->id }}</td>
                            <td>${{ number_format($pago->monto, 2) }}</td>
                            <td>
                                <span class="badge badge-success">{{ $pago->estado }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center">No hay pagos registrados con este método.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                <a href="{{ route('metodos_pago.index') }}" class="btn btn-secondary">Volver</a>
            </div>
        </div>
    </section>
</div>
@endsection