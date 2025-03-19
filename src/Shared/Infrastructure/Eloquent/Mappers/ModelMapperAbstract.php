<?php

namespace Src\Shared\Infrastructure\Eloquent\Mappers;

use Src\Shared\Infrastructure\Eloquent\Exceptions\BadModelStructureToMap;
use Src\Shared\Infrastructure\Eloquent\Traits\{
    ToEntitiesTrait,
    ToFillableArraysTrait,
    ToFormsTrait
};

abstract class ModelMapperAbstract implements ModelMapperInterface
{
    use ToEntitiesTrait;
    use ToFillableArraysTrait;
    use ToFormsTrait;

    /**
     * Cast a eloquent model to an associative php array
     *
     * @param Model $model
     * @return array
     */
    public static function modelToArray($model): array
    {
        if (is_array($model)) {
            return $model;
        }

        if (method_exists($model, 'toArray')) {
            return $model->toArray();
        }

        throw new BadModelStructureToMap();
    }
}
