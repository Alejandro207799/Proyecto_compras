@extends('layouts.app')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Métodos de Pago</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="icon fas fa-check"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="card shadow">
                <div class="card-header" style="background-color: #343a40; color: white; d-flex align-items-center">
                    <h3 class="card-title" style="margin: 0; display: inline-block;">Listado de Métodos de Pago</h3>
                    <div class="card-tools" style="float: right;">
                        <button type="button" id="btnExportarExcelMetodos" class="btn btn-success btn-sm mr-2" style="background-color: #28a745; border-color: #28a745;">
                            <i class="fas fa-file-excel"></i> Exportar Excel
                        </button>
                        <a href="{{ route('metodos_pago.create') }}" class="btn btn-success btn-sm">
                            <i class="fas fa-plus"></i> Nuevo Método
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered mb-0">
                            <thead>
                                <tr class="bg-light text-center">
                                    <th style="width: 50px">ID</th>
                                    <th>Nombre / Método</th>
                                    <th>Descripción</th>
                                    <th>Estado</th> 
                                    <th style="width: 180px">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($metodos as $metodo)
                                <tr>
                                    <td class="text-center">{{ $metodo->id }}</td>
                                    <td><strong>{{ $metodo->nombre }}</strong></td>
                                    <td>{{ $metodo->descripcion ?? 'Sin descripción' }}</td>
                                    
                                    <td class="text-center">
                                        <form action="{{ route('metodos_pago.estado', $metodo->id) }}" method="POST">
                                            @csrf
                                            @if(($metodo->estado ?? 1) == 1)
                                                <button type="submit" class="btn btn-success btn-xs shadow-sm" title="Click para inactivar">
                                                    <i class="fas fa-check-circle"></i> Activo
                                                </button>
                                            @else
                                                <button type="submit" class="btn btn-danger btn-xs shadow-sm" title="Click para activar">
                                                    <i class="fas fa-times-circle"></i> Inactivo
                                                </button>
                                            @endif
                                        </form>
                                    </td>

                                    <td class="text-center">
                                        <div class="btn-group">
                                            {{-- CORRECCIÓN: Botón rojo integrado para descargar el reporte físico PDF --}}
                                            <a href="{{ route('metodos.pdf', ['id' => $metodo->id]) }}" class="btn btn-danger btn-sm" title="Descargar PDF" download>
                                                <i class="fas fa-file-pdf"></i>
                                            </a>

                                            <a href="{{ route('metodos_pago.show', $metodo->id) }}" class="btn btn-primary btn-sm" title="Ver detalles">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('metodos_pago.edit', $metodo->id) }}" class="btn btn-info btn-sm" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('metodos_pago.destroy', $metodo->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Estás seguro?')">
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
                                    <td colspan="5" class="text-center p-4 text-muted">
                                        No hay métodos registrados.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('btnExportarExcelMetodos').addEventListener('click', function() {
        // 1. Apuntamos a la tabla de métodos de pago
        const tabla = document.querySelector('table');
        const tablaClon = tabla.cloneNode(true);
        
        // 2. Removemos la última columna (Acción) para limpiar el Excel
        tablaClon.querySelectorAll('tr').forEach(row => {
            if(row.cells.length > 0) {
                row.deleteCell(-1); // Vuela la columna de botones de Acción
            }
        });

        // 3. Formateamos la estructura HTML para forzar la descarga de Excel
        const estructuraHtml = tablaClon.outerHTML.replace(/ /g, '%20');
        const dataUri = 'data:application/vnd.ms-excel;charset=utf-8,\uFEFF' + estructuraHtml;
        
        // 4. Disparamos la descarga automática en caliente
        const linkDescarga = document.createElement('a');
        linkDescarga.href = dataUri;
        linkDescarga.download = 'Reporte_MetodosPago_' + new Date().toISOString().slice(0,10) + '.xls';
        document.body.appendChild(linkDescarga);
        linkDescarga.click();
        document.body.removeChild(linkDescarga);
    });
});
</script>
@endsection