<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductoController extends Controller
{
    /**
     * Muestra la lista de productos
     */
    public function index()
    {
        $productos = DB::table('productos')->get();
        return view('productos.index', compact('productos'));
    }

    /**
     * Carga el formulario para añadir un nuevo producto
     */
    public function create()
    {
        // CORRECCIÓN CRÍTICA: Se eliminaron las consultas a las tablas 'categoria' y 'marca'
        // para evitar el error "Base table or view not found" ya que no existen en tu phpMyAdmin.
        return view('productos.create');
    }

    /**
     * Almacena el nuevo componente en la base de datos
     */
    public function store(Request $request)
    {
        // Validación estricta basada solo en tus campos reales de phpMyAdmin
        $request->validate([
            'nombre'        => 'required|string|max:255',
            'precio_venta'  => 'required|numeric|min:0',
            'precio_compra' => 'required|numeric|min:0',
            'descripcion'   => 'required|string',
            'stock'         => 'required|integer|min:0',
            'stockMaximo'   => 'required|integer|min:0',
            'imagen'        => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', 
        ]);

        try {
            $nombreImagen = null;

            if ($request->hasFile('imagen')) {
                $file = $request->file('imagen');
                $nombreImagen = time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/productos'), $nombreImagen);
                // Guardamos la ruta relativa estructurada
                $nombreImagen = 'uploads/productos/' . $nombreImagen;
            } else {
                // Imagen por defecto en caso de no subir archivo
                $nombreImagen = 'https://via.placeholder.com/640x480.png/00ccaa';
            }

            // Inserción limpia sin inventar ninguna columna inexistente
            DB::table('productos')->insert([
                'nombre'        => $request->nombre,
                'precio_venta'  => $request->precio_venta,
                'precio_compra' => $request->precio_compra,
                'descripcion'   => $request->descripcion,
                'stock'         => $request->stock,
                'stockMaximo'   => $request->stockMaximo,
                'imagen'        => $nombreImagen,
            ]);

            return redirect()->route('productos.index')->with('success', '¡Producto indexado con éxito!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'ERROR DE BASE DE DATOS: ' . $e->getMessage());
        }
    }

    /**
     * NUEVO MÉTODO: Carga la vista de edición con el producto seleccionado
     */
    public function edit($id)
    {
        // Buscamos el producto usando estrictamente su ID real en la tabla
        $producto = DB::table('productos')->where('id', $id)->first();

        // Si no existe, evitamos que rompa y regresamos con alerta
        if (!$producto) {
            return redirect()->route('productos.index')->with('error', 'El producto a editar no fue localizado.');
        }

        return view('productos.edit', compact('producto'));
    }

    /**
     * NUEVO MÉTODO: Procesa la actualización del producto modificado
     */
    public function update(Request $request, $id)
    {
        // Validamos únicamente los datos que manejas en tu formulario de "edit"
        $request->validate([
            'nombre'       => 'required|string|max:255',
            'stock'        => 'required|integer|min:0',
            'precio_venta' => 'required|numeric|min:0',
            'descripcion'  => 'nullable|string',
            'imagen'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        try {
            // Buscamos si el producto existe antes de alterar algo
            $producto = DB::table('productos')->where('id', $id)->first();
            if (!$producto) {
                return redirect()->route('productos.index')->with('error', 'El producto no existe.');
            }

            // Mantenemos la imagen actual por defecto
            $nombreImagen = $producto->imagen;

            // Si el usuario subió una nueva miniatura, la procesamos
            if ($request->hasFile('imagen')) {
                $file = $request->file('imagen');
                $nombreImagen = time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/productos'), $nombreImagen);
                $nombreImagen = 'uploads/productos/' . $nombreImagen;
            }

            // Ejecutamos la actualización limpia mediante Query Builder
            DB::table('productos')->where('id', $id)->update([
                'nombre'       => $request->nombre,
                'stock'        => $request->stock,
                'precio_venta' => $request->precio_venta,
                'descripcion'  => $request->descripcion,
                'imagen'       => $nombreImagen,
            ]);

            return redirect()->route('productos.index')->with('success', '¡Ficha de producto actualizada correctamente!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'ERROR AL ACTUALIZAR: ' . $e->getMessage());
        }
    }

    /**
     * Genera y descarga el archivo PDF directamente en la computadora
     */
    public function generarPdf($id)
    {
        // Buscamos el producto usando estrictamente su ID real de phpMyAdmin
        $producto = DB::table('productos')->where('id', $id)->first();

        // Si el registro no existe, evita que se rompa el sistema y vuelve atrás
        if (!$producto) {
            return back()->with('error', 'El producto solicitado no existe en el sistema.');
        }

        // Cargamos la vista 'productos.pdf' usando la librería DomPDF instalada
        $pdf = Pdf::loadView('productos.pdf', compact('producto'));
        
        // Forzamos la descarga automática del archivo físico .pdf
        return $pdf->download('Ficha-Tecnica-Producto-' . $producto->id . '.pdf');
    }
}