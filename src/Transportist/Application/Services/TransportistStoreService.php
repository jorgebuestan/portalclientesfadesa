<?php

namespace Src\Transportist\Application\Services;

use Src\Transportist\Domain\Contracts\Repositories\TransportistRepository;
use Src\Transportist\Domain\Entities\TransportistEntity;

class TransportistStoreService
{
    public function __construct(
        protected TransportistRepository $repository
    ) {}

    public function execute(array $data): TransportistEntity
    {
        return $this->repository->save($data);
    }
}
