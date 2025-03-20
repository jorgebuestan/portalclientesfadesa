<?php

namespace Src\Users\Infrastructure\Eloquent\Repositories;

use Spatie\Permission\Models\Role;
use Src\Users\Infrastructure\Eloquent\Mappers\RoleMapper;
use Src\Users\Domain\Contracts\Repositories\RoleRepository;
use Src\Shared\Infrastructure\Eloquent\Repositories\EloquentRepositoryAbstract;

class EloquentRoleRepository extends EloquentRepositoryAbstract implements RoleRepository
{
    public function entity()
    {
        return Role::class;
    }
    public function mapper()
    {
        return RoleMapper::class;
    }

    public function syncPermissions(int $role_id, array $permissions): void
    {
        $model = $this->entity
            ->find($role_id);
        $model->syncPermissions($permissions);
    }
    public function update(int $id, array $data): void
    {
        $model = $this->entity
            ->find($id);
        $model->update($data);
    }
    public function delete(int $id)
    {
        $this->entity->findOrFail($id)->delete();
    }
    public function hasUsers(int $id): bool
    {
        return $this->entity
            ->find($id)
            ->users
            ->count() > 0;
    }
}
