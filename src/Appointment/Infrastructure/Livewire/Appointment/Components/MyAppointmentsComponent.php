<?php

namespace Src\Appointment\Infrastructure\Livewire\Appointment\Components;

use Illuminate\Database\Eloquent\Builder;
use Src\Shared\Infrastructure\View\Column;
use Src\Shared\Infrastructure\Modules\Table\Action;
use Src\Shared\Infrastructure\Livewire\DataTableComponent;
use Src\Appointment\Infrastructure\Eloquent\Models\Appointment\Appointment;

class MyAppointmentsComponent extends DataTableComponent
{
    protected $model = Appointment::class;
    public string $title = '- Mis citas';
    public string $titleList = 'Mis citas agendadas';
    public function header(): array
    {
        return [
            'actions' => [
                Action::make('Crear Cita')
                    ->icon("fas fa-plus-circle")
                    ->color("primary")
                    ->show(can('appointment.create'))
                    ->url(route('appointment.create')),
            ],
            'breadcrumbs' => [
                array('title' => 'Agendamientos', 'icon' => 'fa-calendar', 'active' => false),
                array('title' => 'Mis citas', 'icon' => 'fa-list', 'active' => true),
            ],
            'modals' => [],
        ];
    }
    public function columns(): array
    {
        return [
            Column::make('ID', 'appointments.id'),
            Column::make('Anden', 'p.name'),
            Column::make('Fecha', 'date'),
            Column::make('Inicio', 'start_time'),
            Column::make('Fin', 'end_time'),
            Column::make('N° productos', 'products')
                ->searcheable(false)
                ->class('text-right')
                ->label(function ($record) {
                    return count($record->products);
                }),
        ];
    }

    public function builder(Builder $query): Builder
    {
        return $query
            ->join('platforms as p', 'p.id', '=', 'appointments.platform_id')
            ->where('user_id', auth('web')->user()->id);
    }
}
