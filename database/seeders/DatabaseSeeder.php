<?php

namespace Database\Seeders;

use App\Models\Marca;
use App\Models\Moto;
use App\Models\Accesorio;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Marca::factory(6)->create();

        Moto::factory(20)->create();

        Accesorio::factory(10)->create();


        $motos = Moto::all();


        foreach ($motos as $moto) {

            $moto->accesorios()->attach(
                Accesorio::inRandomOrder()
                    ->take(3)
                    ->pluck('id')
            );

        }
    }
}