<?php

namespace Src\Shared\Infrastructure\Livewire;

use Livewire\Component;
use Src\Shared\Infrastructure\Livewire\Contracts\StatsInterface;

abstract class StatsBaseComponent extends Component implements StatsInterface
{
    public bool $showAll = false;
    public int $columns = 4;
    public function placeholder(): string
    {
        return <<<'HTML'
        <div @class([
            'grid gap-4',
            'md:grid-cols-1' => $columns === 1,
            'md:grid-cols-2' => $columns === 2,
            'md:grid-cols-3' => $columns === 3,
            'md:grid-cols-2 xl:grid-cols-4' => $columns === 4,
        ])>
           @for($i = 0; $i < $columns; $i++)
            <div class="panel animate-pulse">
                <dt class="my-3">
                    <div class="absolute flex items-center justify-center p-3 bg-gray-300 rounded-md size-10">
                        <i class="text-white text-md"></i>
                    </div>
                    <p class="h-4 ml-16 text-sm font-medium text-gray-500 truncate bg-gray-300 rounded-xs"></p>
                </dt>
                <dd class="flex items-baseline my-2 ml-16 sm:pb-2">
                    <p class="w-1/5 h-6 text-2xl font-semibold text-gray-900 bg-gray-300 rounded-xs dark:text-white"></p>
                </dd>
            </div>
           @endfor
        </div>
        HTML;
    }
    public function render()
    {
        $stats = $this->getStats();
        $this->columns = $this->setColumns(count($stats));
        return view('stats.livewire.stats-component', [
            'stats' => $stats
        ]);
    }
    protected function setColumns($count): int
    {
        if ($count < 3) {
            return 3;
        }

        if (($count % 3) !== 1) {
            return 3;
        }

        return 4;
    }

    /**
     * Get the value of columns
     */
    public function getColumns()
    {
        return $this->columns;
    }
}
