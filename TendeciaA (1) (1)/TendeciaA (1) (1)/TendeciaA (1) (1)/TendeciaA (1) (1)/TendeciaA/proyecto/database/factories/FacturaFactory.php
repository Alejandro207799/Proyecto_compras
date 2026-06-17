<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Factura>
 */
class FacturaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    return [
        'fecha'          => fake()->date(),
        'proveedor_id'   => \App\Models\Proveedor::inRandomOrder()->first()->id,
        'tipopago'       => fake()->randomElement(['contado', 'credito']),
        'saldopendiente' => fake()->randomFloat(2, 0, 500),
        'total'          => fake()->randomFloat(2, 50, 5000),
        'estado'         => fake()->randomElement(['pagada', 'pendiente']),
        'registradopor'  => fake()->name(),
    ];
}
}
