<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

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
            [
                'name' => 'Jorge',
                'lastname' => 'Buestan',
                'username' => 'jbuestan',
                'email' => 'jorge.buestan.v@gmail.com',
                'password' => Hash::make('password'),
            ], 
            [
                'name' => 'Ivonne Juliette',
                'lastname' => 'Pazmiño Piedra',
                'username' => 'ipazmino',
                'email' => 'ipazmino@fadesa.com',
                'password' => Hash::make('admin123'),
            ],
            [
                'name' => 'María José',
                'lastname' => 'Campuzano',
                'username' => 'mjcampuzano',
                'email' => 'mjcampuzano@fadesa.com',
                'password' => Hash::make('admin123'),
            ],

        ]);
        foreach ($users as $user) {
            $user->assignRole('super-admin');
        }
        $clientes = User::factory()->createMany([
            [
                'name' => 'Jorge 2',
                'lastname' => 'Buestan',
                'username' => 'jbuestan2',
                'email' => 'joros83@gmail.com',
                'password' => Hash::make('admin123'),
            ],
            [
                'name' => 'fguerra',
                'lastname' => 'fguerra',
                'username' => 'fguerra',
                'email' => 'fguerra@fadesa.com',
                'password' => Hash::make('cliente123'),
            ],

        ]);
        foreach ($clientes as $cliente) {
            $cliente->assignRole('cliente');
        } 

        $logisticas = User::factory()->createMany([
            [
                'name' => 'Logistica',
                'lastname' => 'Fadesa',
                'username' => 'logistica',
                'email' => 'jbuestan@est.ecotec.edu.ec',
                'password' => Hash::make('logistica123'),
            ] 
        ]);

        foreach ($logisticas as $logistica) {
            // Limpia y vuelve a asignar el rol para asegurar que herede los permisos actuales del rol
            $logistica->syncRoles([]);
            $logistica->assignRole('logistica');
        }

    }
}
