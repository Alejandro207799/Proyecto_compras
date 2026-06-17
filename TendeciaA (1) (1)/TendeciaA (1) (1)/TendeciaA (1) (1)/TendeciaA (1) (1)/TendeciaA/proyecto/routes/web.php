<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| IMPORTACIÓN DE CONTROLADORES
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\MetodoPagoController;
use App\Http\Controllers\DetallePagoController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\DetalleFacturaController;

/*
|--------------------------------------------------------------------------
| RUTAS PÚBLICAS
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

/*
|--------------------------------------------------------------------------
| RUTAS PROTEGIDAS POR MIDDLEWARE (AUTH)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Panel Principal
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // --- MÓDULO DE INVENTARIO (PRODUCTOS) ---
    /* Mapeo del recurso principal */
    Route::resource('productos', ProductoController::class);
    
    /* Rutas complementarias del módulo */
    Route::get('productos/{id}/pdf', [ProductoController::class, 'generarPdf'])->name('productos.pdf');
    Route::get('/productos-excel-general', [ProductoController::class, 'exportarExcelGeneral'])->name('productos.excel.general');
    Route::post('/productos/{id}/estado', [ProductoController::class, 'cambiarEstado'])->name('productos.estado');


    // --- MÓDULO DE PROVEEDORES ---
    Route::resource('proveedores', ProveedorController::class);
    Route::get('proveedores/{id}/pdf', [ProveedorController::class, 'generarPdf'])->name('proveedores.pdf');
    Route::post('/proveedores/{id}/estado', [ProveedorController::class, 'cambiarEstado'])->name('proveedores.cambiarEstado');


    // --- MÓDULO DE PAGOS (MÉTODOS DE PAGO) ---
    Route::resource('metodos_pago', MetodoPagoController::class);
    Route::get('/metodos_pago/{id}/pdf', [MetodoPagoController::class, 'generarPdf'])->name('metodos.pdf');
    Route::post('/metodos_pago/{id}/estado', [MetodoPagoController::class, 'cambiarEstado'])->name('metodos_pago.estado');

    // Detalles de Pago
    Route::resource('detalles_pago', DetallePagoController::class);
    Route::post('/detalles_pago/{id}/estado', [DetallePagoController::class, 'cambiarEstado'])->name('detalles_pago.estado');


    // --- MÓDULO DE FACTURACIÓN ---
    Route::resource('facturas', FacturaController::class);
    Route::get('facturas/descargar/{id}', [FacturaController::class, 'descargarPDF'])->name('facturas.pdf');
    Route::post('/facturas/{id}/estado', [FacturaController::class, 'cambiarEstado'])->name('facturas.estado');
    
    Route::resource('detalle_facturas', DetalleFacturaController::class);

}); // Fin del grupo 'auth'