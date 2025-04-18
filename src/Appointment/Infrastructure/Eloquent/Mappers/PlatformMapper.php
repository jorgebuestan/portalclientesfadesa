<?php

namespace Src\Appointment\Infrastructure\Eloquent\Mappers;

use Src\Appointment\Domain\Entities\PlatformEntity;
use Src\Shared\Infrastructure\Eloquent\Mappers\ModelMapperAbstract;

class PlatformMapper extends ModelMapperAbstract
{
    public static function toEntity($model): PlatformEntity
    {
        $city = self::modelToArray($model);
        return new PlatformEntity(
            $city['id'],
            $city['name'],
            $city['status'],
        );
    }

    public static function toFillableArray($entity)
    {
        return [];
    }
}
