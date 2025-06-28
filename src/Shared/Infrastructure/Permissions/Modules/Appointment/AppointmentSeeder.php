<?php

namespace Src\Shared\Infrastructure\Permissions\Modules\Appointment;

use Spatie\Permission\Models\Permission;
use Src\Shared\Domain\Contracts\Permissions\InvokablePermission;

class AppointmentSeeder implements InvokablePermission
{
    public function __invoke(?int $moduleId = null, ?int $permissionId = null)
    {
        Permission::updateOrCreate(['name' => 'appointment.module'], ['type' => 'appointment', 'description' => 'Modulo de turno']);
        Permission::updateOrCreate(['name' => 'appointment.index'], ['type' => 'appointment', 'description' => 'Lista de turno']);
        Permission::updateOrCreate(['name' => 'appointment.create'], ['type' => 'appointment', 'description' => 'Crear turno']);
        Permission::updateOrCreate(['name' => 'appointment.show'], ['type' => 'appointment', 'description' => 'Ver turno']);
        Permission::updateOrCreate(['name' => 'appointment.edit'], ['type' => 'appointment', 'description' => 'Editar turno']);
        Permission::updateOrCreate(['name' => 'appointment.delete'], ['type' => 'appointment', 'description' => 'Eliminar turno']);
        Permission::updateOrCreate(['name' => 'appointment.me'], ['type' => 'appointment', 'description' => 'Mis turnos']);
    }
}
