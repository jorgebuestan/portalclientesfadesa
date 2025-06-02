<?php

namespace Src\Transportist\Application\Services;

use Src\Transportist\Domain\Contracts\Repositories\TransportistRepository;

class TransportistStoreService
{
    public function __construct(
        protected TransportistRepository $repository
    ) {}

    public function execute(array $data)
    {
        if (!isset($data['codigo'])) {
            throw new \InvalidArgumentException("El código es obligatorio.");
        }

        return $this->repository->save($data);
    }
}