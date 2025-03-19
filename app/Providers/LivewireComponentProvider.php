<?php

namespace App\Providers;

use Livewire\Livewire;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;

class LivewireComponentProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        foreach (Storage::disk('src')->directories() as $key => $module) {
            foreach (Storage::disk('src')->allFiles("{$module}/Infrastructure/Livewire") as $file) {
                $base = 'Src\\';
                $name = Str::snake(basename($file, '.php'), '-');
                $contractName = dirname($file) . '/' . basename($file, '.php');
                $classComponent = $base . str_replace(['/', '.php'], ['\\', ''],  $contractName);
                Livewire::component($name, $classComponent);
            }
        }
    }
}
