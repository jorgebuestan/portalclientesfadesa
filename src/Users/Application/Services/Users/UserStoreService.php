<?php

namespace Src\Users\Application\Services\Users;

use Illuminate\Http\UploadedFile;
use Illuminate\Database\Eloquent\Model;
use Src\Users\Application\Dtos\UserDTO;
use Src\Users\Domain\Contracts\Repositories\UserRepository;

class UserStoreService
{
    public function __construct(
        private UserRepository $repository,
    ) {}

    public function execute(UserDTO $data): Model
    {
        $model = $this->repository->store($data->toArray());
        $this->repository->assignRoleByName($model->id, $data->roleId);
        return $model;
    }
}
