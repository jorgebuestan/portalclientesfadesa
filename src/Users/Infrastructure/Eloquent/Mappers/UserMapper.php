<?php

namespace Src\Users\Infrastructure\Eloquent\Mappers;

use Src\Users\Domain\Entities\UserEntity;
use Src\Shared\Infrastructure\Eloquent\Mappers\ModelMapperAbstract;

class UserMapper extends ModelMapperAbstract
{
    public static function toEntity($model): UserEntity
    {
        $user = self::modelToArray($model);
        $roles = isset($user['roles']) ? RoleMapper::toEntities($user['roles']) : [];
        return UserEntity::from(
            [
                'id' => $user['id'] ?? null,
                'name' => $user['name'] ?? null,
                'lastname' => $user['lastname'] ?? null,
                'username' => $user['username'] ?? null,
                'empresa' => $user['empresa'] ?? null,
                'email' => $user['email'] ?? null,
                'status' => $user['status'] ?? null,
                'phone' => $user['phone'] ?? null,
                'roles' => $roles ?? null,
                'created_at' => $user['created_at'] ?? null,
                'updated_at' => $user['updated_at'] ?? null,
            ]
        );
    }
    public static function toFillableArray($entity)
    {
        return [];
    }
}
