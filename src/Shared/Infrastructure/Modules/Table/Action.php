<?php

namespace Src\Shared\Infrastructure\Modules\Table;

use Closure;
use Src\Shared\Infrastructure\Http\Traits\EvaluatesClosures;

class Action
{
    use EvaluatesClosures;
    protected string $title;
    protected string $tooltip = "";
    protected string | array | bool | Closure | null $url = null;
    protected string $icon = "";
    protected string $color = "primary";
    protected ?string $class = "";
    protected ?string $dispatch = null;
    protected string | array | bool | Closure | null $dispatchParam = null;
    protected  bool | Closure | null $show = true;

    public function __construct(string $title)
    {
        $this->title = trim($title);
    }
    public function url(string | array | bool | Closure | null $url)
    {
        $this->url = $url;
        return $this;
    }
    public function show(bool | Closure | null $show)
    {
        $this->show = $show;
        return $this;
    }

    public function event(string $event, string | array | bool | Closure | null $param = null)
    {
        $this->dispatch = $event;
        $this->dispatchParam = $param;
        return $this;
    }

    /**
     * @return static
     */
    public static function make(string $title)
    {
        return new static($title);
    }

    /**
     * Get the value of icon
     */
    public function getIcon()
    {
        return $this->icon;
    }

    /**
     * Set the value of icon
     *
     * @return  self
     */
    public function icon($icon)
    {
        $this->icon = $icon;
        return $this;
    }

    /**
     * Get the value of url
     */
    public function getUrl(mixed $record)
    {
        $url = $this->evaluate($this->url, [
            'record' => $record,
        ]);
        if ($url === false) {
            return null;
        }

        if (filled($url)) {
            return $url;
        }
    }

    /**
     * Get the value of tooltip
     */
    public function getTooltip()
    {
        return $this->tooltip;
    }

    /**
     * Get the value of tooltip
     */
    public function hasTooltip(): bool
    {
        return !$this->tooltip == "";
    }
    /**
     * Get the value of tooltip
     */
    public function hasIcon(): bool
    {
        return !$this->icon == "";
    }

    /**
     * Set the value of tooltip
     *
     * @return  self
     */
    public function tooltip($tooltip)
    {
        $this->tooltip = $tooltip;
        return $this;
    }
    public function getColor(): string
    {
        return 'btn-' . $this->color;
    }
    /**
     * Set the value of color
     *
     * @return  self
     */
    public function color($color)
    {
        $this->color = $color;
        return $this;
    }

    /**
     * Get the value of title
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * Get the value of dispatch
     */
    public function getDispatch()
    {
        return $this->dispatch;
    }

    /**
     * Get the value of dispatchParam
     */
    public function getDispatchParam(mixed $record)
    {
        $param = $this->evaluate($this->dispatchParam, [
            'record' => $record,
        ]);
        if ($param === false) {
            return null;
        }

        if (filled($param)) {
            if (is_array($param)) {
                $param = json_encode($param);
            }
            return $param;
        }
    }

    /**
     * Get the value of show
     */
    public function getShow(mixed $status = true)
    {
        $show = $this->evaluate($this->show, [
            'record' => $status,
        ]);
        if ($show === false) {
            return false;
        }
        if (filled($show)) {
            return $show;
        }
    }

    /**
     * Set the value of class
     *
     * @return  self
     */
    public function class(?string $class)
    {
        $this->class = $class;
        return $this;
    }

    /**
     * Get the value of class
     */
    public function getClass()
    {
        return $this->class;
    }
}
