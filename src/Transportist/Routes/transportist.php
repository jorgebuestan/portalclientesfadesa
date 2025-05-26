<?php

use Illuminate\Support\Facades\Route;
use Src\Transportist\Infrastructure\Livewire\Transportist\Components\{TransportistCreateComponent};
use Src\Transportist\Infrastructure\Livewire\Transportist\Components\TransportistIndex;

Route::middleware('web')
    ->prefix('transportist')->name('transportist.')
    ->group(function () {
        Route::get('/create', TransportistCreateComponent::class)
             ->name('create'); // No se incluye middleware 'auth' ni permisos aquí
    });

// Rutas protegidas del módulo (requieren auth y permisos):
Route::middleware(['web', 'auth', 'permission:transportist.module'])
    ->prefix('transportist')->name('transportist.')
    ->group(function () {
        Route::get('/', TransportistIndex::class)
             ->name('index')
             ->middleware('permission:transportist.index');
        // ... otras rutas protegidas del módulo ...
    });