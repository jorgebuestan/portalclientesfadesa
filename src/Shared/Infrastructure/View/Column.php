<?php

namespace Src\Shared\Infrastructure\View;

use Closure;
use Illuminate\Support\Str;
use Src\Shared\Infrastructure\Http\Traits\EvaluatesClosures;

class Column
{
    use EvaluatesClosures;
    protected bool $displayColumnLabel = true;

    protected string $view = '';

    protected string $title;

    // Act as a unique identifier for the column
    protected string $hash;

    // The columns or relationship location: i.e. name, or address.group.name
    protected ?string $from = null;

    // The underlying columns name: i.e. name
    protected ?string $field = null;

    protected ?string $alias = null;

    // The table of the columns or relationship
    protected ?string $table = null;

    // An array of relationships: i.e. address.group.name => ['address', 'group']
    protected array $relations = [];

    protected  array $defaultClass = ["dark:text-white"];

    protected bool $eagerLoadRelations = false;

    protected bool $badge = false;

    protected mixed $formatCallback = null;

    protected bool $html = false;

    protected string | array | bool | Closure | null $color = null;
    protected bool | Closure $upper = false;
    protected string | array | bool | Closure | null $label = null;
    protected string | array | bool | Closure | null $class = null;

    protected  bool | Closure | null $visible = true;

    protected mixed $labelCallback = null;

    protected bool $clickable = true;

    protected bool $searcheable = true;

    protected bool $wrap = false;

    protected bool $selectable = true;

    protected bool $sortable = true;

    protected ?string $customSlug = null;

    public function __construct(string $title, ?string $from = null, ?string $alias = null)
    {
        $this->title = trim($title);

        if ($from) {
            $this->from = trim($from);
            $this->hash = md5($this->from);

            if (Str::contains($this->from, '.')) {
                $this->alias = $alias;
                // if ($alias) {
                //     $this->field = $this->from . ' as ' . $alias;
                // } else {
                $this->field = Str::afterLast($this->from, '.');
                $this->relations = explode('.', Str::beforeLast($this->from, '.'));
                // }
            } else {
                $this->field = $this->from;
            }
        } else {
            $this->field = Str::snake($title);
            $this->hash = md5($this->field);
        }
    }

    /**
     * @return static
     */
    public static function make(string $title, ?string $from = null, ?string $alias = null): Column
    {
        return new static($title, $from, $alias);
    }

    /**
     * Get the value of title
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * Get the value of field
     */
    public function getField()
    {
        return $this->field;
    }

    public  function badge()
    {
        $this->badge = true;
        return $this;
    }

    /**
     * Set the value of view
     *
     * @return  self
     */
    public function setView($view)
    {
        $this->view = $view;

        return $this;
    }

    /**
     * Get the value of badge
     */
    public function getBadge(): bool
    {
        return $this->badge;
    }
    /**
     * @param  string | array{50: string, 100: string, 200: string, 300: string, 400: string, 500: string, 600: string, 700: string, 800: string, 900: string, 950: string} | bool | Closure | null  $color
     */
    public function color(string | array | bool | Closure | null $color): static
    {
        $this->color = $color;

        return $this;
    }
    public function upper(): static
    {
        $this->upper = true;
        return $this;
    }
    public function getColor(mixed $state): string | array | null
    {
        $color = $this->evaluate($this->color, [
            'state' => $state,
        ]);

        if ($color === false) {
            return null;
        }

        if (filled($color)) {
            return $color;
        }

        return $state->getColor();
    }

    /**
     * Get the value of from
     */
    public function getFrom()
    {
        return $this->from;
    }

    public function visible(): static
    {
        $this->visible = false;
        return $this;
    }

    /**
     * Get the value of visible
     */
    public function getVisible()
    {
        return $this->visible;
    }

    /**
     * Get the value of searcheable
     */
    public function isSearchable()
    {
        return $this->searcheable;
    }

    /**
     * Set the value of searcheable
     *
     * @return  self
     */
    public function searcheable($searcheable)
    {
        $this->searcheable = $searcheable;
        return $this;
    }

    public function selectable($selectable)
    {
        $this->selectable = $selectable;
        return $this;
    }

    public function isSelectable()
    {
        return $this->selectable;
    }

    /**
     * Get the value of alias
     */
    public function getAlias()
    {
        return $this->alias ?? $this->field;
    }

    public function hasAlias(): bool
    {
        return filled($this->alias);
    }

    /**
     * Get the value of sortable
     */
    public function hasSortable()
    {
        return $this->sortable;
    }

    /**
     * Set the value of sortable
     *
     * @return  self
     */
    public function sortable($sortable)
    {
        $this->sortable = $sortable;

        return $this;
    }

    public function label(string | Closure | null $label): static
    {
        $this->label = $label;
        return $this;
    }
    public function class(string | Closure | null $class): static
    {
        $this->class = $class;
        return $this;
    }

    public function hasCustomLabel(): bool
    {
        return filled($this->label);
    }
    public function getLabel(mixed $record): string
    {
        $data = $this->evaluate($this->label, [
            'record' => $record,
        ]);

        if ($data === false) {
            return null;
        }

        if (filled($data)) {
            return $data;
        }

        return $data;
    }
    public function hasCustomClass(): bool
    {
        return filled($this->class);
    }
    public function getClass(mixed $record): array
    {
        $data = $this->evaluate($this->class, [
            'record' => $record,
        ]);

        if ($data === false) {
            return $this->defaultClass;
        }

        if (filled($data)) {
            return [$data, ...$this->defaultClass];
        }

        return $this->defaultClass;
    }
    public function wrap(): static
    {
        $this->wrap = true;
        return $this;
    }
    /**
     * Get the value of wrap
     */
    public function hasWrap()
    {
        return $this->wrap;
    }

    /**
     * Get the value of upper
     */
    public function getUpper()
    {
        return $this->upper;
    }
}
