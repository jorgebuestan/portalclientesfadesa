<?php

namespace Src\Shared\Infrastructure\Exports;

use Maatwebsite\Excel\Concerns\WithProperties;

class ExportClass implements WithProperties
{
    public function properties(): array
    {
        return [
            'creator' => 'Toyocosta',
            'company' => 'Toyocosta',
        ];
    }
}
