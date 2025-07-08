<?php

namespace Src\Appointment\Infrastructure\Livewire\Appointment\Components;

use Src\Shared\Infrastructure\Livewire\DataTableComponent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;
use Src\Appointment\Infrastructure\Eloquent\Models\Appointment\Appointment;
use Src\Shared\Infrastructure\View\Column;
use Src\Shared\Infrastructure\Modules\Table\Action;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;

class AppointmentIndexComponent extends DataTableComponent
{
    protected string $model = Appointment::class;

    public string $title = '- Todos los turnos';
    public string $titleList = 'Turnos agendados (Todos los clientes)';

    // 🔑 Solución al error de ambigüedad: prefijar ID principal
    public string $primaryKey = 'appointments.id';

    public function builder(Builder $query): Builder
    {
        return $query
            ->join('platforms as p', 'p.id', '=', 'appointments.platform_id')
            ->join('users as u', 'u.id', '=', 'appointments.user_id')
            ->select([
                'appointments.*',
                'p.name as platform_name',
                'u.name as user_name'
            ]);
    }

    public function columns(): array
{
    return [
    Column::make('ID', 'appointments.id'),

    // No aplicar búsqueda ni orden porque son alias de un JOIN
    Column::make('Cliente', 'u.name')->label(fn($record) => $record->user_name),
    Column::make('Andén', 'p.name')->label(fn($record) => $record->platform_name),

    Column::make('Fecha', 'appointments.date'),
    Column::make('Inicio', 'appointments.start_time'),
    Column::make('Fin', 'appointments.end_time'),

    Column::make('N° productos', 'products')
        ->class('text-center')
        ->label(fn($record) => count($record->products)),

    Column::make('Estado', 'appointments.status'),
];
}

    public function actions(): array
    {
        return [
            Action::make('Editar Turno')
                ->tooltip("Editar Turno")
                ->icon("fas fa-edit")
                ->color("warning")
                ->show(fn($record): bool => can('appointment.edit') && $record->status === 'pendiente')
                ->url(fn(Appointment $record): string => route('appointment.edit', $record->id)), // ✅ Corregido aquí

            Action::make('Eliminar Turno')
                ->tooltip("Eliminar Turno")
                ->icon("fas fa-trash")
                ->color("danger")
                ->show(fn($record): bool => can('appointment.delete') && $record->status === 'pendiente')
                ->event('questionDelete', fn(Appointment $record): string => $record->id), // ✅ match event name

            Action::make('Marcar Realizado')
                ->tooltip("Marcar como realizado")
                ->icon("fas fa-check")
                ->color("success")
                ->show(fn($record): bool => can('appointment.edit') && $record->status === 'pendiente')
                ->event('markDone', fn(Appointment $record): string => $record->id),

            Action::make('Desmarcar Realizado')
                ->tooltip("Desmarcar como realizado")
                ->icon("fas fa-undo")
                ->color("secondary")
                ->show(fn($record): bool => can('appointment.edit') && $record->status === 'realizado')
                ->event('unmarkDone', fn(Appointment $record): string => $record->id),
        ];
    }

    public function markDone(Appointment $record)
    {
        try {
            $record->update(['status' => 'realizado']);
            LivewireAlert::title('Turno marcado como realizado.')
            ->success()
            ->toast()
            ->position('top-end')
            ->show();
        } catch (\Throwable $e) {
            Log::error('Error al marcar turno como realizado', ['error' => $e->getMessage()]);
            LivewireAlert::title('No se pudo actualizar el estado.')
            ->error()
            ->toast()
            ->position('top-end')
            ->show();
        }
    }

    public function unmarkDone(Appointment $record)
    {
        try {
            $record->update(['status' => 'pendiente']);
            LivewireAlert::title('Turno desmarcado como realizado.')
                ->success()
                ->toast()
                ->position('top-end')
                ->show();
        } catch (\Throwable $e) {
            Log::error('Error al desmarcar turno como realizado', ['error' => $e->getMessage()]);
            LivewireAlert::title('No se pudo actualizar el estado.')
                ->error()
                ->toast()
                ->position('top-end')
                ->show();
        }
    }

    public function delete(Appointment $record)
    {
        try {
            $record->delete();
            LivewireAlert::title('Turno eliminado correctamente.')
            ->success()
            ->toast()
            ->position('top-end')
            ->show();
        } catch (\Throwable $e) {
            Log::error('Error al eliminar turno', ['error' => $e->getMessage()]);
            LivewireAlert::title('Error al eliminar el turno.')
            ->error()
            ->toast()
            ->position('top-end')
            ->show();
        }
    }

    public function questionDelete(Appointment $record)
    {
        LivewireAlert::title('¿Desea eliminar el turno?')
            ->asConfirm()
            ->confirmButtonText('Eliminar')
            ->denyButtonText('Cancelar')
            ->onConfirm('delete', ['id' => $record->id])
            ->show();
    }
}
