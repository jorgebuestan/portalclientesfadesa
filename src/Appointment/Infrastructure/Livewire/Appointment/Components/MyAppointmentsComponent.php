<?php

namespace Src\Appointment\Infrastructure\Livewire\Appointment\Components;

use Illuminate\Database\Eloquent\Builder;
use Src\Shared\Infrastructure\View\Column;
use Src\Shared\Infrastructure\Modules\Table\Action;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Src\Shared\Infrastructure\Livewire\DataTableComponent;
use Src\Appointment\Domain\Exceptions\AppointmentException;
use Src\Appointment\Infrastructure\Eloquent\Models\Appointment\Appointment;
use Src\Appointment\Application\Services\Appointment\AppointmentDeleteService;
use Illuminate\Support\Str;

class MyAppointmentsComponent extends DataTableComponent
{
    protected $model = Appointment::class;
    public string $title = '- Mis turnos';
    public string $titleList = 'Mis turnos agendados';

    // Modal de detalle
    public bool $showDetailModal = false;
    public ?Appointment $appointmentDetail = null;
    public ?string $appointmentClientName = null;
    public ?string $appointmentClientLastname = null;
    public ?string $appointmentClientEmpresa = null;
    public ?string $appointmentClientUsername = null;
    
    public function header(): array
    {
        return [
            'actions' => [
                Action::make('Crear turno')
                    ->icon("fas fa-plus-circle")
                    ->color("primary")
                    ->show(can('appointment.create'))
                    ->url(route('appointment.create')),
            ],
            'breadcrumbs' => [
                array('title' => 'Agendamientos', 'icon' => 'fa-calendar', 'active' => false),
                array('title' => 'Mis turnos', 'icon' => 'fa-list', 'active' => true),
            ],
            //'modals' => [],
            'modals' => [
                'appointments.livewire.modals.appointment-detail',
            ],
        ];
    }
    public function columns(): array
    {
        return [
            //Column::make('ID', 'appointments.id'),
            Column::make('Anden', 'p.name'),
            Column::make('Fecha', 'date'),
            Column::make('Inicio', 'start_time'),
            //Column::make('Fin', 'end_time'),
            Column::make('Hora de salida de camión', 'salida_camion'),
            Column::make('N° productos', 'products')
                ->searcheable(false)
                ->class('text-center')
                ->label(function ($record) {
                    return count($record->products);
                }),
            Column::make('Estado', 'appointments.status')
                ->class('capitalize text-center')
                ->label(function ($record) {
                    $state = $record->status;

                    $color = match ($state) {
                        'pendiente'   => 'warning',
                        'en proceso'  => 'info',
                        'despachado'  => 'success',
                        'cancelada'   => 'danger',
                        default       => 'secondary',
                    };

                    //return '<div wire:poll.15s><span class="badge badge-outline-' . $color . '">' . e(Str::ucfirst($state)) . '</span></div>';
                    return '<span class="badge badge-outline-' . $color . '">' . e(Str::ucfirst($state)) . '</span>';
                }),

        ];
    }
    public function actions(): array
    {
        return [
            Action::make('Editar Turno')
                ->tooltip("Editar Turno")
                ->icon("fas fa-edit")
                ->color("warning")
                ->show(fn($record): bool => can('appointment.edit') && $record->status == 'pendiente')
                ->url(fn(Appointment $record): string => route('appointment.edit', $record->id)),
            Action::make('Eliminar Turno')
                ->tooltip("Eliminar Turno")
                ->icon("fas fa-trash")
                ->color("danger")
                ->show(fn($record): bool => can('appointment.delete') && $record->status == 'pendiente')
                ->event('questionDelete', fn(Appointment $record): string => $record->id),

            Action::make('Ver')
                ->tooltip('Ver detalle del agendamiento')
                ->icon('fas fa-eye')
                ->color('info')
                ->event('showDetails', fn(Appointment $record): string => $record->id),
        ];
    }

    public function showDetails(string $id): void
    {
        $this->appointmentDetail = Appointment::with(['platform', 'user'])->findOrFail((int)$id);

        $this->appointmentClientName    = $this->appointmentDetail->user?->name;
        $this->appointmentClientLastname    = $this->appointmentDetail->user?->name;
        $this->appointmentClientEmpresa = $this->appointmentDetail->user?->empresa;
        $this->appointmentClientUsername = $this->appointmentDetail->user?->username;

        $this->showDetailModal = true;
    }

    public function closeDetailModal(): void
    {
        $this->reset(['showDetailModal', 'appointmentDetail', 'appointmentClientName', 'appointmentClientLastname', 'appointmentClientEmpresa', 'appointmentClientUsername']);
    }

    public function questionDelete(Appointment $record)
    {
        LivewireAlert::title('¿Desea eliminar la turno?')
            ->asConfirm()
            ->confirmButtonText('Eliminar')
            ->denyButtonText('Cancelar')
            ->onConfirm('deleteAppointment', ['id' => $record->id])
            ->show();
    }

    public function deleteAppointment($data, AppointmentDeleteService $appointmentDeleteService)
    {
        try {
            $appointmentDeleteService->execute($data['id']);
            LivewireAlert::title('Turno eliminada correctamente')
                ->success()
                ->toast()
                ->position('top-end')
                ->show();
        } catch (AppointmentException $th) {
            LivewireAlert::title($th->getMessage())
                ->error()
                ->toast()
                ->position('top-end')
                ->show();
        } catch (\Throwable $th) {
            LivewireAlert::title("Ocurrio un error al eliminar la turno, por favor intente nuevamente o contacte al administrador")
                ->error()
                ->toast()
                ->position('top-end')
                ->show();
        }
    }
    public function builder(Builder $query): Builder
    {
        return $query
            ->join('platforms as p', 'p.id', '=', 'appointments.platform_id')
            ->where('appointments.user_id', auth('web')->user()->id)
            ->orderByDesc('appointments.date')        // 📅 más reciente primero
            ->orderByDesc('appointments.start_time') // ⏰ desempate por hora
            ->orderByDesc('appointments.id');         // 🧩 desempate final
    }
}
