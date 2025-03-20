<?php

namespace Src\Users\Application\Services\Users;

use Src\Users\Domain\Contracts\Repositories\UserRepository;

class UserDeleteService
{
    public function __construct(
        private UserRepository $repository
    ) {}

    public function execute(string $id): void
    {
        $this->repository->delete($id);
    }
}
