<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AccesorioFactory extends Factory
{
    public function definition(): array
    {
        static $accesorios = [

            'Casco',
            'Guantes',
            'Alarma',
            'Maletero',
            'Parabrisas',
            'Sliders',
            'Escape Deportivo',
            'Portacelular',
            'Candado',
            'Defensas'

        ];

        return [

            'nombre' => array_shift($accesorios),

            'precio' => fake()->numberBetween(300,6000)

        ];
    }
}