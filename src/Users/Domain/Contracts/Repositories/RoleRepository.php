<?php

namespace Src\Users\Domain\Contracts\Repositories;

use Src\Shared\Domain\Contracts\Repositories\RepositoryInterface;

interface RoleRepository extends RepositoryInterface
{
    /**
     * Undocumented function
     *
     * @param integer $role_id
     * @param array $permissions
     * @return void
     */
    public function syncPermissions(int $role_id, array $permissions): void;
    /**
     * Undocumented function
     *
     * @param integer $id
     * @return void
     */
    public function delete(int $id);
    /**
     * Undocumented function
     *
     * @param integer $id
     * @return bool
     */
    public function hasUsers(int $id): bool;
}
