<?php

namespace Src\Appointment\Infrastructure\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Appointment\Infrastructure\Eloquent\Models\Platform\PlatformWeeklySchedule;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class PlatformWeeklyScheduleFactory extends Factory
{
    protected $model = PlatformWeeklySchedule::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'day_of_week' => $this->faker->numberBetween(1, 5), // lunes a viernes
            'start_time' => '08:00:00',
            'end_time' => '12:00:00',
        ];
    }
}
