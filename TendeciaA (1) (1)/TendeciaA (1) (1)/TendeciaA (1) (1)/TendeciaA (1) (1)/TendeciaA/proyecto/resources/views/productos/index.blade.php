@extends('layouts.app')

@section('content')
<div class="container-fluid pt-3">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card shadow">
        <div class="card-header bg-primary">
            <h3 class="card-title" style="font-family: 'Orbitron', sans-serif;">Listado de Productos</h3>
            <div class="card-tools">
                <button type="button" id="btnExportarExcel" class="btn btn-success btn-sm mr-2" style="background-color: #28a745; border-color: #28a745;">
                    <i class="fas fa-file-excel"></i> Exportar Excel
                </button>
                <a href="{{ route('productos.create') }}" class="btn btn-success btn-sm">
                    <i class="fas fa-plus"></i> Nuevo Producto
                </a>
            </div>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th style="text-align: center; width: 80px;">Imagen</th>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Precio de Venta</th>
                        <th>Stock</th>
                        <th>Estado</th>
                        <th style="text-align: center; width: 120px;">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($productos as $producto)
                    <tr>
                        <td style="text-align: center; vertical-align: middle;">
                            @if(!empty($producto->imagen))
                                {{-- CORRECCIÓN: Se cambió 'products' a 'productos' para que coincida con tu controlador --}}
                                <img src="{{ asset($producto->imagen) }}" 
                                     alt="{{ $producto->nombre }}" 
                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px; border: 1px solid #dee2e6;">
                            @else
                                <span class="badge badge-secondary" style="font-size: 0.7rem;">Sin Foto</span>
                            @endif
                        </td>
                        <td style="vertical-align: middle;">{{ $producto->id }}</td>
                        <td style="vertical-align: middle;">{{ $producto->nombre }}</td>
                        <td style="vertical-align: middle;">{{ $producto->descripcion }}</td>
                        <td style="vertical-align: middle;">${{ number_format($producto->precio_venta, 2) }}</td>
                        <td style="vertical-align: middle;">{{ $producto->stock }}</td>
                        <td style="vertical-align: middle;">
                            <button type="button" 
                                    class="btn-cambiar-estado badge {{ strtolower($producto->estado) == 'activo' ? 'badge-success' : 'badge-danger' }}" 
                                    data-id="{{ $producto->id }}"
                                    style="border:none; cursor:pointer; padding: 8px 12px;">
                                {{ ucfirst($producto->estado) }}
                            </button>
                        </td>
                        <td style="vertical-align: middle; text-align: center;">
                            <div class="btn-group">
                                {{-- CORRECCIÓN: Se agregó el atributo 'download' para forzar la descarga del PDF --}}
                                <a href="{{ route('productos.pdf', ['id' => $producto->id]) }}" class="btn btn-danger btn-sm" title="Descargar PDF" download>
                                    <i class="fas fa-file-pdf"></i>
                                </a>

                                <a href="{{ route('productos.edit', $producto->id) }}" class="btn btn-info btn-sm" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                
                                <form action="{{ route('productos.destroy', $producto->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar este producto? Esta acción no se puede deshacer.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Lógica existente para cambiar el estado dinámico por AJAX
    const botones = document.querySelectorAll('.btn-cambiar-estado');
    botones.forEach(boton => {
        boton.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const url = `{{ url('/productos') }}/${id}/estado`;
            this.style.opacity = '0.5';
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
                if (data.nuevoEstado.toLowerCase() === 'activo') {
                    this.innerText = 'Activo';
                    this.classList.remove('badge-danger');
                    this.classList.add('badge-success');
                } else {
                    this.innerText = 'Inactivo';
                    this.classList.remove('badge-success');
                    this.classList.add('badge-danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                this.style.opacity = '1';
                alert('Hubo un error al cambiar el estado');
            });
        });
    });

    // 2. Lógica del Botón de Excel (Descarga instantánea limpia de basuras HTML)
    document.getElementById('btnExportarExcel').addEventListener('click', function() {
        const tabla = document.querySelector('table');
        const tablaClon = tabla.cloneNode(true);
        
        // Limpiamos las columnas de Imagen y Acciones para que el Excel quede pro
        tablaClon.querySelectorAll('tr').forEach(row => {
            if(row.cells.length > 0) {
                row.deleteCell(-1); // Quita acciones
                row.deleteCell(0);  // Quita imagen
            }
        });

        const estructuraHtml = tablaClon.outerHTML.replace(/ /g, '%20');
        const dataUri = 'data:application/vnd.ms-excel;charset=utf-8,\uFEFF' + estructuraHtml;
        
        const linkDescarga = document.createElement('a');
        linkDescarga.href = dataUri;
        linkDescarga.download = 'Reporte_Productos_' + new Date().toISOString().slice(0,10) + '.xls';
        document.body.appendChild(linkDescarga);
        linkDescarga.click();
        document.body.removeChild(linkDescarga);
    });
});
</script>
@endsection