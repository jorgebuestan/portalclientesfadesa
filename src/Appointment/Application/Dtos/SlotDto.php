<?php

namespace Src\Appointment\Application\Dtos;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapInputName(SnakeCaseMapper::class)]
class SlotDto extends Data
{
    /**
     * SlotDto constructor.
     *
     * @param string $start The start time of the slot.
     * @param string $end The end time of the slot.
     * @param array<int> $andensAvailable List of available andens for the slot.
     * @param bool $blocked Indicates if the slot is blocked.
     * @param bool $isOccupied Indicates if the slot is occupied.
     */
    public function __construct(
        public string $start,
        public string $end,
        public array $andensAvailable = [],
        public bool $blocked = false,
        public bool $isOccupied = false
    ) {}

    public function isDisabled(): bool
    {
        return $this->blocked || $this->isOccupied;
    }
}
