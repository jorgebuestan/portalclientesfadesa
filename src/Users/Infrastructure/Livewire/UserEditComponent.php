<?php

namespace Src\Users\Infrastructure\Livewire;

use Livewire\Component;
use Src\Shared\Infrastructure\Livewire\Traits\WithEdit;
use Src\Users\Application\Services\Users\UserGetService;
use Src\Users\Infrastructure\Livewire\Partials\UseCreateUser;

class UserEditComponent extends Component
{
    use WithEdit;
    use UseCreateUser;
    public function mount(int $user)
    {
        $user = app(UserGetService::class)->execute($user, ['roles']);
        $this->userForm->setUser($user);
    }
    public function render()
    {
        return view('users.livewire.form');
    }
}
