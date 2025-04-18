<?php

namespace Src\Appointment\Infrastructure\Livewire\Appointment\Traits;

use Src\Appointment\Infrastructure\Eloquent\Models\Location;

trait WithLocation
{
    public $locations = [];
    public function mountWithLocation()
    {
        $this->locations = Location::query()->with('city')->get();
    }
}
