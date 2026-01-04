<?php

namespace Src\Users\Infrastructure\Livewire;

use App\Models\User;
use Src\Shared\Infrastructure\View\Column;
use Src\Shared\Infrastructure\Modules\Table\Action;
use Src\Shared\Infrastructure\Livewire\DataTableComponent;

class UsersComponent extends DataTableComponent
{
    public $title = '- Lista de Usuarios';
    public $titleList = 'Usuarios';
    protected $model = User::class;
    public string $placeholderSearch = 'Buscar Usuario..';
    public ?string $status = '';
    public ?string $city = '';
    public ?string $role = '';
    public $roles = [];
    public function header(): array
    {
        return [
            'actions' => [
                Action::make('Crear Usuario')
                    ->icon("fas fa-plus-circle")
                    ->color("primary")
                    ->show(can('users.create'))
                    ->url(route('users.create')),
                // Action::make('XLS')
                //     ->icon("fas fa-file-excel")
                //     ->color("success")
                //     ->event("exportXls"),
            ],
            'breadcrumbs' => [
                array('title' => 'Usuarios', 'icon' => 'fa-list', 'active' => true),
            ],
            'modals' => [],
        ];
    }
    public function with(): array
    {
        return [
            'roles'
        ];
    }
    public function actions(): array
    {
        return [
            Action::make('edit')
                ->tooltip("Editar Usuario")
                ->icon("fas fa-edit")
                ->color("warning")
                ->show(can('users.edit'))
                ->url(fn($record): string => route('users.edit', $record->id)),
        ];
    }
    public function columns(): array
    {
        return [
            Column::make('Nombres', 'name'),
            Column::make('Apellidos', 'lastname'),
            Column::make('Empresa', 'empresa'),
            Column::make('Correo electrónico', 'email'),
            Column::make('Teléfono', 'phone'),
            Column::make('Rol', 'roles')
                ->sortable(false)
                ->label(fn($record) => $record->roles->pluck('description')->implode(' , '))
                ->searcheable(false),
            Column::make('Estado', 'status')
                ->badge()
                ->class('capitalize')
                ->color(fn(string $state): string => match ($state) {
                    'activo' => 'primary',
                    default => 'danger',
                })
        ];
    }
}
