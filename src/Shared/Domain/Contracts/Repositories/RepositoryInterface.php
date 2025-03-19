<?php

namespace Src\Shared\Domain\Contracts\Repositories;

use Illuminate\Database\Eloquent\Model;


interface RepositoryInterface
{
    public function mapper();

    public function entity();

    public function all();

    public function get();

    /**
     * Undocumented function
     *
     * @param array $data
     * @return Model
     */
    public function store(array $data);

    public function countByDate(string $date_start, string $date_end);

    public function with($relations);

    public function findOne($id, $relations = []);
    /**
     * Find Model
     *
     * @param [type] $id
     * @return Model
     */
    public function findModel(int $id): Model;
    /**
     * Undocumented function
     *
     * @param string|null|int $perPage
     * @param array $columns
     * @param string $pageName
     * @param string|null|int $page
     * @return void
     */
    public function paginate($perPage = null, $columns = ['*'], $pageName = 'page', $page = null);
    /**
     * Undocumented function
     *
     * @param integer $id
     * @param array $data
     * @return void
     */
    function update(int $id, array $data): void;
    /**
     * Undocumented function
     *
     * @param integer $id
     * @param array $relations
     * @param boolean $model
     * @return array|Model
     */
    public function findById(int $id, array $relations = [], bool $model = false): array|Model;
}
