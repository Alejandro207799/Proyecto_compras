@extends('layouts.app')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1><i class="fas fa-file-invoice-dollar mr-2"></i>Gestión de Facturas</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card shadow-lg" style="border-radius: 15px; overflow: hidden;">
                <div class="card-header bg-dark text-white d-flex align-items-center">
                    <h3 class="card-title flex-grow-1 mb-0">Listado de Facturas</h3>
                    <div class="card-tools d-flex align-items-center">
                        <button type="button" id="btnExportarExcelFacturas" class="btn btn-success btn-sm mr-2 shadow-sm" style="background-color: #28a745; border-color: #28a745;">
                            <i class="fas fa-file-excel"></i> Exportar Excel
                        </button>
                        <a href="{{ route('facturas.create') }}" class="btn btn-success btn-sm shadow-sm">
                            <i class="fas fa-plus"></i> Nueva Factura
                        </a>
                    </div>
                </div>
                
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped table-bordered mb-0">
                            <thead class="thead-dark">
                                <tr class="text-center">
                                    <th style="width: 50px">ID</th>
                                    <th>N° Factura</th>
                                    <th>Fecha</th>
                                    <th>Total</th>
                                    <th style="width: 180px">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($facturas as $f)
                                <tr>
                                    <td class="text-center align-middle">{{ $f->id }}</td>
                                    <td class="text-center align-middle">
                                        <span class="badge badge-info p-2" style="font-size: 0.9rem; letter-spacing: 1px;">
                                            FAC-{{ str_pad($f->id, 4, '0', STR_PAD_LEFT) }}
                                        </span>
                                    </td>
                                    <td class="text-center align-middle">{{ $f->fecha }}</td>
                                    <td class="text-right align-middle px-4">
                                        <span class="text-success font-weight-bold">${{ number_format($f->total, 2) }}</span>
                                    </td>
                                    <td class="text-center align-middle">
                                        <div class="btn-group shadow-sm" role="group">
                                            <a href="{{ route('facturas.show', $f->id) }}" class="btn btn-primary btn-sm" title="Ver Detalles">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <a href="{{ route('facturas.pdf', $f->id) }}" class="btn btn-danger btn-sm" title="Descargar PDF">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>

                                            <a href="{{ route('facturas.edit', $f->id) }}" class="btn btn-info btn-sm" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <form action="{{ route('facturas.destroy', $f->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Estás seguro de eliminar esta factura?')">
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
                                    <td colspan="5" class="text-center p-5 text-muted">
                                        <i class="fas fa-folder-open fa-3x mb-3 d-block"></i>
                                        No hay facturas registradas en el sistema.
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

<style>
    .btn-group .btn {
        margin: 0 1px;
        border-radius: 4px !important;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(0, 242, 255, 0.05);
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('btnExportarExcelFacturas').addEventListener('click', function() {
        // 1. Apuntamos a la tabla de facturas
        const tabla = document.querySelector('table');
        const tablaClon = tabla.cloneNode(true);
        
        // 2. Limpieza de columnas interactivas (Elimina la columna de botones de Acción)
        tablaClon.querySelectorAll('tr').forEach(row => {
            if(row.cells.length > 0) {
                row.deleteCell(-1); // Vuela la última celda de cada fila de raíz
            }
        });

        // 3. Empaquetamos el HTML estructurado
        const estructuraHtml = tablaClon.outerHTML.replace(/ /g, '%20');
        const dataUri = 'data:application/vnd.ms-excel;charset=utf-8,\uFEFF' + estructuraHtml;
        
        // 4. Lanzamos la descarga automática sin tocar el servidor de XAMPP
        const linkDescarga = document.createElement('a');
        linkDescarga.href = dataUri;
        linkDescarga.download = 'Reporte_Facturas_' + new Date().toISOString().slice(0,10) + '.xls';
        document.body.appendChild(linkDescarga);
        linkDescarga.click();
        document.body.removeChild(linkDescarga);
    });
});
</script>
@endsection