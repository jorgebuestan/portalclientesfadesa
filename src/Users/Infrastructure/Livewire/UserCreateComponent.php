<?php

namespace Src\Users\Infrastructure\Livewire;

use Livewire\Component;
use Src\Shared\Infrastructure\Livewire\Traits\WithEdit;
use Src\Users\Infrastructure\Livewire\Partials\UseCreateUser;

class UserCreateComponent extends Component
{
    use WithEdit;
    use UseCreateUser;
    public $cities = [];
    public function mount()
    {
        $this->editMode = false;
    }
    public function render()
    {
        return view('users.livewire.form');
    }
}
