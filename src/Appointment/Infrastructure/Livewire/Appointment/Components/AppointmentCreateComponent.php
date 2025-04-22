<?php

namespace Src\Appointment\Infrastructure\Livewire\Appointment\Components;

use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Src\Appointment\Infrastructure\Eloquent\Models\Platform\Platform;
use Src\Appointment\Infrastructure\Livewire\Appointment\Forms\AppointmentForm;
use Src\Appointment\Application\Services\Appointment\GetAllSlotAvailableService;
use Src\Appointment\Infrastructure\Livewire\Appointment\Traits\{WithCity, WithLocation};

#[Title('- Crear cita')]
class AppointmentCreateComponent extends Component
{
    use WithCity, WithLocation;
    public array $platforms = [];
    public array $slots = [];
    public AppointmentForm $appointmentForm;
    public function render()
    {
        return view('appointments.livewire.create-component');
    }
    #[On('changeLocation')]
    public function changeLocation($value)
    {
        $this->platforms = Platform::where('location_id', $value)->get()->toArray();
        $this->appointmentForm->reset('platform_id',  'start_time');
        $this->slots = [];
        // $this->dispatch('disabled-date', false);
    }
    #[On('changeDate')]
    public function changeDate(GetAllSlotAvailableService $service)
    {
        if ($this->appointmentForm->platform_id == '') {
            return;
        }
        $this->appointmentForm->reset('start_time');
        $this->slots = $service->execute($this->appointmentForm->platform_id, $this->appointmentForm->date);
    }

    public function selectTime($time)
    {
        $this->appointmentForm->start_time = $time;
    }
}
