<?php

namespace Src\Transportist\Infrastructure\Livewire\Transportist\Components;

use Livewire\Component;
use Src\Transportist\Infrastructure\Eloquent\Models\Transportist;

class TransportistIndex extends Component
{
    public $transportistas = [];

    public function mount()
    {
        $this->transportistas = Transportist::latest()->get();
    }

    public function render()
    {
        return app('view')->file(
            base_path('src/Transportist/Views/transportists/livewire/index-component.blade.php')
        );
    }
}