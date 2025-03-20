<?php

namespace Src\Users\Infrastructure\Livewire\Partials;

use Livewire\Attributes\On;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Src\Users\Infrastructure\Livewire\Forms\UserForm;

trait UseCreateUser
{
    public UserForm $userForm;
    public array $roles = [];

    public function mountUseCreateUser()
    {
        $this->roles = Role::get()->toArray();
    }
    public function questionStore()
    {
        $this->userForm->validate();
        LivewireAlert::title('¿Desea registrar el usuario?')
            ->asConfirm()
            ->withConfirmButton('Registrar')
            ->withDenyButton('Cancelar')
            ->onConfirm('store')
            ->show();
    }
    #[On('store')]
    public function store()
    {
        $this->userForm->validate();
        DB::beginTransaction();
        try {
            $this->userForm->store();
            $this->userForm->reset();
            LivewireAlert::title('Usuario creado correctamente')
                ->success()
                ->toast()
                ->position('top-end')
                ->show();
            DB::commit();
            $this->redirectRoute('users.index');
        } catch (\Throwable $th) {
            DB::rollBack();
            LivewireAlert::title('Ocurrió un error al crear el usuario')
                ->error()
                ->toast()
                ->position('top-end')
                ->show();
        }
    }
    public function questionEdit()
    {
        $this->userForm->validate();
        LivewireAlert::title('¿Desea editar el usuario?')
            ->asConfirm()
            ->withConfirmButton('Editar')
            ->withDenyButton('Cancelar')
            ->onConfirm('edit')
            ->show();
    }

    public function resetAllModal()
    {
        $this->userForm->reset();
        $this->userForm->clearValidation();
        $this->showModal = false;
        $this->editMode = true;
    }
    public function closeModal()
    {
        $this->userForm->reset();
        $this->userForm->clearValidation();
        $this->showModal = false;
        $this->editMode = false;
    }
    #[On('edit')]
    public function edit()
    {
        $this->userForm->validate();
        $this->userForm->update();
        DB::beginTransaction();
        try {
            LivewireAlert::title('Usuario editado correctamente')
                ->success()
                ->toast()
                ->position('top-end')
                ->show();
            DB::commit();
            $this->redirectRoute('users.index');
        } catch (\Throwable $th) {
            DB::rollBack();
            LivewireAlert::title('Ocurrió un error al editar el usuario')
                ->error()
                ->toast()
                ->position('top-end')
                ->show();
        }
    }
}
