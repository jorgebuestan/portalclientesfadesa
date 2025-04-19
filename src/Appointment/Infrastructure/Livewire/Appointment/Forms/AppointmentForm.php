<?php

namespace Src\Appointment\Infrastructure\Livewire\Appointment\Forms;

use Livewire\Form;

class AppointmentForm extends Form
{
    public string $location_id = '';
    public string $platform_id = '';
    public string $date = '';
    public string $start_time = '';
}
