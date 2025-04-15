<?php

namespace Src\Shared\Infrastructure\Permissions\Modules\Setting;

use Spatie\Permission\Models\Permission;
use Src\Shared\Domain\Contracts\Permissions\InvokablePermission;

class UseCustomerSeeder implements InvokablePermission
{
    public function __invoke(?int $moduleId = null, ?int $permissionId = null)
    {
        Permission::updateOrCreate(['name' => 'users.module'], ['type' => 'usuarios', 'description' => 'Modulo de Usuarios']);
        Permission::updateOrCreate(['name' => 'users.index'], ['type' => 'usuarios', 'description' => 'Lista de usuarios']);
        Permission::updateOrCreate(['name' => 'users.create'], ['type' => 'usuarios', 'description' => 'Crear Usuario']);
        Permission::updateOrCreate(['name' => 'users.show'], ['type' => 'usuarios', 'description' => 'Ver Usuario']);
        Permission::updateOrCreate(['name' => 'users.edit'], ['type' => 'usuarios', 'description' => 'Editar Usuario']);
        Permission::updateOrCreate(['name' => 'users.delete'], ['type' => 'usuarios', 'description' => 'Eliminar Usuario']);
    }
}
