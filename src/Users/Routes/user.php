<?php

use Illuminate\Support\Facades\Route;
use Src\Users\Infrastructure\Livewire\{UsersComponent, UserCreateComponent, UserEditComponent};

Route::name('users.')
    ->middleware(['web', 'auth', 'permission:users.module'])
    ->prefix('users')
    ->group(function () {
        Route::get('/', UsersComponent::class)->name('index')->middleware('permission:users.index');
        Route::get('/create', UserCreateComponent::class)->name('create')->middleware('permission:users.create');
        Route::get('/{user}/edit', UserEditComponent::class)->name('edit')->middleware('permission:users.edit');
    });
