<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Livewire\Attributes\Title;
use Src\Appointment\Infrastructure\Database\Seeders\PlatformSeeder;

class AppointmentDatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(PlatformSeeder::class);
    }
}
