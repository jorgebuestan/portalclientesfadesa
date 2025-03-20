<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $users = User::factory()->createMany([
            [
                'name' => 'Administrador',
                'lastname' => 'Fadesa',
                'username' => 'administrador',
                'email' => 'admin@fadesa.com',
            ],
        ]);
        foreach ($users as $user) {
            $user->assignRole('super-admin');
        }
    }
}
