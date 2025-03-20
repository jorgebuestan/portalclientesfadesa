<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Contracts\Console\PromptsForMissingInput;

class CreateMigrationInModule extends Command implements PromptsForMissingInput
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'hexagonal:make-migration {module} {name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Prompt for missing input arguments using the returned questions.
     *
     * @return array<string, string>
     */
    protected function promptForMissingArgumentsUsing(): array
    {
        return [
            'module' => 'Ingrese el nombre del modulo que desea generar',
            'name' => 'Ingrese el nombre de la migracion que desea generar',
        ];
    }
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $module = $this->argument('module');
        $path = 'src/' . $module . '/Infrastructure/Database/Migrations';
        $name = $this->argument('name');
        $this->call('make:migration', ['name' => $name, '--path' => $path]);
    }
}
