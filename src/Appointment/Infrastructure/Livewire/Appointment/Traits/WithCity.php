<?php

namespace Src\Appointment\Infrastructure\Livewire\Appointment\Traits;

use Livewire\Attributes\On;
use Src\Appointment\Infrastructure\Eloquent\Models\City;

trait WithCity
{
    public $cities = [];
    public function mountWithCity()
    {
        $this->cities = City::all();
    }
}
