<?php

namespace Src\Appointment\Infrastructure\Eloquent\Repositories;

use Src\Appointment\Infrastructure\Eloquent\Models\Platform\Platform;
use Src\Appointment\Infrastructure\Eloquent\Mappers\PlatformMapper;
use Src\Appointment\Domain\Contracts\Repositories\PlatformRepository;
use Src\Shared\Infrastructure\Eloquent\Repositories\EloquentRepositoryAbstract;

class EloquentPlatformRepository extends EloquentRepositoryAbstract implements PlatformRepository
{
    public function entity()
    {
        return Platform::class;
    }

    public function mapper()
    {
        return PlatformMapper::class;
    }

    public function find(int|string $id): ?\Src\Appointment\Domain\Entities\PlatformEntity
    {
        $model = $this->entity()::find($id);

        if (!$model) {
            return null;
        }
 
        return $this->mapper()::toEntity($model);
    }
}
