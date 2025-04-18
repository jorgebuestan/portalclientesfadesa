<?php

namespace Src\Appointment\Infrastructure\Eloquent\Mappers;

use Src\Appointment\Domain\Entities\LocationEntity;
use Src\Shared\Infrastructure\Eloquent\Mappers\ModelMapperAbstract;

class LocationMapper extends ModelMapperAbstract
{
    public static function toEntity($model): LocationEntity
    {
        $city = self::modelToArray($model);
        return new LocationEntity(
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
