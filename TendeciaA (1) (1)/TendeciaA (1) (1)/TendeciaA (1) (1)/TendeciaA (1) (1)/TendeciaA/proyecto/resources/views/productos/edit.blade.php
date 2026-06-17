@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 style="font-family: 'Orbitron', sans-serif; font-weight: bold; color: #333;">Módulo de Inventario</h1>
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
                        <div class="card-header text-white" style="background-color: #007bff;">
                            <h3 class="card-title text-uppercase font-weight-bold mb-0" style="font-size: 1.1rem; tracking-spacing: 1px;">
                                <i class="fas fa-edit mr-2"></i> Actualizar Ficha de Producto: #{{ $producto->id }}
                            </h3>
                        </div>

                        <form method="POST" action="{{ route('productos.update', $producto->id) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="card-body bg-light">
                                <div class="row">
                                    
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Nombre del Artículo <strong style="color:red;">(*)</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-white"><i class="fas fa-box text-muted"></i></span>
                                                </div>
                                                <input type="text" class="form-control" name="nombre" placeholder="Ej. Memoria RAM Kingston" autocomplete="off" value="{{ old('nombre', $producto->nombre) }}" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3 col-sm-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Stock Disponible <strong style="color:red;">(*)</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-white"><i class="fas fa-boxes text-muted"></i></span>
                                                </div>
                                                <input type="number" class="form-control" name="stock" min="0" placeholder="0" value="{{ old('stock', $producto->stock) }}" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3 col-sm-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Precio de Venta (USD) <strong style="color:red;">(*)</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-white"><i class="fas fa-money-bill-wave text-muted"></i></span>
                                                </div>
                                                <input type="number" step="0.01" class="form-control" name="precio_venta" placeholder="0.00" value="{{ old('precio_venta', $producto->precio_venta) }}" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Descripción / Especificaciones Técnicas</label>
                                            <textarea class="form-control" name="descripcion" rows="3" placeholder="Añade detalles del producto..." style="resize: none;">{{ old('descripcion', $producto->descripcion) }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group mb-0">
                                            <label class="font-weight-bold">Actualizar Miniatura del Producto</label>
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" name="imagen" id="customFile" accept="image/*">
                                                <label class="custom-file-label" for="customFile">Seleccionar archivo de imagen...</label>
                                            </div>
                                            <small class="text-muted d-block mt-1">Dejar vacío si deseas mantener la ilustración actual del producto.</small>
                                        </div>
                                    </div>

                                </div>

                                <input type="hidden" name="registradopor" value="{{ Auth::user()->id }}">
                            </div>

                            <div class="card-footer bg-white border-top d-flex justify-content-end">
                                <a href="{{ route('productos.index') }}" class="btn btn-default btn-flat font-weight-bold mr-2 px-4 shadow-sm">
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('customFile');
    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : 'Seleccionar archivo de imagen...';
            const nextSibling = e.target.nextElementSibling;
            nextSibling.innerText = fileName;
        });
    }
});
</script>
@endsection