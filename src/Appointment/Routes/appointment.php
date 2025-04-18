<?php

use Illuminate\Support\Facades\Route;
use Src\Appointment\Infrastructure\Livewire\Appointment\Components\AppointmentCreateComponent;

Route::name('appointment.')
    ->middleware(['web', 'auth', 'permission:appointment.module'])
    ->prefix('appointment')
    ->group(function () {
        Route::get('/create', AppointmentCreateComponent::class)->name('create')->middleware('permission:appointment.create');
    });
