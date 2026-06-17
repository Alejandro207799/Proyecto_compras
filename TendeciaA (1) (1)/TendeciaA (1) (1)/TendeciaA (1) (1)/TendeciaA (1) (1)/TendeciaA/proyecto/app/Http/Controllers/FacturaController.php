<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class FacturaController extends Controller
{
    public function index()
    {
        // Listado general directo desde phpMyAdmin
        $facturas = DB::table('facturas')->get(); 
        return view('facturas.index', compact('facturas'));
    }

    /**
     * Muestra la vista aislada cyberpunk a pantalla completa sin menús.
     * * 🛠️ SE MANTIENE EL CAMBIO DE PROVEEDORES:
     * Alimenta el menú desplegable neón con la lista de proveedores del sistema.
     */
    public function create()
    {
        $proveedores = DB::table('proveedores')->get();
        return view('facturas.create', compact('proveedores'));
    }

    /**
     * Guarda la factura directo en phpMyAdmin mapeando las columnas reales.
     * * 🛠️ CAMBIO REALIZADO AQUÍ PARA LA FECHA Y HORA:
     * Antes se recibía '$request->fecha' que solo enviaba año-mes-día (YYYY-MM-DD).
     * Ahora, en la validación se permite 'string' porque el formulario enviará 
     * el formato completo con hora 'YYYY-MM-DDTHH:MM' (o con segundos vía JS).
     * En la inserción, concatenamos los segundos actuales '(:ss)' si es necesario o 
     * dejamos que la base de datos reciba el string completo adaptado para DATETIME.
     */
    public function store(Request $request)
    {
        // Se modificó la regla de 'date' a 'required|string' para soportar el formato completo con hora sin rebotes
        $request->validate([
            'fecha'          => 'required|string', 
            'total'          => 'required|numeric|min:0',
            'proveedor_id'   => 'required|integer',
            'tipopago'       => 'required|string|max:100',
            'saldopendiente' => 'required|numeric|min:0',
        ]);

        try {
            // Captura el operario del sistema para la columna obligatoria registradopor
            $usuarioLogueado = Auth::user() ? Auth::user()->name : 'Alejandro Sepulveda';

            // Inserción directa mapeando las columnas de la captura de phpMyAdmin
            DB::table('facturas')->insert([
                // 🛠️ AJUSTE: Convierte el valor de fecha y hora recibido a un formato limpio compatible con la BD
                'fecha'          => date('Y-m-d H:i:s', strtotime($request->fecha)),
                'total'          => $request->total,
                'proveedor_id'   => $request->proveedor_id,
                'tipopago'       => $request->tipopago,
                'saldopendiente' => $request->saldopendiente,
                'estado'         => 'pendiente', 
                'registradopor'  => $usuarioLogueado, 
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            return redirect()->route('facturas.index')->with('success', '¡SISTEMA ACTUALIZADO: Factura registrada con éxito!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'FALLO EN EL REGISTRO: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $factura = DB::table('facturas')->where('id', intval($id))->first();

        if (!$factura) {
            return redirect()->route('facturas.index')->with('error', 'La factura solicitada no existe en el sistema.');
        }

        $proveedores = DB::table('proveedores')->get();
        return view('facturas.edit', compact('factura', 'proveedores'));
    }

    /**
     * Procesa y blinda la actualización de la factura en la BD.
     * * 🛠️ CAMBIO REALIZADO AQUÍ PARA LA FECHA Y HORA:
     * Al igual que en el store, se adaptó la validación y el formateo de la fecha 
     * con 'date("Y-m-d H:i:s", strtotime(...))' para asegurar que si se edita, 
     * no se pierda el registro de la hora en phpMyAdmin.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'fecha'          => 'required|string', // Cambiado a string para capturar la estampa de tiempo completa
            'total'          => 'required|numeric|min:0',
            'proveedor_id'   => 'required|integer',
            'tipopago'       => 'required|string|max:100',
            'saldopendiente' => 'required|numeric|min:0',
        ]);

        try {
            $usuarioLogueado = Auth::user() ? Auth::user()->name : 'Alejandro Sepulveda';

            DB::table('facturas')
                ->where('id', intval($id))
                ->update([
                    // 🛠️ AJUSTE: Formateo de fecha y hora completa en la actualización
                    'fecha'          => date('Y-m-d H:i:s', strtotime($request->fecha)),
                    'total'          => $request->total,
                    'proveedor_id'   => $request->proveedor_id,
                    'tipopago'       => $request->tipopago,
                    'saldopendiente' => $request->saldopendiente,
                    'registradopor'  => $usuarioLogueado, 
                    'updated_at'     => now()
                ]);

            return redirect()->route('facturas.index')->with('success', '¡SISTEMA ACTUALIZADO: Los cambios en la factura se aplicaron correctamente!');
            
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'FALLO AL ACTUALIZAR FACTURA: ' . $e->getMessage());
        }
    }

    public function cambiarEstado($id)
    {
        try {
            $factura = DB::table('facturas')->where('id', $id)->first();
            
            if (!$factura) {
                return back()->with('error', 'Factura no encontrada.');
            }

            $nuevoEstado = (strtolower($factura->estado) == 'pagada') ? 'pendiente' : 'pagada';

            DB::table('facturas')
                ->where('id', $id)
                ->update([
                    'estado' => $nuevoEstado,
                    'updated_at' => now()
                ]);

            return back()->with('success', '¡Estado de la factura actualizado correctamente!');

        } catch (\Exception $e) {
            return back()->withError('Error al cambiar estado: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::table('facturas')->where('id', $id)->delete();
            return redirect()->route('facturas.index')->with('success', 'Factura eliminada correctamente');
        } catch (\Exception $e) {
            return redirect()->route('facturas.index')->with('error', 'No se puede eliminar la factura: existen registros dependientes.');
        }
    }

    public function descargarPDF($id)
    {
        try {
            $factura = DB::table('facturas')->where('id', intval($id))->first();

            if (!$factura) {
                return back()->with('error', 'Error del Sistema: No se encontró la Factura ID #' . $id . ' en phpMyAdmin.');
            }

            $detalles = DB::table('detalle_facturas')->where('factura_id', $factura->id)->get();
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('facturas.pdf', compact('factura', 'detalles'));
            return $pdf->download('Factura_REF_' . $factura->id . '.pdf');

        } catch (\Exception $e) {
            return back()->with('error', 'Fallo técnico inesperado: ' . $e->getMessage());
        }
    }
}