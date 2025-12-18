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
use Src\Appointment\Application\Services\Appointment\V2\GetAllSlotAvailableService;
use Src\Appointment\Infrastructure\Livewire\Appointment\Traits\{WithCity, WithLocation};
use Illuminate\Validation\ValidationException;

#[Title('- Generar turno')]
class AppointmentCreateComponent extends Component
{
    use WithCity, WithLocation;
    public array $platforms = [];
    public array $slots = [];
    public bool $editMode = false;
    public AppointmentForm $appointmentForm;
    public bool $puedeEditarHorario = false;

    public function mount($appointment = null)
    {
        $this->appointmentForm->date = now()->format('Y-m-d');

        // Verifica si el usuario tiene permisos para editar horario
        $user = auth()->user();
        /*if ($user->hasRole('administrador') || $user->hasRole('super-admin')) {
            $this->puedeEditarHorario = true;
        }*/
    }
   public function render()
    {
        return view('appointments.livewire.create-component', [
            'puedeEditarHorario' => $this->puedeEditarHorario,
        ]);
    }
    #[On('changeLocation')]
    public function changeLocation($value, GetAllSlotAvailableService $service)
    {
        $this->platforms = Platform::where('location_id', $value)->get()->toArray();
        $this->appointmentForm->reset('platform_id',  'start_time');
        $this->slots = [];
        // $this->dispatch('disabled-date', ['disabled' => false]);
        $this->slots = toArray($service->execute($this->appointmentForm->location_id, $this->appointmentForm->date), true);
        $this->puedeEditarHorario = true;
        $this->dispatch('disabled-date', false);
    }
    #[On('changeDate')]
public function changeDate(GetAllSlotAvailableService $service)
{
    $slotsDto = $service->execute($this->appointmentForm->location_id, $this->appointmentForm->date);
    $this->slots = toArray($slotsDto, true);

    // 🟡 Aquí usamos el valor anterior para asegurar que esté visible
    if ($this->editMode && !$this->puedeEditarHorario && $this->valorAnterior) {
        $yaExiste = collect($this->slots)->contains(fn($s) => $s['start'] === $this->valorAnterior);

        if (!$yaExiste) {
            $this->slots[] = [
                'start' => $this->valorAnterior,
                'end' => $this->appointmentForm->end_time,
                'isOccupied' => false,
                'blocked' => false,
                'andensAvailable' => [],
            ];
        }

        // 🔁 Asegura que se mantenga visible
        $this->appointmentForm->start_time = $this->valorAnterior;
    }
}
    public function selectTime($startTime, $endTime, $platformId)
    {
        $this->appointmentForm->start_time = $startTime;
        $this->appointmentForm->end_time = $endTime;
        $this->appointmentForm->platform_id = json_decode($platformId)[0];
    }
    public function questionStore()
    {
        $this->appointmentForm->validate();
        LivewireAlert::title('¿Desea registrar el turno?')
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
           $allowedUnits = ['cajas', 'kilos', 'litros', 'pallets', 'paquetes', 'toneladas', 'ts', 'unidades'];

            foreach ($this->appointmentForm->products as $i => $producto) {
                $name           = trim($producto['name'] ?? '');
                $sku            = trim($producto['sku_customer'] ?? '');
                $po             = trim($producto['purchase_order'] ?? '');
                $market         = trim($producto['market'] ?? '');
                $quantity       = $producto['quantity'] ?? null;
                $unitRaw        = $producto['unit'] ?? '';
                $unit           = trim(is_string($unitRaw) ? $unitRaw : '');

                if (
                    $name === '' ||
                    $sku === '' ||
                    $po === '' ||
                    $market === '' ||
                    empty($quantity) ||
                    !in_array($unit, $allowedUnits, true)
                ) {
                    LivewireAlert::title('Todos los campos del producto son obligatorios.')
                        ->warning()
                        ->toast()
                        ->position('top-end')
                        ->show();
                    DB::rollBack();
                    return;
                }
            }

            $this->appointmentForm->store();

            LivewireAlert::title('Turno creado correctamente')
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
            LivewireAlert::title('Ocurrió un error al crear el turno, por favor intente nuevamente o contacte al administrador')
                ->error()
                ->toast()
                ->position('top-end')
                ->show();
        }
    }

    public function updatedAppointmentFormDate($value): void
{
    // si no hay localidad seleccionada, no hay nada que calcular
    if (empty($this->appointmentForm->location_id)) {
        $this->slots = [];
        return;
    }

    $service = app(\Src\Appointment\Application\Services\Appointment\V2\GetAllSlotAvailableService::class);

    $this->slots = toArray(
        $service->execute($this->appointmentForm->location_id, $this->appointmentForm->date),
        true
    );
}
}