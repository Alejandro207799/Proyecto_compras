<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DetalleFacturaController extends Controller {

    public function index() {
        // Consultamos la tabla 'detalle_facturas' tal como aparece en tu phpMyAdmin
        $detalles = DB::table('detalle_facturas')->get();
        return view('detalle_facturas.index', compact('detalles'));
    }

    public function destroy($id) {
        // Eliminación directa por ID usando Query Builder
        DB::table('detalle_facturas')->where('id', $id)->delete();
        
        return back()->with('success', 'Línea de factura eliminada correctamente');
    }
}