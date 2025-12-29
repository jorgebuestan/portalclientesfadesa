<?php

namespace Src\Appointment\Application\Dtos;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapInputName(SnakeCaseMapper::class)]
#[MapOutputName(SnakeCaseMapper::class)]
class AppointmentDto extends Data
{
    public function __construct(
        public ?string $platformId = null,
        public ?string $date = null,
        public ?string $startTime = null,
        public ?string $endTime = null,
        public ?string $salidaCamion = null,
        public ?int $userId = null,

        public string $purchaseOrder = '',
        public string $skuCustomer = '',
        public string $market = '',
        public string $description = '',

        public string $transportCompany = '',
        public string $driverName = '',
        public string $driverDocument = '',
        public string $plate = '',
        public array $products = [],
        public string $observations = '',
        public ?string $orden_despacho = null,

    ) {}
}
