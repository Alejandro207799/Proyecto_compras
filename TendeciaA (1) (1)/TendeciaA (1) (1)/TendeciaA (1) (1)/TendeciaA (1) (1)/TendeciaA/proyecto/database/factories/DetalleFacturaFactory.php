<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DetalleFactura>
 */
class DetalleFacturaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
   public function definition(): array
{
    return [
        'factura_id'      => \App\Models\Factura::inRandomOrder()->first()->id,
        'producto_id'     => \App\Models\Producto::inRandomOrder()->first()->id,
        'cantidad'        => fake()->numberBetween(1, 20),
        'precio_unitario' => fake()->randomFloat(2, 10, 500),
        'subtotal'        => fake()->randomFloat(2, 10, 5000),
    ];
}
}
