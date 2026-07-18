<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MarcaFactory extends Factory
{
    public function definition(): array
    {
        static $marcas = [
            'Bajaj',
            'Honda',
            'Yamaha',
            'Suzuki',
            'Kawasaki',
            'BMW'
        ];

        return [
            'nombre' => array_shift($marcas)
        ];
    }
}