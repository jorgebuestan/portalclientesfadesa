<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Src\Appointment\Infrastructure\Database\Seeders\CitySeeder;
use Src\Appointment\Infrastructure\Database\Seeders\LocationSeeder;
use Src\Appointment\Infrastructure\Database\Seeders\PlatformSeeder;
use Src\Transportist\Infrastructure\Database\Seeders\TransportistSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $this->call(PermissionSeeder::class);
        $this->call(UserSeeder::class);
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $this->call([
            CitySeeder::class,
        ]);

        $this->call([
            LocationSeeder::class,
        ]); 
        
        $this->call([
            PlatformSeeder::class,
        ]);

        $this->call([
            TransportistSeeder::class,
        ]);
    }
}
