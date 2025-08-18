<?php

namespace Src\Appointment\Infrastructure\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Src\Appointment\Infrastructure\Eloquent\Models\Location;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Location::factory(2)->create();
        $localidades = [
            [
                'name' => 'Fadesa Metales', 
                'city_id' => 1,
                'status' => 'activo'
            ],
            /*[
                'name' => 'Fadesa Plasticos', 
                'city_id' => 1,
                'status' => 'activo'
            ],
            [
                'name' => 'Ecuabarnices', 
                'city_id' => 1,
                'status' => 'activo'
            ],
            [
                'name' => 'Fadesa Quito', 
                'city_id' => 2,
                'status' => 'activo'
            ],*/
            [
                'name' => 'Fadesa Manta', 
                'city_id' => 3,
                'status' => 'activo'
            ],
            /*[
                'name' => 'Fadesa Colombia', 
                'city_id' => 4,
                'status' => 'activo'
            ],
            [
                'name' => 'Fadesa Peru', 
                'city_id' => 5,
                'status' => 'activo'
            ],*/ 
        ];

        Location::factory()->createMany($localidades);
    }
}
