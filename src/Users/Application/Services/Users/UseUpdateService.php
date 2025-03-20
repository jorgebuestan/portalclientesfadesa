<?php

namespace Src\Users\Application\Services\Users;

use Src\Users\Application\Dtos\UserDTO;
use Src\Users\Domain\Contracts\Repositories\UserRepository;

class UseUpdateService
{
    public function __construct(
        private UserRepository $repository,
    ) {}

    public function execute(int $id, UserDTO $data): void
    {
        $user = $data->toArray();
        unset($user['password']);
        $this->repository->update($id, $user);
    }
}
