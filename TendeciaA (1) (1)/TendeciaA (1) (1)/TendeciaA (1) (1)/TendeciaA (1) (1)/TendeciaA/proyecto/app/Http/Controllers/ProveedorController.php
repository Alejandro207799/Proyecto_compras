<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf; // 👉 IMPORTANTE: Asegúrate de tener DomPDF instalado

class ProveedorController extends Controller
{
    public function index()
    {
        $proveedores = DB::table('proveedores')->get(); 
        return view('proveedores.index', compact('proveedores'));
    }

    /**
     * Muestra la vista aislada cyberpunk a pantalla completa sin menús.
     */
    public function create()
    {
        return view('proveedores.create');
    }

    /**
     * Procesa y almacena el registro directamente en phpMyAdmin.
     */
    public function store(Request $request)
    {
        // Validamos de forma estricta los campos de la tabla
        $request->validate([
            'nombre' => 'required|string|max:255',
            'direccion' => 'required|string|max:255', // Requerido por tu BD
            'telefono' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
        ]);

        try {
            // Captura el nombre del usuario o asigna el de respaldo
            $usuarioLogueado = Auth::user() ? Auth::user()->name : 'Admin Sistema';

            // Inserción limpia directo a las columnas de phpMyAdmin
            DB::table('proveedores')->insert([
                'nombre' => $request->nombre,
                'direccion' => $request->direccion,
                'telefono' => $request->telefono,
                'email' => $request->email,
                'estado' => 'activo', 
                'registradopor' => $usuarioLogueado,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Al tener éxito, te devuelve al listado general
            return redirect()->route('proveedores.index')->with('success', '¡SISTEMA ACTUALIZADO: Proveedor registrado con éxito!');
        } catch (\Exception $e) {
            // Si algo falla, regresa a la pantalla aislada mostrando el error exacto
            return back()->withInput()->with('error', 'FALLO EN EL REGISTRO: ' . $e->getMessage());
        }
    }

    /**
     * Modificado para responder nativamente tanto a peticiones AJAX como normales
     */
    public function cambiarEstado($id)
    {
        try {
            $proveedor = DB::table('proveedores')->where('id', $id)->first();
            
            if (!$proveedor) {
                if (request()->ajax()) {
                    return response()->json(['success' => false, 'message' => 'Proveedor no encontrado.'], 404);
                }
                return back()->with('error', 'Proveedor no encontrado.');
            }

            $nuevoEstado = (strtolower($proveedor->estado) == 'activo') ? 'inactivo' : 'activo';

            DB::table('proveedores')
                ->where('id', $id)
                ->update([
                    'estado' => $nuevoEstado,
                    'updated_at' => now()
                ]);

            // 👉 RESPUESTA PARA TU BOTÓN AJAX EN EL INDEX
            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'nuevoEstado' => $nuevoEstado
                ]);
            }

            return back()->with('success', '¡Estado del proveedor actualizado!');
        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return back()->with('error', 'Error al cambiar estado: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $proveedor = DB::table('proveedores')->where('id', $id)->first();
        
        if (!$proveedor) {
            return redirect()->route('proveedores.index')->with('error', 'Proveedor no encontrado.');
        }

        return view('proveedores.edit', compact('proveedor'));
    }

    /**
     * 👉 MÉTODO OPTIMIZADO: Procesa los cambios con validación de datos reales.
     */
    public function update(Request $request, $id)
    {
        // Validamos rigurosamente para que phpMyAdmin reciba datos limpios
        $request->validate([
            'nombre'    => 'required|string|max:255',
            'direccion' => 'required|string|max:255',
            'telefono'  => 'nullable|string|max:50',
            'email'     => 'nullable|email|max:255',
        ]);

        try {
            $usuarioLogueado = Auth::user() ? Auth::user()->name : 'Admin Sistema';

            DB::table('proveedores')
                ->where('id', $id)
                ->update([
                    'nombre'        => $request->nombre,
                    'direccion'     => $request->direccion,
                    'telefono'      => $request->telefono,
                    'email'         => $request->email,
                    'registradopor' => $usuarioLogueado, // Mantenemos el auditor actualizado
                    'updated_at'    => now()
                ]);

            return redirect()->route('proveedores.index')->with('success', '¡PROVEEDOR ACTUALIZADO: Cambios guardados en el sistema!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Error al actualizar: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::table('proveedores')->where('id', $id)->delete();
            return redirect()->route('proveedores.index')->with('success', 'Proveedor eliminado correctamente');
        } catch (\Exception $e) {
            return redirect()->route('proveedores.index')->with('error', 'No se puede eliminar: registro asociado.');
        }
    }

    /**
     * 👉 Generación de la Ficha del Proveedor en PDF
     */
    public function generarPdf($id)
    {
        // Consultamos el proveedor directo con query builder
        $proveedor = DB::table('proveedores')->where('id', $id)->first();

        if (!$proveedor) {
            return redirect()->route('proveedores.index')->with('error', 'Proveedor no encontrado.');
        }

        // Cargamos la vista limpia exclusiva para el layout del PDF
        $pdf = Pdf::loadView('proveedores.pdf', compact('proveedor'));

        // Forzamos la descarga del documento formateando el nombre
        return $pdf->download('Ficha_Proveedor_' . Str::slug($proveedor->nombre) . '.pdf');
    }
}