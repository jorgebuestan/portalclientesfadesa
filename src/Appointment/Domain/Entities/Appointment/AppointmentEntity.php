<?php

namespace Src\Appointment\Domain\Entities\Appointment;

use Carbon\Carbon;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;
use Spatie\LaravelData\Attributes\MapOutputName;
use Src\Appointment\Domain\Entities\PlatformEntity;

#[MapInputName(SnakeCaseMapper::class)]
#[MapOutputName(SnakeCaseMapper::class)]
class AppointmentEntity extends Data
{
    public function __construct(
        protected  int|null $id = null,
        protected ?string $platformId = null,
        protected ?string $date = null,
        protected ?string $startTime = null,
        protected ?string $endTime = null,
        public ?string $salidaCamion = null,
        protected ?int $userId = null,

        protected string $purchaseOrder = '',
        protected string $skuCustomer = '',
        protected string $market = '',
        protected string $description = '',

        protected string $transportCompany = '',
        protected string $driverName = '',
        protected string $driverDocument = '',
        protected string $plate = '',
        protected array $products = [],
        protected string $observations = '',
        protected string $status = '',
        protected ?string $orden_despacho = null,
        protected PlatformEntity|null $platform = null
    ) {}

    /**
     * Get the value of id
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Get the value of platformId
     */
    public function getPlatformId()
    {
        return $this->platformId;
    }

    /**
     * Get the value of date
     */
    public function getDate()
    {
        return $this->date;
    }


    /**
     * Get the value of date
     */
    public function getFullDate()
    {
        return dateFormat($this->date . ' ' . $this->startTime, 'Y-m-d H:i');
    }


    /**
     * Get the value of startTime
     */
    public function getStartTime()
    {
        return Carbon::parse($this->startTime)->format('H:i');
    }

    /**
     * Get the value of endTime
     */
    public function getEndTime()
    {
        return $this->endTime;
    }

    /**
     * Get the value of endTime
     */
    public function getSalidaCamion()
    {
        return $this->salidaCamion;
    }

    /**
     * Get the value of userId
     */
    public function getUserId()
    {
        return $this->userId;
    }

    /**
     * Get the value of purchaseOrder
     */
    public function getPurchaseOrder()
    {
        return $this->purchaseOrder;
    }

    /**
     * Get the value of skuCustomer
     */
    public function getSkuCustomer()
    {
        return $this->skuCustomer;
    }

    /**
     * Get the value of description
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * Get the value of market
     */
    public function getMarket()
    {
        return $this->market;
    }

    /**
     * Get the value of transportCompany
     */
    public function getTransportCompany()
    {
        return $this->transportCompany;
    }

    /**
     * Get the value of driverName
     */
    public function getDriverName()
    {
        return $this->driverName;
    }

    /**
     * Get the value of driverDocument
     */
    public function getDriverDocument()
    {
        return $this->driverDocument;
    }

    /**
     * Get the value of plate
     */
    public function getPlate()
    {
        return $this->plate;
    }

    /**
     * Get the value of products
     */
    public function getProducts()
    {
        return $this->products;
    }

    /**
     * Get the value of observations
     */
    public function getObservations()
    {
        return $this->observations;
    }

    /**
     * Get the value of status
     */
    public function getStatus()
    {
        return $this->status;
    }

    /**
     * Get the value of orden_despacho
     */
    public function getOrdenDespacho()
    {
        return $this->orden_despacho;
    }

    /**
     * Get the value of platform
     */
    public function getPlatform(): ?PlatformEntity
    {
        return $this->platform;
    }
}
