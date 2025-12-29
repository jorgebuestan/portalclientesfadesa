<?php

namespace Src\Appointment\Infrastructure\Livewire\Appointment\Forms;

use Illuminate\Support\Facades\App;
use Livewire\Form;
use Livewire\Attributes\Validate;
use Src\Appointment\Application\Dtos\AppointmentDto;
use Src\Appointment\Application\Services\Appointment\{AppointmentStoreService, AppointmentUpdateService};
use Src\Appointment\Domain\Entities\Appointment\AppointmentEntity;

class AppointmentForm extends Form
{
    public string $id = '';
    #[Validate(rule: 'required', message: 'La ubicación es requerida')]
    public string $location_id = '';
    #[Validate(rule: 'required', message: 'El anden es requerido')]
    public ?string $platform_id = null;

    #[Validate(rule: 'required', message: 'La fecha es requerida')]
    #[Validate(rule: 'date', message: 'La fecha no tiene un formato valido')]
    public string $date = '';

    #[Validate(rule: 'required', message: 'El horario es requerido')]
    public string $start_time = '';

    #[Validate(rule: 'required', message: 'El horario es requerido')]
    public string $end_time = '';

    //Información de despacho
    public string $purchase_order = '';
    public string $sku_customer = '';
    public string $market = '';
    public string $description = '';

    //Información de transporte
    public string $transport_company = '';
    public string $driver_name = '';
    public string $driver_document = '';
    public string $plate = '';
    public array $products = [];

    public string $observations = '';
    public string $orden_despacho = '';

    public function store()
    {
        $data = AppointmentDto::from(
            array_merge(
                $this->except('location_id'),
                ['user_id' => auth('web')->id()]
            )
        );
        $service = app(AppointmentStoreService::class);
        $service->execute($data);
    }

    /**
     * Establece los valores de la forma a partir de una entidad AppointmentEntity.
     *
     * @param AppointmentEntity $entity
     * @return void
     */
    public function setEdit(AppointmentEntity $entity)
    {
        $this->id = $entity->getId();
        $this->location_id = $entity->getPlatform()?->getLocationId();
        $this->platform_id = $entity->getPlatformId();
        $this->date = $entity->getFullDate();
        $this->start_time = $entity->getStartTime();
        $this->end_time = $entity->getEndTime();
        $this->salida_camion = $entity->getSalidaCamion();
        $this->purchase_order = $entity->getPurchaseOrder();
        $this->sku_customer = $entity->getSkuCustomer();
        $this->market = $entity->getMarket();
        $this->description = $entity->getDescription();
        $this->transport_company = $entity->getTransportCompany();
        $this->driver_name = $entity->getDriverName();
        $this->driver_document = $entity->getDriverDocument();
        $this->plate = $entity->getPlate();
        $this->products = $entity->getProducts();
        $this->observations = $entity->getObservations();
        $this->orden_despacho = $entity->getOrdenDespacho();
    }
    public function update()
    {
        $data = AppointmentDto::from(
            $this->except('location_id'),
        );
        $service = app(AppointmentUpdateService::class);
        $service->execute($this->id, $data);
    }
}
