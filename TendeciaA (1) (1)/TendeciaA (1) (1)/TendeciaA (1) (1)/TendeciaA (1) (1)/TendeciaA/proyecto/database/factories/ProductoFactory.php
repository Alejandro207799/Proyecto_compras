<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre'        => fake()->word(),
            'precio_compra' => fake()->randomFloat(2, 10, 500),
            'precio_venta'  => fake()->randomFloat(2, 20, 1000),
            'descripcion'   => fake()->sentence(),
            'stock'         => fake()->numberBetween(1, 100),
            'stockMaximo'   => fake()->numberBetween(100, 500),
            'imagen'        => fake()->imageUrl(),
            'estado'        => fake()->randomElement(['activo', 'inactivo']),
            'registradopor' => fake()->name(),
        ];
    }
}