<?php

namespace Src\Appointment\Infrastructure\Livewire\Appointment\Components;

use Src\Shared\Infrastructure\Livewire\DataTableComponent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;
use Src\Appointment\Infrastructure\Eloquent\Models\Appointment\Appointment;
use Src\Shared\Infrastructure\View\Column;
use Src\Shared\Infrastructure\Modules\Table\Action;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Illuminate\Support\Str;

class AppointmentIndexComponent extends DataTableComponent
{
    protected string $model = Appointment::class;

    public string $title = '- Turnos agendados por Clientes';
    public string $titleList = 'Turnos agendados por Clientes';

    // 🔑 Solución al error de ambigüedad: prefijar ID principal
    public string $primaryKey = 'appointments.id';

    public function builder(Builder $query): Builder
    {
        return $query
            ->join('platforms as p', 'p.id', '=', 'appointments.platform_id')
            ->join('users as u', 'u.id', '=', 'appointments.user_id')
            ->leftJoin('transportists as t', 't.codigo', '=', 'appointments.codigo')
            ->select([
                'appointments.*', 
                'p.name as platform_name',
                'u.name as user_name',
                't.nombre as transportist_name',
            ]);
    }

    public function columns(): array
    {
        Log::debug('Columnas activas:', ['user' => auth()->user()?->getRoleNames(), 'orden_despacho' => true]);
        return [
            Column::make('ID', 'appointments.id'),

            // No aplicar búsqueda ni orden porque son alias de un JOIN
            Column::make('Cliente', 'u.name')->label(fn($record) => $record->user_name),
            Column::make('Andén', 'p.name')->label(fn($record) => $record->platform_name),
            Column::make('Código', 'appointments.codigo'),

            Column::make('Check-In', 't.nombre') // <- columna real
                ->label(fn($record) => $record->transportist_name ? 'Sí' : 'No'),

            Column::make('Fecha', 'appointments.date'),
            Column::make('Inicio', 'appointments.start_time'),
            Column::make('Fin', 'appointments.end_time'),

            Column::make('N° productos', 'products')
                ->class('text-center')
                ->label(fn($record) => count($record->products)),

            Column::make('Orden de Despacho', 'appointments.orden_despacho')
                ->label(function ($record) {
                    if (auth()->user()?->hasRole(['administrador', 'super-admin'])) {
                        return '<input type="text" 
                                    class="form-control"
                                    value="'.e($record->orden_despacho).'"
                                    wire:change=\'actualizarOrdenDespacho('.$record->id.', $event.target.value)\' />';
                    } else {
                        return e($record->orden_despacho ?? '-');
                    }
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

    protected $listeners = ['actualizarOrdenDespacho'];

    public function actualizarOrdenDespacho($id, $valor)
    {
        if (!auth()->user()?->hasRole(['administrador', 'super-admin'])) {
            abort(403);
        }

        $appointment = \Src\Appointment\Infrastructure\Eloquent\Models\Appointment\Appointment::find($id);

        if ($appointment) {
            $appointment->orden_despacho = $valor;

            // Solo cambia el estado si no está ya como despachado
            if ($appointment->status !== 'despachado') {
                $appointment->status = $valor === '' ? 'pendiente' : 'en proceso';
            }

            $appointment->save();

            LivewireAlert::title('Orden de despacho actualizada.')
                ->success()
                ->toast()
                ->position('top-end')
                ->show();
        } else {
            LivewireAlert::title('No se encontró el turno.')
                ->error()
                ->toast()
                ->position('top-end')
                ->show();
        }
    }

    public function actions(): array
    {
        return [

                    Action::make('Editar Turno')
                        ->tooltip("Editar Turno")
                        ->icon("fas fa-edit")
                        ->color("warning")
                        ->show(fn($record): bool =>
                            auth()->user()?->hasRole(['super-admin', 'administrador']) &&
                            $record->status === 'pendiente'
                        )
                        ->url(fn(Appointment $record): string => route('appointment.edit', $record->id)),

                    Action::make('Eliminar Turno')
                        ->tooltip("Eliminar Turno")
                        ->icon("fas fa-trash")
                        ->color("danger")
                        ->show(fn($record): bool =>
                            auth()->user()?->hasRole(['super-admin', 'administrador']) &&
                            $record->status === 'pendiente'
                        )
                        ->event('questionDelete', fn(Appointment $record): string => $record->id),

                    Action::make('Marcar Realizado')
                        ->tooltip("Marcar como despachado")
                        ->icon("fas fa-check")
                        ->color("success")
                        ->show(fn($record): bool =>
                            auth()->user()?->hasRole('logistica') &&
                            $record->status === 'en proceso' &&
                            !is_null($record->transportist_name)
                        )
                        ->event('markDone', fn(Appointment $record): string => $record->id),

                    Action::make('Desmarcar Realizado')
                        ->tooltip("Desmarcar como despachado")
                        ->icon("fas fa-undo")
                        ->color("secondary")
                        ->show(fn($record): bool =>
                            auth()->user()?->hasRole('logistica') &&
                            $record->status === 'despachado' &&
                            !is_null($record->transportist_name)
                        )
                        ->event('unmarkDone', fn(Appointment $record): string => $record->id),
                ];
    }

    public function markDone(Appointment $record)
    {
        try {
            $record->update(['status' => 'despachado']);
            LivewireAlert::title('Turno marcado como despachado.')
            ->success()
            ->toast()
            ->position('top-end')
            ->show();
        } catch (\Throwable $e) {
            Log::error('Error al marcar turno como despachado', ['error' => $e->getMessage()]);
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
            $record->update(['status' => 'en proceso']);
            LivewireAlert::title('Turno desmarcado como despachado.')
                ->success()
                ->toast()
                ->position('top-end')
                ->show();
        } catch (\Throwable $e) {
            Log::error('Error al desmarcar turno como despachado', ['error' => $e->getMessage()]);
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
