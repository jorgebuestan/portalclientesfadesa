<?php

namespace Src\Shared\Infrastructure\Permissions\Modules\Appointment;

use Spatie\Permission\Models\Permission;
use Src\Shared\Domain\Contracts\Permissions\InvokablePermission;

class AppointmentSeeder implements InvokablePermission
{
    public function __invoke(?int $moduleId = null, ?int $permissionId = null)
    {
        Permission::updateOrCreate(['name' => 'appointment.module'], ['type' => 'usuarios', 'description' => 'Modulo de turno']);
        Permission::updateOrCreate(['name' => 'appointment.index'], ['type' => 'usuarios', 'description' => 'Lista de turno']);
        Permission::updateOrCreate(['name' => 'appointment.create'], ['type' => 'usuarios', 'description' => 'Crear turno']);
        Permission::updateOrCreate(['name' => 'appointment.show'], ['type' => 'usuarios', 'description' => 'Ver turno']);
        Permission::updateOrCreate(['name' => 'appointment.edit'], ['type' => 'usuarios', 'description' => 'Editar turno']);
        Permission::updateOrCreate(['name' => 'appointment.delete'], ['type' => 'usuarios', 'description' => 'Eliminar turno']);
        Permission::updateOrCreate(['name' => 'appointment.me'], ['type' => 'usuarios', 'description' => 'Ver mis turnos']);
    }
}