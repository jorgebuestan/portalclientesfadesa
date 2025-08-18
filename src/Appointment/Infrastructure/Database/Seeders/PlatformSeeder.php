<?php

namespace Src\Appointment\Infrastructure\Database\Seeders;

use Illuminate\Database\Seeder;
use Src\Appointment\Infrastructure\Eloquent\Models\Platform\Platform;
use Src\Appointment\Infrastructure\Eloquent\Models\Appointment\Appointment;
use Src\Appointment\Infrastructure\Eloquent\Models\Platform\PlatformWeeklySchedule;

class PlatformSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /*Platform::factory(3)
            ->create()
            ->each(function ($platform) {
                // Crear horarios semanales (lunes a viernes, 8-12)
                foreach (range(0, 6) as $day) {
                    PlatformWeeklySchedule::factory()
                        ->create([
                            'platform_id' => $platform->id,
                            'day_of_week' => $day,
                            'start_time' => '08:00:00',
                            'end_time' => '16:30:00',
                        ]);
                }
                // Crear algunas citas aleatorias para hoy y mañana
                foreach ([now(), now()->addDay()] as $date) {
                    Appointment::factory(6)->create([
                        'platform_id' => $platform->id,
                        'date' => $date->toDateString(),
                    ]);
                }
            });*/
        $plataformas = [
            [
                'name' => 'Andén 1 Metales',
                'location_id' => 1,
                'status' => 'activo',
            ],
            [
                'name' => 'Andén 2 Metales',
                'location_id' => 1,
                'status' => 'activo',
            ],
            /*[
                'name' => 'Fadesa Gye 3',
                'location_id' => 1,
                'status' => 'activo',
            ],
            [
                'name' => 'Fadesa Gye 4',
                'location_id' => 1,
                'status' => 'activo',
            ], 
            [
                'name' => 'Fadesa Plasticos 1',
                'location_id' => 2,
                'status' => 'activo',
            ],
            [
                'name' => 'Fadesa Plasticos 2',
                'location_id' => 2,
                'status' => 'activo',
            ],
            [
                'name' => 'Fadesa Plasticos 3',
                'location_id' => 2,
                'status' => 'activo',
            ],
            [
                'name' => 'Fadesa Plasticos 4',
                'location_id' => 2,
                'status' => 'activo',
            ], 
            [
                'name' => 'Ecuabarnices 1',
                'location_id' => 3,
                'status' => 'activo',
            ],
            [
                'name' => 'Ecuabarnices 2',
                'location_id' => 3,
                'status' => 'activo',
            ],
            [
                'name' => 'Ecuabarnices 3',
                'location_id' => 3,
                'status' => 'activo',
            ],
            [
                'name' => 'Ecuabarnices 4',
                'location_id' => 3,
                'status' => 'activo',
            ], 
            [
                'name' => 'Fadesa Quito 1',
                'location_id' => 4,
                'status' => 'activo',
            ],
            [
                'name' => 'Fadesa Quito 2',
                'location_id' => 4,
                'status' => 'activo',
            ],
            [
                'name' => 'Fadesa Quito 3',
                'location_id' => 4,
                'status' => 'activo',
            ],
            [
                'name' => 'Fadesa Quito 4',
                'location_id' => 4,
                'status' => 'activo',
            ], */
            [
                'name' => 'Andén 1 Manta',
                'location_id' => 2,
                'status' => 'activo',
            ],
            [
                'name' => 'Andén 2 Manta',
                'location_id' => 2,
                'status' => 'activo',
            ],
            /*[
                'name' => 'Fadesa Manta 3',
                'location_id' => 5,
                'status' => 'activo',
            ],
            [
                'name' => 'Fadesa Manta 4',
                'location_id' => 5,
                'status' => 'activo',
            ], 
            [
                'name' => 'Fadesa Colombia 1',
                'location_id' => 6,
                'status' => 'activo',
            ],
            [
                'name' => 'Fadesa Colombia 2',
                'location_id' => 6,
                'status' => 'activo',
            ],
            [
                'name' => 'Fadesa Colombia 3',
                'location_id' => 6,
                'status' => 'activo',
            ],
            [
                'name' => 'Fadesa Colombia 4',
                'location_id' => 6,
                'status' => 'activo',
            ], 
            [
                'name' => 'Fadesa Peru 1',
                'location_id' => 7,
                'status' => 'activo',
            ],
            [
                'name' => 'Fadesa Peru 2',
                'location_id' => 7,
                'status' => 'activo',
            ],
            [
                'name' => 'Fadesa Peru 3',
                'location_id' => 7,
                'status' => 'activo',
            ],
            [
                'name' => 'Fadesa Peru 4',
                'location_id' => 7,
                'status' => 'activo',
            ],*/
        ];  

        // Crea las plataformas con datos específicos
        $platforms = Platform::factory()->createMany($plataformas);

        // Agrega horarios y citas por cada plataforma creada
        foreach ($platforms as $platform) {
            // Crear horarios semanales (Lunes a Domingo = 0 a 6)
            foreach (range(0, 6) as $day) {
                PlatformWeeklySchedule::factory()->create([
                    'platform_id' => $platform->id,
                    'day_of_week' => $day,
                    'start_time' => '08:00:00',
                    'end_time' => '16:30:00',
                ]);
            }

            // Crear citas para hoy y mañana
            /*foreach ([now(), now()->addDay()] as $date) {
                Appointment::factory(6)->create([
                    'platform_id' => $platform->id,
                    'date' => $date->toDateString(),
                ]);
            }*/
        }
    }
}
