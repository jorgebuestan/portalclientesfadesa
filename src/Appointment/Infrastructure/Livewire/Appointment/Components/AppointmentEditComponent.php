<?php

namespace Src\Appointment\Infrastructure\Livewire\Appointment\Components;

use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Src\Appointment\Infrastructure\Eloquent\Models\Location;
use Src\Appointment\Domain\Exceptions\AppointmentOccupiedException;
use Src\Appointment\Infrastructure\Eloquent\Models\Platform\Platform;
use Src\Appointment\Domain\Exceptions\AppointmentExcededLimitException;
use Src\Appointment\Application\Services\Appointment\AppointmentGetService;
use Src\Appointment\Infrastructure\Livewire\Appointment\Forms\AppointmentForm;
use Src\Appointment\Application\Services\Appointment\V2\GetAllSlotAvailableService;
use Src\Appointment\Infrastructure\Livewire\Appointment\Traits\{WithCity, WithLocation};
use Illuminate\Support\Facades\Auth;

#[Title('- Actualizar turno')]
class AppointmentEditComponent extends AppointmentCreateComponent
{
    public bool $editMode = true;
    public AppointmentForm $appointmentForm;
    public bool $puedeEditarHorario = false;
    public ?string $valorAnterior = null;
    public function mount($appointment = null)
    {
        $getAppointment = app(AppointmentGetService::class);
        $data =  $getAppointment->execute($appointment, ['platform'], isModel: false);

        /*if ($data->getStatus() !== 'pendiente') {
            return redirect()->route('appointment.me')
                ->with('error', 'El turno ya fue ya no se puede modificar');
        }*/

        // ✅ Verifica el rol
        $user = Auth::user();
        if ($user->hasRole('administrador') || $user->hasRole('super-admin')) {
            $this->puedeEditarHorario = true;
            $this->dispatch('disabled-date', ['disabled' => !$this->puedeEditarHorario]);
        }

        $this->platforms = Platform::where('location_id', $data->getPlatformId())->get()->toArray();

        // 🔒 Solo deshabilita fecha si no puede editar
        

       $this->appointmentForm->setEdit($data);

// 🟡 Guarda antes de perderlo
$this->valorAnterior = $this->appointmentForm->start_time;

$this->changeDate(app(GetAllSlotAvailableService::class));
    }
    public function render()
    {
        return view('appointments.livewire.create-component');
    }
    public function questionEdit()
    {
        $this->appointmentForm->validate();
        LivewireAlert::title('¿Desea actualizar el turno?')
            ->asConfirm()
            ->withConfirmButton('Actualizar')
            ->withDenyButton('Cancelar')
            ->onConfirm('updateAppointment')
            ->show();
    }

    #[On('updateAppointment')]
    public function updateAppointment()
    {
        DB::beginTransaction();
        try {
            $this->appointmentForm->validate();

            // Validar localidad
            if (empty($this->appointmentForm->location_id)) {
                LivewireAlert::title('Debe seleccionar una localidad.')
                    ->warning()->toast()->position('top-end')->show();
                DB::rollBack();
                return;
            }

            // Validar fecha
            if (empty($this->appointmentForm->date)) {
                LivewireAlert::title('Debe seleccionar una fecha.')
                    ->warning()->toast()->position('top-end')->show();
                DB::rollBack();
                return;
            }

            // Validar horario
            if (
                !$this->appointmentForm->start_time || 
                trim($this->appointmentForm->start_time) === '' ||
                !$this->appointmentForm->end_time || 
                trim($this->appointmentForm->end_time) === ''
            ) {
                LivewireAlert::title('Debe seleccionar un horario válido.')
                    ->warning()->toast()->position('top-end')->show();
                DB::rollBack();
                return;
            }

            // Validar que exista al menos un producto
            if (empty($this->appointmentForm->products)) {
                LivewireAlert::title('Debe ingresar al menos un producto.')
                    ->warning()
                    ->toast()
                    ->position('top-end')
                    ->show();
                DB::rollBack();
                return;
            }

            // Validar que los campos del producto estén completos
            foreach ($this->appointmentForm->products as $i => $producto) {
                if (
                    empty(trim($producto['name'] ?? '')) ||
                    empty(trim($producto['sku_customer'] ?? '')) ||
                    empty(trim($producto['purchase_order'] ?? '')) ||
                    empty(trim($producto['market'] ?? '')) ||
                    empty($producto['quantity'])
                ) {
                    LivewireAlert::title("Todos los campos del producto en la fila " . ($i + 1) . " son obligatorios.")
                        ->warning()
                        ->toast()
                        ->position('top-end')
                        ->show();
                    DB::rollBack();
                    return;
                }
            }

            $this->appointmentForm->update();

            LivewireAlert::title('Turno actualizado correctamente')
                ->success()
                ->toast()
                ->position('top-end')
                ->show();
            DB::commit();
            $this->redirectRoute('appointment.me');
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
            LivewireAlert::title('Ocurrió un error al actualizar el turno, por favor intente nuevamente o contacte al administrador')
                ->error()
                ->toast()
                ->position('top-end')
                ->show();
        }
    }

}
