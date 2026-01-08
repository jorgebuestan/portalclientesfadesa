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

    public ?string $fechaDesde = null;
    public ?string $fechaHasta = null;

    public ?string $filterView = 'appointments.livewire.filters.appointment-date-filter';

    // Modal de detalle
    public bool $showDetailModal = false;
    public ?Appointment $appointmentDetail = null;
    public ?string $appointmentClientName = null;
    public ?string $appointmentClientLastname = null;
    public ?string $appointmentClientEmpresa = null;
    public ?string $appointmentClientUsername = null;

    public array $draftOrden = [];          // [appointment_id => '702000124']
    public array $draftMotivo = [];         // [appointment_id => 'error|stock|cliente|otro']
    public array $draftMotivoDetalle = [];  // [appointment_id => 'texto si es otro']

    // 🔑 Solución al error de ambigüedad: prefijar ID principal
    public string $primaryKey = 'appointments.id';

    public function header(): array
    {
        return [
            'modals' => [
                'appointments.livewire.modals.appointment-detail',
            ],
            'breadcrumbs' => [
                ['title' => 'Agendamientos', 'icon' => 'fa-calendar', 'active' => false],
                ['title' => 'Turnos agendados por Clientes', 'icon' => 'fa-list', 'active' => true],
            ],
        ];
    }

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
            'u.empresa as user_empresa',
            't.nombre as transportist_name',
        ])

        // ✅ FILTRO POR FECHAS (sirve si date es DATE o DATETIME)
        ->when($this->fechaDesde, function ($q) {
            $q->where('appointments.date', '>=', $this->fechaDesde . ' 00:00:00');
        })
        ->when($this->fechaHasta, function ($q) {
            $q->where('appointments.date', '<=', $this->fechaHasta . ' 23:59:59');
        })

        ->orderByDesc('appointments.date')        // ✅ fecha más reciente primero
        ->orderByDesc('appointments.start_time')  // ✅ si hay varios en el mismo día
        ->orderByDesc('appointments.id');         // ✅ desempate final
}

    public function columns(): array
    {
        Log::debug('Columnas activas:', ['user' => auth()->user()?->getRoleNames(), 'orden_despacho' => true]);
        return [
            //Column::make('ID', 'appointments.id'),

            // No aplicar búsqueda ni orden porque son alias de un JOIN
            Column::make('Empresa', 'u.empresa')
                ->label(fn($record) => (string)($record->user_empresa ?? '-')),
            Column::make('Andén', 'p.name')->label(fn($record) => $record->platform_name),
            //Column::make('Código', 'appointments.codigo'),

            
            Column::make('Fecha', 'appointments.date'),

            Column::make('Check-In', 't.nombre') // <- columna real
                ->label(fn($record) => $record->transportist_name ? 'Sí' : 'No'),

            Column::make('Inicio', 'appointments.start_time'),
            Column::make('Fin', 'appointments.end_time'),

            Column::make('N° productos', 'products')
                ->class('text-center')
                ->label(fn($record) => count($record->products)),

            /*Column::make('Orden de Despacho', 'appointments.orden_despacho')
                ->label(function ($record) {
                    if (auth()->user()?->hasRole(['administrador', 'super-admin'])) {
                        return '<input type="text" 
                                    class="form-control"
                                    value="'.e($record->orden_despacho).'"
                                    wire:change=\'actualizarOrdenDespacho('.$record->id.', $event.target.value)\' />';
                    } else {
                        return e($record->orden_despacho ?? '-');
                    }
                }), */

            Column::make('Orden de Despacho', 'appointments.orden_despacho')
    ->label(function ($record) {

        if (!auth()->user()?->hasRole(['administrador', 'super-admin'])) {
            return e($record->orden_despacho ?? '-');
        }

        $id = (int) $record->id;

        $original = (string) ($record->orden_despacho ?? '');
        $current  = (string) ($this->draftOrden[$id] ?? $original);

        $changed  = $current !== $original;

        // ✅ Regla: solo pedir motivo si YA existía una orden en BD
        $tieneOrdenPrev = trim($original) !== '';

        $html = '
            <div class="d-flex flex-column gap-2" style="min-width:240px">

                <input type="text"
                    class="form-control"
                    value="'.e($current).'"
                    wire:change="setOrdenDraft('.$id.', $event.target.value)"
                />
        ';

        if ($changed) {

            // ✅ Solo mostrar el motivo si NO es la primera vez
            if ($tieneOrdenPrev) {
                $html .= '
                    <select class="form-control" wire:model="draftMotivo.'.$id.'">
                        <option value="">-- Razón del cambio --</option>
                        <option value="error">Error</option>
                        <option value="stock">Stock</option>
                        <option value="cliente">Cliente</option>
                        <option value="otro">Otro</option>
                    </select>
                ';
            }

            $html .= '
                <div class="d-flex gap-2 w-100">
                    <button type="button"
                        class="btn btn-sm btn-primary flex-fill"
                        wire:click="guardarOrdenDespacho('.$id.')"
                    >
                        Guardar
                    </button>

                    <button type="button"
                        class="btn btn-sm btn-light flex-fill"
                        wire:click="cancelarOrdenDespacho('.$id.')"
                    >
                        Cancelar
                    </button>
                </div>
            ';
        }

        $html .= '</div>';

        return $html;
    }),

    Column::make('Razón cambio', 'appointments.orden_despacho_motivo')
    ->label(function ($record) {
        $m = $record->orden_despacho_motivo ?? '';
        $d = $record->orden_despacho_motivo_detalle ?? '';

        if (!$m) return '-';

        if ($m === 'otro' && $d) {
            return e("Otro: $d");
        }

        return e(ucfirst($m));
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
                            $record->status != 'despachado'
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

                    Action::make('Ver')
                        ->tooltip('Ver detalle del agendamiento')
                        ->icon('fas fa-eye')
                        ->color('info')
                        ->event('showDetails', fn(Appointment $record): string => $record->id),
                ];
    }

    /*
    public function showDetails(string $id): void
    {
        $this->appointmentDetail = Appointment::with(['platform'])->findOrFail((int)$id);

        // Nombre de cliente (sin relación user() en Appointment)
        $this->appointmentClientName = null;
        if (isset($this->appointmentDetail->user_id)) {
            $this->appointmentClientName = \DB::table('users')
                ->where('id', $this->appointmentDetail->user_id)
                ->value('name');
        }

        if (isset($this->appointmentDetail->user_id)) {
            $this->appointmentClientLastname = \DB::table('users')
                ->where('id', $this->appointmentDetail->user_id)
                ->value('lastname');
        }

        if (isset($this->appointmentDetail->user_id)) {
            $this->appointmentClientEmpresa = \DB::table('users')
                ->where('id', $this->appointmentDetail->user_id)
                ->value('empresa');
        }

        if (isset($this->appointmentDetail->user_id)) {
            $this->appointmentClientUsername = \DB::table('users')
                ->where('id', $this->appointmentDetail->user_id)
                ->value('username');
        }

        $this->showDetailModal = true;
    }
    */

    public function showDetails(string $id): void
{
    // 🔹 Cargar appointment + platform + transportist
    $this->appointmentDetail = Appointment::with([
        'platform',
        'transportist'
    ])->findOrFail((int) $id);

    // =========================
    // CLIENTE (lo dejas IGUAL)
    // =========================
    $this->appointmentClientName = null;
    $this->appointmentClientLastname = null;
    $this->appointmentClientEmpresa = null;
    $this->appointmentClientUsername = null;

    if ($this->appointmentDetail->user_id) {

        $user = \DB::table('users')
            ->where('id', $this->appointmentDetail->user_id)
            ->first();

        if ($user) {
            $this->appointmentClientName     = $user->name;
            $this->appointmentClientLastname = $user->lastname;
            $this->appointmentClientEmpresa  = $user->empresa;
            $this->appointmentClientUsername = $user->username;
        }
    }

    $this->showDetailModal = true;
}

    public function closeDetailModal(): void
    {
        $this->reset(['showDetailModal', 'appointmentDetail', 'appointmentClientName', 'appointmentClientLastname', 'appointmentClientEmpresa', 'appointmentClientUsername']);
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

    public function cancelarOrdenDespacho(int $id): void
    {
        // valor original de BD
        $original = (string) Appointment::whereKey($id)->value('orden_despacho');

        unset($this->draftOrden[$id], $this->draftMotivo[$id], $this->draftMotivoDetalle[$id]);

        // reset visual del input
        $this->dispatch('resetOrdenDespachoInput', id: $id, value: $original);
    }

    public function guardarOrdenDespacho(int $id): void
    {
        if (!auth()->user()?->hasRole(['administrador', 'super-admin'])) {
            abort(403);
        }

        $appointment = Appointment::find($id);

        if (!$appointment) {
            LivewireAlert::title('No se encontró el turno.')
                ->error()->toast()->position('top-end')->show();
            return;
        }

        $original = (string)($appointment->orden_despacho ?? '');
        $nuevo    = (string)($this->draftOrden[$id] ?? $original);

        if ($nuevo === $original) {
            $this->cancelarOrdenDespacho($id);
            return;
        }

        // ✅ Solo pedir motivo si ya existía orden antes
        $tieneOrdenPrev = trim($original) !== '';

        $motivo  = $this->draftMotivo[$id] ?? '';
        $detalle = $this->draftMotivoDetalle[$id] ?? null;

        if ($tieneOrdenPrev) {
            if ($motivo === '') {
                LivewireAlert::title('Debes seleccionar la razón del cambio.')
                    ->warning()->toast()->position('top-end')->show();
                return;
            }
        } else {
            // Primera vez: NO guardes motivo
            $motivo  = null;
            $detalle = null;
        }

        $appointment->orden_despacho = $nuevo;

        if ($appointment->status !== 'despachado') {
            $appointment->status = $nuevo === '' ? 'pendiente' : 'en proceso';
        }

        // ✅ Guardar motivo solo si aplica
        $appointment->orden_despacho_motivo = $tieneOrdenPrev ? $motivo : null;
        $appointment->orden_despacho_motivo_detalle = ($tieneOrdenPrev && $motivo === 'otro') ? $detalle : null;

        $appointment->save();

        $this->cancelarOrdenDespacho($id);

        LivewireAlert::title('Orden de despacho actualizada.')
            ->success()->toast()->position('top-end')->show();
    }

    public function setOrdenDraft(int $id, $value): void
    {
        $this->draftOrden[$id] = (string) $value;
    }

    public function setMotivoDetalleDraft(int $id, $value): void
    {
        $this->draftMotivoDetalle[$id] = (string) $value;
    }

    public function updatedFechaDesde(): void
    {
        $this->resetPage();
    }

    public function updatedFechaHasta(): void
    {
        $this->resetPage();
    }

    public function limpiarRango(): void
{
    $this->fechaDesde = null;
    $this->fechaHasta = null;
    $this->resetPage(); // si tu DataTable pagina
}

public function setRango(string $tipo): void
{
    $hoy = now()->toDateString(); // YYYY-MM-DD

    switch ($tipo) {
        case 'hoy':
            $this->fechaDesde = $hoy;
            $this->fechaHasta = $hoy;
            break;

        case 'semana':
            $this->fechaDesde = now()->subDays(6)->toDateString();
            $this->fechaHasta = $hoy;
            break;

        case '4semanas':
            $this->fechaDesde = now()->subDays(27)->toDateString();
            $this->fechaHasta = $hoy;
            break;

        case 'mes':
            $this->fechaDesde = now()->startOfMonth()->toDateString();
            $this->fechaHasta = now()->endOfMonth()->toDateString();
            break;

        case 'mes_anterior':
            $this->fechaDesde = now()->subMonthNoOverflow()->startOfMonth()->toDateString();
            $this->fechaHasta = now()->subMonthNoOverflow()->endOfMonth()->toDateString();
            break;

        case 'anio':
            $this->fechaDesde = now()->subYear()->toDateString();
            $this->fechaHasta = $hoy;
            break;
    }

    $this->resetPage();
}
}
