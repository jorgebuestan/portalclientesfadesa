<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Storage;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        foreach (Storage::disk('src')->directories() as  $module) {
            if (Storage::disk('src')->exists("$module/Domain") || $module != 'Shared') {
                foreach (Storage::disk('src')->allFiles("$module/Domain/Contracts") as $file) {
                    $base = 'Src\\';
                    $repositoryName = dirname($file) . '' . '/Eloquent' . basename($file, '.php');
                    $classContract = $base . str_replace(['/', '.php'], ['\\', ''], $file);
                    $classEloquent = $base . str_replace(['/', '.php', 'Domain\Contracts'], ['\\', '', 'Infrastructure\Eloquent'], $repositoryName);
                    $this->app->bind($classContract, $classEloquent);
                }
            }
        }
    }
}
