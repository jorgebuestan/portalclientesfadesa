<?php

namespace Src\Users\Infrastructure\Eloquent\Mappers;

use Src\Users\Domain\Entities\PermissionEntity;
use Src\Shared\Infrastructure\Eloquent\Mappers\ModelMapperAbstract;

class PermissionMapper extends ModelMapperAbstract
{
    /**
     * Maps an Eloquent Role Model to a UserEntity object.
     *
     * @param Permission $permission
     * @return PermissionEntity
     */
    public static function toEntity($model): PermissionEntity
    {
        $permission = self::modelToArray($model);

        return new PermissionEntity(
            $permission['id'],
            $permission['name'],
            $permission['description'],
            $permission['parent'] ?? null,
        );
    }

    public static function toFillableArray($entity)
    {
        return [];
    }
}
