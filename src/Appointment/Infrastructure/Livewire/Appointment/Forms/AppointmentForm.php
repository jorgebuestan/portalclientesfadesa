<?php

namespace Src\Appointment\Infrastructure\Livewire\Appointment\Forms;

use Livewire\Form;
use Livewire\Attributes\Validate;
use Src\Appointment\Application\Dtos\AppointmentDto;
use Src\Appointment\Application\Services\Appointment\AppointmentStoreService;

class AppointmentForm extends Form
{
    #[Validate(rule: 'required', message: 'La ubicación es requerida')]
    public string $location_id = '';
    #[Validate(rule: 'required', message: 'El anden es requerido')]
    public string $platform_id = '';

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
}
