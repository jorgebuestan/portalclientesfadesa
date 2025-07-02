<?php

namespace Src\Appointment\Infrastructure\Eloquent\Repositories;

use Src\Appointment\Infrastructure\Eloquent\Models\Location;
use Src\Appointment\Infrastructure\Eloquent\Mappers\LocationMapper;
use Src\Appointment\Domain\Contracts\Repositories\LocationRepository;
use Src\Shared\Infrastructure\Eloquent\Repositories\EloquentRepositoryAbstract;

class EloquentLocationRepository extends EloquentRepositoryAbstract implements LocationRepository
{
    public function entity()
    {
        return Location::class;
    }

    public function mapper()
    {
        return LocationMapper::class;
    }

    public function find(int|string $id): ?\Src\Appointment\Domain\Entities\LocationEntity
    {
        $model = $this->entity()::find($id);

        if (!$model) {
            return null;
        }
 
        return $this->mapper()::toEntity($model);
    }
}
