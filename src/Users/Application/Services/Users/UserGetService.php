<?php

namespace Src\Users\Application\Services\Users;

use Src\Users\Domain\Entities\UserEntity;
use Src\Users\Domain\Contracts\Repositories\UserRepository;

class UserGetService
{
    public function __construct(
        private UserRepository $repository,
    ) {}

    public function execute(int $id, array $relations = []): UserEntity
    {
        return $this->repository->findOne($id, $relations);
    }
}
