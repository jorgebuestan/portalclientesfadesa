<?php

namespace Src\Users\Infrastructure\Eloquent\Repositories;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Src\Users\Infrastructure\Eloquent\Mappers\UserMapper;
use Src\Users\Domain\Contracts\Repositories\UserRepository;
use Src\Shared\Infrastructure\Eloquent\Repositories\EloquentRepositoryAbstract;

class EloquentUserRepository extends EloquentRepositoryAbstract implements UserRepository
{
    public function entity()
    {
        return User::class;
    }

    public function mapper()
    {
        return UserMapper::class;
    }
    public function assignRole(int $user_id, int $rol_id): void
    {
        $this->entity
            ->find($user_id)
            ->assignRole($rol_id);
    }
    public function assignRoleByName(int $user_id, string $roleName): void
    {
        $role = Role::whereDescription($roleName)->pluck('id');
        $this->entity
            ->find($user_id)
            ->assignRole($role);
    }
    public function store(array $data)
    {
        $model = $this->entity
            ->create($data);
        return $model;
    }
    public  function update(int $id, array $data): void
    {
        $model = $this->entity
            ->find($id);
        $model->update($data);
        $role = Role::whereDescription($data['rol'])->pluck('id');

        $this->syncRole($id, $role[0] ?? null);
    }
    public function syncRole(int $id, $rol_id)
    {
        $role = Role::whereId($rol_id)->first();
        if (is_null($role)) {
            throw new \Exception("No se encontro un rol con ese nombre", 500);
        }
        $user = $this->entity
            ->findOrFail($id);
        $user->syncRoles([$rol_id]);
    }
    public function delete(int $id)
    {
        $model =  $this->entity->findOrFail($id);
        $model->delete();
    }
}
