<?php

namespace Src\Shared\Infrastructure\Livewire;

use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Collection;
use Src\Shared\Infrastructure\View\Column;
use Src\Shared\Infrastructure\Http\Traits\SortByTrait;
use Src\Shared\Infrastructure\Livewire\Contracts\DataTableComponentInterface;

abstract class DataTableComponent extends Component implements DataTableComponentInterface
{
    use WithPagination, SortByTrait;
    public $perPage        = 10;
    public $search         = '';
    public $orderBy        = 'id';
    protected $paginator   = 'page';
    public $orderAsc       = true;
    public bool $withTrashed = false;
    public bool $showSearch = true;
    public bool $withPaginator = true;
    public bool $hasCheckbox = false;
    public array $checkboxSelected = [];
    protected Collection $columns;
    protected Collection $actions;
    protected Collection $header;
    public string $placeholderSearch = 'Buscar.. ';
    public ?string $filterView = null;
    private ?string $table = null;
    public function boot()
    {
        $this->columns = collect();
        $this->setColumns();

        $this->actions = collect();
        $this->setActions();
        $this->header = collect($this->header());

        $model = $this->getModel();
        $this->table =   (new $model())->getTable();
        if (method_exists($this, 'settings')) {
            $this->settings();
        }
    }
    public function mount()
    {
        if (method_exists($this, 'settingsMount')) {
            $this->settingsMount();
        }
    }
    public function setColumns()
    {
        $columns = collect($this->columns())
            ->filter(fn($column) => $column instanceof Column)
            ->map(function (Column $column) {
                return $column;
            });
        $this->columns = collect([...$columns]);
    }
    public function setActions()
    {
        $actions = collect($this->actions());
        $this->actions = collect([...$actions]);
    }
    public function header(): array
    {
        return [
            'actions' => [],
            'breadcrumbs' => [],
            'modals' => [],
        ];
    }
    public function actions(): array
    {
        return [];
    }
    public function selectAllCheckbox(string $data)
    {
        $ids = json_decode($data);
        $this->checkboxSelected = [...$this->checkboxSelected, ...$ids];
    }
    public function with(): array
    {
        return [];
    }
    public function getPrimaryKey()
    {
        $model = $this->getModel();
        $table =   (new $model())->getTable();
        return  $table . '.id';
    }
    public function render()
    {
        $model = $this->getModel()::query();
        if ($this->withTrashed) {
            $model =  $model->withTrashed();
        }
        if (method_exists($this, 'with')) {
            $model->with($this->with());
        }
        $model = $model->select(
            array_merge([$this->getPrimaryKey()], $this->getFieldByColums(), ($this->withTrashed) ? [$this->getTable() . '.deleted_at'] : [])
        );
        if (method_exists($this, 'join')) {
            $model = $this->join($model);
        }
        $model->where(
            fn($query) =>
            $query->whereAny($this->getSearcheableFields(), 'LIKE', '%' . trim($this->search) . '%')
        );
        if (method_exists($this, 'where')) {
            $model->where($this->where());
        }
        if (method_exists($this, 'builder')) {
            $model = $this->builder($model);
        }
        $model = $model->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')
            ->paginate($this->perPage, pageName: $this->paginator);
        return view('datatable.livewire.list-component', [
            'rows' => $model
        ]);
    }
    public function exportData()
    {
        $model = $this->getModel()::query();
        if ($this->withTrashed) {
            $model =  $model->withTrashed();
        }
        $model = $model->select(
            array_merge([$this->getPrimaryKey()], $this->getFieldByColums(), ($this->withTrashed) ? [$this->getTable() . '.deleted_at'] : [])
        );
        if (method_exists($this, 'join')) {
            $model = $this->join($model);
        }
        $model->where(
            fn($query) =>
            $query->whereAny($this->getSearcheableFields(), 'LIKE', '%' . trim($this->search) . '%')
        );
        if (method_exists($this, 'with')) {
            $model->with($this->with());
        }
        if (method_exists($this, 'where')) {
            $model->where($this->where());
        }
        if (method_exists($this, 'builder')) {
            $model = $this->builder($model);
        }
        return $model->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')
            ->get();
    }
    public function hasModel(): bool
    {
        return $this->model !== null;
    }

    /**
     * @return mixed
     */
    public function getModel()
    {
        return $this->model;
    }

    /**
     * Get the value of columns
     */
    public function getColumns()
    {
        return $this->columns;
    }
    public function getFieldByColums(): array
    {
        return $this->columns
            ->filter(fn(Column $column) => !in_array($column->getFrom(), $this->with()))
            ->filter(fn(Column $column) => $column->isSelectable())
            ->map(fn(Column $column) =>
            $column->getFrom() . ($column->hasAlias() ? ' as ' . $column->getAlias() : ''))
            ->all();
    }
    public function getFromByColums(): array
    {
        return $this->columns
            ->map(fn(Column $column) =>
            $column->getFrom())
            ->all();
    }
    public function getSearcheableFields(): array
    {
        return $this->columns
            ->filter(fn(Column $column) =>
            $column->isSearchable())
            ->map(fn(Column $column) =>
            $column->getFrom())
            ->all();
    }

    /**
     * Get the value of table
     */
    private function getTable()
    {
        return $this->table;
    }

    /**
     * Set the value of showSearch
     *
     * @return  self
     */
    public function setShowSearch($showSearch)
    {
        $this->showSearch = $showSearch;
        return $this;
    }

    /**
     * Set the value of withPaginator
     *
     * @return  self
     */
    public function setWithPaginator($withPaginator)
    {
        $this->withPaginator = $withPaginator;

        return $this;
    }
    public function updatedSearch()
    {
        $this->resetPage();
    }
}
