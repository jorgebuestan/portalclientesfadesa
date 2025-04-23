<?php

namespace Src\Shared\Infrastructure\Eloquent\Repositories;

use Illuminate\Support\Arr;
use Src\Shared\Domain\{Contracts\Repositories\RepositoryInterface, Utils\EntitiesToArray};
use Src\Shared\Infrastructure\Eloquent\Criteria\CriteriaInterface;
use Src\Shared\Infrastructure\Eloquent\Exceptions\{
    NoEntityDefined,
    NoMapperDefined
};
use Illuminate\Database\Eloquent\Model;

abstract class EloquentRepositoryAbstract implements RepositoryInterface, CriteriaInterface
{
    protected Model $entity;
    protected $mapper;

    public function __construct()
    {
        $this->entity = $this->resolveEntity();
        $this->mapper = $this->resolveMapper();
    }

    protected function resolveEntity()
    {
        if (!method_exists($this, 'entity')) {
            throw new NoEntityDefined();
        }

        return app()->make($this->entity());
    }

    protected function resolveMapper()
    {
        if (!method_exists($this, 'mapper')) {
            throw new NoMapperDefined();
        }

        return app()->make($this->mapper());
    }

    public function all()
    {
        $models = $this->entity->all();
        return (new EntitiesToArray($this->mapper->toEntities($models)))->execute();
    }

    public function get()
    {
        return $this->entity->get();
    }

    public function with($relations)
    {
        return $this->entity->with($relations);
    }

    public function findOne($id, $relations = [])
    {
        $model = $this->entity->with($relations)->findOrFail($id);
        if ($model === null) {
            return null;
        }

        return $this->mapper->toEntity($model);
    }
    public function findModel($id): Model
    {
        return $this->entity->find($id);
    }
    public function paginate($perPage = null, $columns = ['*'], $pageName = 'page', $page = null)
    {
        return $this->entity->paginate($perPage, $columns, $pageName, $page);
    }

    /**
     * Gets the relations of the model in eloquent formatted array for with() method
     *
     * @param array $relations
     * @return array
     */
    public function resolveRelations($relations = [], $prefix = ''): array
    {
        if (count($relations) === 0) {
            return $relations;
        }

        $result = [];
        foreach ($relations as $key => $value) {
            if (is_array($value)) {
                $nestedPrefix = $prefix ? $prefix . '.' . $key : $key;
                $nestedArray = $this->resolveRelations($value, $nestedPrefix);
                $result = array_merge($result, $nestedArray);
            } else {
                $result[] = $prefix ? $prefix . '.' . $key : $key;
            }
        }

        return $result;
    }

    /**
     * Filter models by any criteria given
     *
     * @param Criterion[] ...$criteria
     * @return EloquentRepositoryAbstract
     */
    public function withCriteria(...$criteria): EloquentRepositoryAbstract
    {
        $criteria = Arr::flatten($criteria);

        foreach ($criteria as $criterion) {
            $this->entity = $criterion->apply($this->entity);
        }

        return $this;
    }
    /**
     * Undocumented function
     *
     * @param string $date_start
     * @param string $date_end
     * @return void
     */
    public function countByDate(string $date_start, string $date_end)
    {
        return $this->entity->whereBetween('created_at', [$date_start, $date_end])->count();
    }
    /**
     * Undocumented function
     *
     * @param string $order
     * @param string $direction
     * @return void
     */
    public function orderBy($order, $direction = 'ASC')
    {
        $this->entity = $this->entity->orderBy($order, $direction);
        return $this;
    }
    /**
     * Undocumented function
     *
     * @param array $data
     * @return void
     */
    public function store(array $data)
    {
        return $this->entity
            ->create(
                $data
            );
    }
    public function update(int $id, array $data): void
    {
        $model = $this->entity->findOrFail($id);
        $model->update($data);
    }
    public function findById(int $id, array $relations = [], bool $model = false): array|Model
    {
        $entity = $this->entity->with($relations)
            ->findOrFail($id);
        if ($model) return  $entity;
        return $entity->toArray();
    }
}
