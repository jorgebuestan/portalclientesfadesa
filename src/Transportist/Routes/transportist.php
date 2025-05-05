<?php

use Illuminate\Support\Facades\Route;
use Src\Transportist\Infrastructure\Livewire\Transportist\Components\{TransportistCreateComponent};
use Src\Transportist\Infrastructure\Livewire\Transportist\Components\TransportistIndex;

Route::name('transportist.')
    ->middleware(['web', 'auth', 'permission:transportist.module'])
    ->prefix('transportist')
    ->group(function () { 
        Route::get('/', TransportistIndex::class)->name('index')->middleware('permission:transportist.index');
        Route::get('/create', TransportistCreateComponent::class)->name('create')->middleware('permission:transportist.create');
    });