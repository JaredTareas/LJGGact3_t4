<?php

namespace Database\Factories;

use App\Models\Marca;
use Illuminate\Database\Eloquent\Factories\Factory;

class MotoFactory extends Factory
{
    public function definition(): array
    {
        $marca = Marca::inRandomOrder()->first();

        $motos = [

            'Bajaj' => [
                ['modelo' => 'NS125', 'cc' => 125, 'min' => 38000, 'max' => 45000],
                ['modelo' => 'NS160', 'cc' => 160, 'min' => 52000, 'max' => 60000],
                ['modelo' => 'NS200', 'cc' => 200, 'min' => 65000, 'max' => 75000],
                ['modelo' => 'Dominar 250', 'cc' => 250, 'min' => 90000, 'max' => 105000],
                ['modelo' => 'Dominar 400', 'cc' => 400, 'min' => 120000, 'max' => 140000],
            ],

            'Honda' => [
                ['modelo' => 'CB190R', 'cc' => 190, 'min' => 70000, 'max' => 85000],
                ['modelo' => 'CB300R', 'cc' => 300, 'min' => 95000, 'max' => 115000],
                ['modelo' => 'XR150L', 'cc' => 150, 'min' => 55000, 'max' => 65000],
            ],

            'Yamaha' => [
                ['modelo' => 'R15', 'cc' => 155, 'min' => 85000, 'max' => 98000],
                ['modelo' => 'MT03', 'cc' => 321, 'min' => 110000, 'max' => 130000],
                ['modelo' => 'FZ25', 'cc' => 250, 'min' => 75000, 'max' => 90000],
            ],

            'Suzuki' => [
                ['modelo' => 'Gixxer 150', 'cc' => 150, 'min' => 60000, 'max' => 70000],
                ['modelo' => 'Gixxer SF', 'cc' => 250, 'min' => 90000, 'max' => 105000],
            ],

            'Kawasaki' => [
                ['modelo' => 'Ninja 400', 'cc' => 399, 'min' => 150000, 'max' => 175000],
                ['modelo' => 'Z400', 'cc' => 399, 'min' => 145000, 'max' => 165000],
            ],

            'BMW' => [
                ['modelo' => 'G310R', 'cc' => 313, 'min' => 145000, 'max' => 170000],
                ['modelo' => 'G310GS', 'cc' => 313, 'min' => 165000, 'max' => 185000],
            ]

        ];

        $moto = fake()->randomElement($motos[$marca->nombre]);

        return [
            'modelo' => $moto['modelo'],
            'cilindraje' => $moto['cc'],
            'precio' => fake()->numberBetween($moto['min'], $moto['max']),
            'marca_id' => $marca->id,
        ];
    }
}