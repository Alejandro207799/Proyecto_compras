<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// Importamos los modelos y la fachada DB
use App\Models\Producto;
use App\Models\Proveedor;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * IMPORTANTE: En Laravel 11 y 12, si quieres proteger el controlador,
     * es mejor hacerlo en las Rutas (web.php). 
     * Por ahora, eliminaremos el constructor con error para que el sistema funcione.
     */

    public function index()
    {
        // 1. Azul: Proveedores
        $totalProveedores = Proveedor::count();

        // 2. Verde: Productos
        $totalProductos = Producto::count();

        // 3. Amarillo: Facturas
        $totalFacturas = DB::table('facturas')->count();

        // 4. Rojo: Pagos Pendientes
        $pagosPendientes = DB::table('pagos')
            ->whereRaw('LOWER(estado) != ?', ['completado'])
            ->count();

        return view('home', compact(
            'totalProveedores', 
            'totalProductos', 
            'totalFacturas', 
            'pagosPendientes'
        ));
    }
}