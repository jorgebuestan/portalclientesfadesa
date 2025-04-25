<?php

namespace Src\Appointment\Infrastructure\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Src\Appointment\Infrastructure\Eloquent\Models\City;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //City::factory(2)->create();
        $ciudades = [
            ['name' => 'Guayaquil', 'status' => 'activo'],
            ['name' => 'Quito', 'status' => 'inactivo'],
            ['name' => 'Manta', 'status' => 'activo'],
            ['name' => 'Bogota', 'status' => 'activo'],
            ['name' => 'Lima', 'status' => 'inactivo'],
        ];

        City::factory()->createMany($ciudades);
    }
}
