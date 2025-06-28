<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Src\Shared\Infrastructure\Permissions\Modules\{
    Appointment\AppointmentSeeder,
    Setting\UseCustomerSeeder
};

class PermissionSeeder extends Seeder
{
    public array $permissions = [];
    public function __construct()
    {
        $this->permissions = [
            new UseCustomerSeeder(),
            new AppointmentSeeder(),
        ];
    }
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $superadmin = Role::updateOrCreate(
            ['name' => 'super-admin'],
            ['type' => 'admin', 'description' => 'Super Administrador']
        );

        $admin = Role::updateOrCreate(
            ['name' => 'administrador'],
            ['type' => 'admin', 'description' => 'Administrador']
        );

        $cliente = Role::updateOrCreate(
            ['name' => 'cliente'],
            ['type' => 'customer', 'description' => 'Cliente']
        );

        Schema::disableForeignKeyConstraints();
        Permission::truncate();

        foreach ($this->permissions as $permission) {
            $permission(); // Ejecuta los seeders de módulos
        }

        Schema::enableForeignKeyConstraints();

        // Obtener permisos del módulo appointment
        $appointmentPermissions = Permission::where('name', 'like', 'appointment.%')->get();

        // Asignaciones de permisos
        $superadmin->syncPermissions(Permission::all());           // Todos los permisos
        $admin->syncPermissions(Permission::all());                // Mismos permisos que superadmin
        $cliente->syncPermissions($appointmentPermissions);        // Solo appointment.*
    }

}
