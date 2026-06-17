<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Proveedor;
use App\Models\Producto;
use App\Models\Factura;
use App\Models\DetalleFactura;
use App\Models\MetodoPago;
use App\Models\Pago;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Crear 3 métodos de pago
        $metodos = MetodoPago::factory()->count(3)->create();

        // Crear 20 productos
        $productos = Producto::factory()->count(20)->create();

        // Crear 10 proveedores
        $proveedores = Proveedor::factory()->count(10)->create();

        // Por cada proveedor, crear facturas con detalles y pagos
        $proveedores->each(function ($proveedor) use ($productos, $metodos) {

            // Cada proveedor tendrá entre 1 y 3 facturas
            Factura::factory()->count(rand(1, 3))->create([
                'proveedor_id' => $proveedor->id,
            ])->each(function ($factura) use ($productos, $metodos) {

                // Por cada factura, agregar entre 1 y 5 detalles
                $totalFactura = 0;

                for ($i = 0; $i < rand(1, 5); $i++) {
                    $producto = $productos->random();
                    $cantidad = rand(1, 3);
                    $subtotal = $producto->precio_compra * $cantidad;

                    DetalleFactura::create([
                        'factura_id'      => $factura->id,
                        'producto_id'     => $producto->id,
                        'cantidad'        => $cantidad,
                        'precio_unitario' => $producto->precio_compra,
                        'subtotal'        => $subtotal,
                        'registradopor'   => 'seeder', // ← agregado
                    ]);

                    $totalFactura += $subtotal;
                }

                // Actualizar total de la factura
                $factura->total = $totalFactura;
                $factura->save();

                // Crear entre 1 y 2 pagos por factura
                $pagos = rand(1, 2);
                $saldo = $totalFactura;

                for ($j = 0; $j < $pagos; $j++) {
                    $monto = ($j == $pagos - 1) ? $saldo : rand(50, $saldo);
                    $saldo -= $monto;

                    Pago::create([
                        'factura_id'    => $factura->id,
                        'fechapago'     => now()->subDays(rand(0, 30)),
                        'monto'         => $monto,
                        'metodopago_id' => $metodos->random()->id,
                        'estado'        => 'completado',
                        'registradopor' => 'seeder',
                    ]);
                }

                // Guardar saldo pendiente
                $factura->saldopendiente = $saldo;
                $factura->save();
            });
        });
    }
}