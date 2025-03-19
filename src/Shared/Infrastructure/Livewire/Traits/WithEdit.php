<?php

namespace Src\Shared\Infrastructure\Livewire\Traits;

trait WithEdit
{
    public bool $editMode = true;
    public function toggleEditMode()
    {
        $this->editMode = !$this->editMode;
    }
}
