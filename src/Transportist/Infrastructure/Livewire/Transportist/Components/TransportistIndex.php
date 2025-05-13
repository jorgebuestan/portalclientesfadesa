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
        return view('transportists.livewire.index-component');
    }
}