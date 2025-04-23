<?php

namespace Src\Appointment\Infrastructure\Livewire\Appointment\Components;

use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Src\Appointment\Domain\Exceptions\AppointmentOccupiedException;
use Src\Appointment\Infrastructure\Eloquent\Models\Platform\Platform;
use Src\Appointment\Domain\Exceptions\AppointmentExcededLimitException;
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

    public function selectTime($startTime, $endTime)
    {
        $this->appointmentForm->start_time = $startTime;
        $this->appointmentForm->end_time = $endTime;
    }
    public function questionStore()
    {
        $this->appointmentForm->validate();
        LivewireAlert::title('¿Desea registrar la cita?')
            ->asConfirm()
            ->withConfirmButton('Registrar')
            ->withDenyButton('Cancelar')
            ->onConfirm('store')
            ->show();
    }
    #[On('store')]
    public function store()
    {
        DB::beginTransaction();
        try {
            $this->appointmentForm->validate();
            $this->appointmentForm->store();
            LivewireAlert::title('Cita creada correctamente')
                ->success()
                ->toast()
                ->position('top-end')
                ->show();
            DB::commit();
            // $this->redirectRoute('appointments.index');
        } catch (AppointmentOccupiedException $th) {
            DB::rollBack();
            LivewireAlert::title($th->getMessage())
                ->error()
                ->toast()
                ->position('top-end')
                ->show();
        } catch (AppointmentExcededLimitException $th) {
            DB::rollBack();
            LivewireAlert::title($th->getMessage())
                ->error()
                ->toast()
                ->position('top-end')
                ->show();
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
            LivewireAlert::title('Ocurrio un error al crear la cita')
                ->error()
                ->toast()
                ->position('top-end')
                ->show();
        }
    }
}
