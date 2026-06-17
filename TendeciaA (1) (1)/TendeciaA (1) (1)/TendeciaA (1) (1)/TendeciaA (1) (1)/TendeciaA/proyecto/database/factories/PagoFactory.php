<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pago>
 */
class PagoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
   public function definition(): array
{
    return [
        'factura_id'    => \App\Models\Factura::inRandomOrder()->first()->id,
        'fechapago'     => fake()->date(),
        'monto'         => fake()->randomFloat(2, 10, 1000),
        'metodopago_id' => \App\Models\MetodoPago::inRandomOrder()->first()->id,
        'estado'        => fake()->randomElement(['completado', 'pendiente']),
        'registradopor' => fake()->name(),
    ];
}
}
