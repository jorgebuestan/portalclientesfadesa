<?php

namespace Src\Users\Infrastructure\Eloquent\Mappers;

use Src\Users\Domain\Entities\RoleEntity;
use Src\Shared\Infrastructure\Eloquent\Mappers\ModelMapperAbstract;

class RoleMapper extends ModelMapperAbstract
{
    /**
     * Maps an Eloquent Role Model to a UserEntity object.
     *
     * @param Role $model
     * @return RoleEntity
     */
    public static function toEntity($model): RoleEntity
    {
        $role = self::modelToArray($model);

        $permissions = isset($role['permissions']) ? PermissionMapper::toEntities($role['permissions']) : [];

        return new RoleEntity(
            $role['id'],
            $role['name'],
            $role['description'],
            $permissions,
        );
    }

    public static function toFillableArray($entity)
    {
        return [];
    }
}
