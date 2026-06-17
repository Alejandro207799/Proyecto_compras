<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DetallePagoController extends Controller
{
    public function index()
    {
        // Traemos todos los pagos de la tabla real en phpMyAdmin
        $detalles = DB::table('pagos')->get();
        
        return view('detalles_pago.index', compact('detalles'));
    }

    /**
     * CAMBIO DE ESTADO: Optimizado para ser instantáneo (AJAX)
     */
    public function cambiarEstado($id)
    {
        // Buscamos el registro en la tabla 'pagos'
        $detalle = DB::table('pagos')->where('id', $id)->first();
        
        if ($detalle) {
            // Intercambiamos el estado: de Completado a Pendiente y viceversa
            // Usamos strtolower para evitar problemas con mayúsculas/minúsculas
            $nuevoEstado = (strtolower($detalle->estado) == 'completado') ? 'Pendiente' : 'Completado';
            
            DB::table('pagos')->where('id', $id)->update(['estado' => $nuevoEstado]);

            // SI LA PETICIÓN ES AJAX (Desde nuestro script rápido)
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'nuevoEstado' => $nuevoEstado
                ]);
            }
        }

        // Si no es AJAX, recarga normalmente como respaldo
        return back()->with('success', 'Estado actualizado');
    }

    /**
     * ELIMINAR: Borra el registro de la tabla pagos
     */
    public function destroy($id)
    {
        DB::table('pagos')->where('id', $id)->delete();
        return back()->with('success', 'Registro eliminado');
    }
}