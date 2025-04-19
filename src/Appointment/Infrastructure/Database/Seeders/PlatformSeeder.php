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
        Platform::factory(3)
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
            });
    }
}
