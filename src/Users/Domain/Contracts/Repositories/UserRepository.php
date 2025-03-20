<?php

namespace Src\Users\Domain\Contracts\Repositories;

use Src\Shared\Domain\Contracts\Repositories\RepositoryInterface;
use Src\Shared\Infrastructure\Eloquent\Criteria\CriteriaInterface;

interface UserRepository extends RepositoryInterface, CriteriaInterface
{
    /**
     *
     *
     * @param integer $user_id
     * @param integer $rol_id
     * @return void
     */
    public function assignRole(int $user_id, int $rol_id): void;

    /**
     * Updates the user with the given ID using the provided data array.
     *
     * @param integer $id The ID of the user to update.
     * @param array $data An associative array of the fields to update and their new values.
     * @return void
     */

    public function assignRoleByName(int $user_id, string $roleName): void;

    /**
     *
     *
     * @param integer $id
     * @param array $data
     * @return void
     */
    public function update(int $id, array $data): void;

    /**
     * Undocumented function
     *
     * @param integer $id
     * @return void
     */
    public function delete(int $id);
}
