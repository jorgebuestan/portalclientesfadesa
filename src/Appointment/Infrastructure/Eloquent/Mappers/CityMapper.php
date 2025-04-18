<?php

namespace Src\Appointment\Infrastructure\Eloquent\Mappers;

use Src\Appointment\Domain\Entities\CityEntity;
use Src\Shared\Infrastructure\Eloquent\Mappers\ModelMapperAbstract;

class CityMapper extends ModelMapperAbstract
{
    public static function toEntity($model): CityEntity
    {
        $city = self::modelToArray($model);
        return new CityEntity(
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
