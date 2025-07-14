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
        Role::updateOrCreate(['name' => 'super-admin'], ['type' => 'admin', 'description' => 'Super Administrador']);
        $admin = Role::updateOrCreate(['name' => 'administrador'], ['type' => 'admin', 'description' => 'Administrador']);
        $customer =  Role::updateOrCreate(['name' => 'cliente'], ['type' => 'customer', 'description' => 'Cliente']);
        $logistica = Role::updateOrCreate(['name' => 'logistica'], ['type' => 'logistica', 'description' => 'Logística']);
        Schema::disableForeignKeyConstraints();
        Permission::truncate();
        foreach ($this->permissions as $permission) {
            $permission();
        }
        $admin->syncPermissions(Permission::all()->pluck('id')->toArray());
        //$customer->syncPermissions(Permission::where('type', 'appointment')->pluck('id')->toArray());
        $customer->syncPermissions([
            'appointment.module',
            'appointment.create',
            'appointment.show',
            'appointment.edit',
            'appointment.delete',
            'appointment.me',
        ]);
        $logistica->syncPermissions(['appointment.module', 'appointment.index' ]);
        Schema::enableForeignKeyConstraints();
    }
}