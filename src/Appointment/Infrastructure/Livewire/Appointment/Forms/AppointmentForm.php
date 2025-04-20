<?php

namespace Src\Appointment\Infrastructure\Livewire\Appointment\Forms;

use Livewire\Form;

class AppointmentForm extends Form
{
    public string $location_id = '';
    public string $platform_id = '';
    public string $date = '';
    public string $start_time = '';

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
}
