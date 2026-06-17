@extends('layouts.app')

@section('content')
<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="card mt-4">
                <div class="card-header bg-dark text-white">
                    <h3 class="card-title">Gestión de Detalles de Pago</h3>
                </div>
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Monto</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($detalles as $detalle)
                            <tr>
                                <td>{{ $detalle->id }}</td>
                                <td>${{ number_format($detalle->monto, 2) }}</td>
                                <td>
                                    <button type="button" 
                                            class="btn-cambiar-pago btn btn-sm {{ strtolower($detalle->estado) == 'completado' ? 'btn-success' : 'btn-warning' }}" 
                                            data-id="{{ $detalle->id }}"
                                            style="min-width: 100px;">
                                        {{ ucfirst($detalle->estado) }}
                                    </button>
                                </td>
                                <td>
                                    <form action="{{ route('detalles_pago.destroy', $detalle->id) }}" method="POST" onsubmit="return confirm('¿Seguro?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i> Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const botones = document.querySelectorAll('.btn-cambiar-pago');

    botones.forEach(boton => {
        boton.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const url = `{{ url('/detalles_pago') }}/${id}/estado`;

            // Efecto de carga visual
            this.style.opacity = '0.5';
            this.disabled = true;

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                this.style.opacity = '1';
                this.disabled = false;
                
                // Actualizar texto y colores al instante
                if (data.nuevoEstado.toLowerCase() === 'completado') {
                    this.innerText = 'Completado';
                    this.classList.remove('btn-warning');
                    this.classList.add('btn-success');
                } else {
                    this.innerText = 'Pendiente';
                    this.classList.remove('btn-success');
                    this.classList.add('btn-warning');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                this.style.opacity = '1';
                this.disabled = false;
                alert('No se pudo actualizar el pago.');
            });
        });
    });
});
</script>
@endsection