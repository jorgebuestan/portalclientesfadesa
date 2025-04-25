<?php

use Illuminate\Support\Facades\Route;
use Src\Appointment\Infrastructure\Livewire\Appointment\Components\{AppointmentCreateComponent, MyAppointmentsComponent, AppointmentEditComponent};

Route::name('appointment.')
    ->middleware(['web', 'auth', 'permission:appointment.module'])
    ->prefix('appointment')
    ->group(function () {
        Route::get('/me', MyAppointmentsComponent::class)->name('me')->middleware('permission:appointment.me');
        Route::get('/create', AppointmentCreateComponent::class)->name('create')->middleware('permission:appointment.create');
        Route::get('/{appointment}/edit', AppointmentEditComponent::class)->name('edit')->middleware('permission:appointment.edit');
    });
