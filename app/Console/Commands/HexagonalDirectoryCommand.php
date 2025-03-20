<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Contracts\Console\PromptsForMissingInput;

class HexagonalDirectoryCommand extends Command implements PromptsForMissingInput
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'hexagonal:hexagonal-directory-command {module}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a hexagonal architecture directory structure';

    /**
     * Prompt for missing input arguments using the returned questions.
     *
     * @return array<string, string>
     */
    protected function promptForMissingArgumentsUsing(): array
    {
        return [
            'module' => 'Ingrese el nombre del modulo que desea generar',
        ];
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $module = $this->argument('module');
        $path = base_path('src/' . $module);
        $directories = [
            'Domain/Contracts/Repositories',
            'Domain/Entities',
            'Application/Services',
            'Application/Dtos',
            'Infrastructure/Eloquent/Mappers',
            'Infrastructure/Eloquent/Models',
            'Infrastructure/Eloquent/Repositories',
            'Infrastructure/Http/Controllers',
            'Infrastructure/Http/Requests',
            'Infrastructure/Database/Migrations',
            'Infrastructure/Database/Seeders',
            'Infrastructure/Database/Factories',
            'Routes',
            'Views',
        ];
        foreach ($directories as $directory) {
            $fullPath = $path . DIRECTORY_SEPARATOR . $directory;
            if (!file_exists($fullPath)) {
                mkdir($fullPath, 0777, true);
            }
        }
    }
}
