<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Proveedor>
 */
class ProveedorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
  public function definition(): array
{
    return [
        'nombre'        => fake()->company(),
        'direccion'     => fake()->address(),
        'telefono'      => fake()->phoneNumber(),
        'email'         => fake()->unique()->companyEmail(),
        'estado'        => fake()->randomElement(['activo', 'inactivo']),
        'registradopor' => fake()->name(),
    ];
}
}
