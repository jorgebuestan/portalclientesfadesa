<?php

use Illuminate\Support\Facades\Route;
use Src\Appointment\Infrastructure\Livewire\Appointment\Components\{AppointmentCreateComponent, MyAppointmentsComponent, AppointmentEditComponent};
use Src\Appointment\Infrastructure\Livewire\Appointment\Components\AppointmentIndexComponent;

Route::name('appointment.')
    ->middleware(['web', 'auth', 'permission:appointment.module'])
    ->prefix('appointment')
    ->group(function () {
        Route::get('/me', MyAppointmentsComponent::class)->name('me')->middleware('permission:appointment.me');
        Route::get('/create', AppointmentCreateComponent::class)->name('create')->middleware('permission:appointment.create');
        Route::get('/{appointment}/edit', AppointmentEditComponent::class)->name('edit')->middleware('permission:appointment.edit');
        Route::get('/', AppointmentIndexComponent::class)->name('index')->middleware('permission:appointment.index');
    });
