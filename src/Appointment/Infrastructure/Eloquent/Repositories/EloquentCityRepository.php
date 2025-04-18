<?php

namespace Src\Appointment\Infrastructure\Eloquent\Repositories;

use Src\Appointment\Infrastructure\Eloquent\Models\City;
use Src\Appointment\Infrastructure\Eloquent\Mappers\CityMapper;
use Src\Appointment\Domain\Contracts\Repositories\CityRepository;
use Src\Shared\Infrastructure\Eloquent\Repositories\EloquentRepositoryAbstract;

class EloquentCityRepository extends EloquentRepositoryAbstract implements CityRepository
{
    public function entity()
    {
        return City::class;
    }

    public function mapper()
    {
        return CityMapper::class;
    }
}
