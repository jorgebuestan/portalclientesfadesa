<?php

namespace Src\Appointment\Domain\Entities;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapInputName(SnakeCaseMapper::class)]
#[MapOutputName(SnakeCaseMapper::class)]
class LocationEntity extends Data
{
    public function __construct(
        public  int|null $id = null,
        public  string $name,
        public  string $status,
    ) {}
}
