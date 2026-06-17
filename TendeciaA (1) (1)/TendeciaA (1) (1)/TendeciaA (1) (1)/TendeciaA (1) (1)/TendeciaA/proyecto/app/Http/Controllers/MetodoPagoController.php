<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth; // Importamos Auth para capturar el usuario logueado
use Barryvdh\DomPDF\Facade\Pdf; // Importamos la fachada de DomPDF para el reporte

class MetodoPagoController extends Controller
{
    public function index()
    {
        $metodos = DB::table('metodopagos')->get();
        return view('metodos_pago.index', compact('metodos'));
    }

    /**
     * Muestra el formulario con el diseño futurista para agregar un método.
     */
    public function create()
    {
        return view('metodos_pago.create');
    }

    /**
     * Procesa y almacena el nuevo método de pago en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'descripcion' => 'nullable'
        ]);

        try {
            // Capturamos el nombre del usuario autenticado o ponemos uno por defecto si no hay sesión
            $usuarioLogueado = Auth::user() ? Auth::user()->name : 'Admin Sistema';

            DB::table('metodopagos')->insert([
                'nombre' => $request->nombre,
                'descripcion' => $request->descripcion,
                'estado' => 'activo', // Tu BD usa texto ('activo') en lugar de números
                'registradopor' => $usuarioLogueado, // Campo obligatorio detectado en phpMyAdmin
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->route('metodos_pago.index')->with('success', '¡SISTEMA ACTUALIZADO: Nuevo método registrado!');
        } catch (\Exception $e) {
            // Si hay un error, te regresará mostrando exactamente qué falló en la alerta roja de la vista
            return back()->with('error', 'FALLO EN EL REGISTRO: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $metodo = DB::table('metodopagos')->where('id', $id)->first();

        if (!$metodo) {
            return redirect()->route('metodos_pago.index')->with('error', 'Método no encontrado.');
        }

        $pagos = DB::table('pagos')
            ->where('metodopago_id', $id) 
            ->get();

        return view('metodos_pago.show', compact('metodo', 'pagos'));
    }

    /**
     * CORRECCIÓN: Cambiar estado rápido adaptado a peticiones AJAX (Retorna JSON)
     */
    public function cambiarEstado($id)
    {
        try {
            $metodo = DB::table('metodopagos')->where('id', $id)->first();
            
            if (!$metodo) {
                return response()->json(['error' => 'Método de pago no encontrado.'], 404);
            }

            // Cambiamos el estado dependiendo del texto actual
            $nuevoEstado = ($metodo->estado == 'activo') ? 'inactivo' : 'activo';

            DB::table('metodopagos')
                ->where('id', $id)
                ->update([
                    'estado' => $nuevoEstado,
                    'updated_at' => now()
                ]);

            // Retornamos JSON para que el Javascript de tu index.blade.php lo procese sin recargar
            return response()->json([
                'success' => true,
                'nuevoEstado' => $nuevoEstado
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Error en servidor: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Carga los datos del método de pago en la vista de edición.
     */
    public function edit($id)
    {
        $metodo = DB::table('metodopagos')->where('id', $id)->first();

        if (!$metodo) {
            return redirect()->route('metodos_pago.index')->with('error', 'El método de pago solicitado no existe.');
        }

        return view('metodos_pago.edit', compact('metodo'));
    }

    /**
     * Procesa la actualización de los datos con validaciones estrictas.
     */
    public function update(Request $request, $id)
    {
        // Validación rigurosa para blindar la base de datos
        $request->validate([
            'nombre'      => 'required|string|max:255',
            'descripcion' => 'required|string',
        ]);

        try {
            // Mantenemos la auditoría al día capturando quién modificó el registro
            $usuarioLogueado = Auth::user() ? Auth::user()->name : 'Admin Sistema';

            DB::table('metodopagos')
                ->where('id', $id)
                ->update([
                    'nombre'        => $request->nombre,
                    'descripcion'   => $request->descripcion,
                    'registradopor' => $usuarioLogueado, 
                    'updated_at'    => now()
                ]);

            return redirect()->route('metodos_pago.index')->with('success', '¡MÉTODO ACTUALIZADO: Cambios aplicados con éxito en el sistema!');
            
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'FALLO AL ACTUALIZAR EL REGISTRO: ' . $e->getMessage());
        }
    }

    /**
     * 👉 NUEVO MÉTODO: Genera y descarga el reporte PDF físico del método de pago
     */
    public function generarPdf($id)
    {
        // Buscamos usando la tabla exacta 'metodopagos' de tu base de datos
        $metodo = DB::table('metodopagos')->where('id', $id)->first();

        if (!$metodo) {
            return back()->with('error', 'El método de pago solicitado no existe en el sistema.');
        }

        // Cargamos la vista limpia mapeando la variable 'metodo'
        $pdf = Pdf::loadView('metodos_pago.pdf', compact('metodo'));
        
        // Ejecuta la descarga directa instantánea con extensión .pdf
        return $pdf->download('Reporte-Metodo-Pago-' . $metodo->id . '.pdf');
    }

    public function destroy($id)
    {
        try {
            DB::transaction(function () use ($id) {
                DB::table('pagos')->where('metodopago_id', $id)->delete();
                DB::table('metodopagos')->where('id', $id)->delete();
            });

            return back()->with('success', '¡Eliminado correctamente!');

        } catch (\Exception $e) {
            return back()->with('error', 'Error al eliminar: ' . $e->getMessage());
        }
    }
}