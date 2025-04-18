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
}
