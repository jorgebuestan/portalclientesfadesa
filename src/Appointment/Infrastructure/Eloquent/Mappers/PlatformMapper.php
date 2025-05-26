<?php

namespace Src\Appointment\Infrastructure\Eloquent\Mappers;

use Src\Appointment\Domain\Entities\PlatformEntity;
use Src\Shared\Infrastructure\Eloquent\Mappers\ModelMapperAbstract;

class PlatformMapper extends ModelMapperAbstract
{
    public static function toEntity($model): PlatformEntity
    {
        $platform = self::modelToArray($model);
        return new PlatformEntity(
            $platform['id'],
            $platform['name'],
            $platform['status'],
            $platform['location_id']
        );
    }

    public static function toFillableArray($entity)
    {
        return [];
    }
}
