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

    <div class="card shadow">
        <div class="card-header bg-dark d-flex justify-content-between align-items-center">
            <h3 class="card-title text-white" style="margin: 0;">Listado de Proveedores</h3>
            <div class="card-tools ml-auto d-flex align-items-center">
                <button type="button" id="btnExportarExcel" class="btn btn-success btn-sm mr-2" style="background-color: #28a745; border-color: #28a745;">
                    <i class="fas fa-file-excel"></i> Exportar Excel
                </button>
                <a href="{{ route('proveedores.create') }}" class="btn btn-success btn-sm">
                    <i class="fas fa-plus"></i> Nuevo Proveedor
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre / Empresa</th>
                            <th>Teléfono</th>
                            <th>Email</th>
                            <th>Estado</th>
                            <th width="140px">Acción</th> </tr>
                    </thead>
                    <tbody>
                        @forelse($proveedores as $prov)
                        <tr>
                            <td>{{ $prov->id }}</td>
                            <td>{{ $prov->nombre }}</td>
                            <td>{{ $prov->telefono ?? 'N/A' }}</td>
                            <td>{{ $prov->email ?? 'N/A' }}</td>
                            <td>
                                <button type="button" 
                                    class="btn btn-sm btn-estado-ajax {{ strtolower($prov->estado) == 'activo' ? 'btn-success' : 'btn-secondary' }}" 
                                    data-id="{{ $prov->id }}">
                                    {{ ucfirst($prov->estado) }}
                                </button>
                            </td>
                            <td>
                                <div class="d-flex justify-content-around align-items-center">
                                    <a href="{{ route('proveedores.pdf', $prov->id) }}" class="btn btn-danger btn-sm" title="Descargar PDF">
                                        <i class="fas fa-file-pdf"></i>
                                    </a>

                                    <a href="{{ route('proveedores.edit', $prov->id) }}" class="btn btn-info btn-sm" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    <form action="{{ route('proveedores.destroy', $prov->id) }}" method="POST" onsubmit="return confirm('¿Seguro de eliminar este proveedor?')" style="display: inline; margin: 0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">No se encontraron proveedores en la base de datos.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // 1. Lógica AJAX que ya tenías para cambiar de estado de forma dinámica
    $('.btn-estado-ajax').on('click', function() {
        let btn = $(this);
        let id = btn.data('id');
        let url = "{{ route('proveedores.cambiarEstado', ':id') }}".replace(':id', id);

        btn.prop('disabled', true).text('...');

        $.ajax({
            url: url,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if(response.success) {
                    if(response.nuevoEstado.toLowerCase() === 'activo') {
                        btn.removeClass('btn-secondary').addClass('btn-success').text('Activo');
                    } else {
                        btn.removeClass('btn-success').addClass('btn-secondary').text('Inactivo');
                    }
                }
            },
            error: function() {
                alert('Hubo un error al cambiar el estado.');
                location.reload();
            },
            complete: function() {
                btn.prop('disabled', false);
            }
        });
    });

    // 2. LÓGICA GUERRERA PARA EXPORTAR EL EXCEL AL VUELO
    document.getElementById('btnExportarExcel').addEventListener('click', function() {
        // Seleccionamos la tabla de proveedores
        const tabla = document.querySelector('table');
        const tablaClon = tabla.cloneNode(true);
        
        // Removemos la última columna (Acción) para que no salga basura en el Excel
        tablaClon.querySelectorAll('tr').forEach(row => {
            if(row.cells.length > 0) {
                row.deleteCell(-1); // Borra la celda de acciones (la última de la derecha)
            }
        });

        // Construimos el archivo codificado en URI
        const estructuraHtml = tablaClon.outerHTML.replace(/ /g, '%20');
        const dataUri = 'data:application/vnd.ms-excel;charset=utf-8,\uFEFF' + estructuraHtml;
        
        // Generamos la descarga instantánea en el navegador
        const linkDescarga = document.createElement('a');
        linkDescarga.href = dataUri;
        linkDescarga.download = 'Reporte_Proveedores_' + new Date().toISOString().slice(0,10) + '.xls';
        document.body.appendChild(linkDescarga);
        linkDescarga.click();
        document.body.removeChild(linkDescarga);
    });
});
</script>
@endsection