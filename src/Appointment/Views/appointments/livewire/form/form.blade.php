<div>
    <x-ui.card-form title="Agendamiento de turno" description="Aquí podrás agendar tu turno"
        icon="fad fa-calendar-check">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <x-select2 label="Seleccione localidad" id="locationSelect" required wire:model="appointmentForm.location_id"
                wire:change='changeLocation' error="appointmentForm.location_id">
                <option value="" selected>-- Seleccionar --</option>
                @foreach ($locations as $location)
                    <option value="{{ $location->id }}">{{ $location->city->name }} - {{ $location->name }}</option>
                @endforeach
            </x-select2>
            <x-select label="Seleccione anden" id="andemForm" required wire:model.live="appointmentForm.platform_id"
                wire:change="$dispatch('disabled-date', { disabled: false })" error="appointmentForm.platform_id">
                <option value="" selected>-- Seleccionar --</option>
                @foreach ($platforms as $platform)
                    <option value="{{ $platform['id'] }}">{{ $platform['name'] }}</option>
                @endforeach
            </x-select>
            <x-input wire:model="appointmentForm.date" label="Selecione fecha" type="date" disabled
                wire:change='changeDate' />
            <div>
                <x-ui.datepicker model="appointmentForm.date" wire:change='changeDate'
                    enabled="appointmentForm.platform_id" label="Seleccione fecha"></x-ui.datepicker>
            </div>
            <div class="md:col-span-2">
                <x-label>Seleccione horario</x-label>
                <div class="grid grid-cols-4 gap-4">
                    @foreach ($slots as $time)
                        <button @disabled($time['isOccupied']) @class([
                            'rounded-full btn ',
                            'bg-primary text-white' => $time['start'] == $appointmentForm->start_time,
                            'bg-danger text-white' => $time['isOccupied'],
                            'btn-outline-primary' => !$time['isOccupied'],
                        ])
                            wire:click='selectTime("{{ $time['start'] }}")'>{{ $time['start'] }}</button>
                    @endforeach
                </div>
            </div>
        </div>
    </x-ui.card-form>
    <x-ui.card-form title="Información de despacho" description="Aquí podrás agregar información de despacho"
        icon="fad fa-shipping-fast">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <x-input wire:model="appointmentForm.purchase_order" label="Orden de compra"
                error="appointmentForm.purchase_order" placeholder="Ingrese orden de compra" />
            <x-input wire:model="appointmentForm.sku_customer" label="SKU cliente" error="appointmentForm.sku_customer"
                placeholder="Ingrese SKU cliente" />
            <x-input wire:model="appointmentForm.market" label="Mercado" error="appointmentForm.market"
                placeholder="Mercado" />
            <div class="md:col-span-3">
                <x-input wire:model="appointmentForm.description" label="Descripción"
                    error="appointmentForm.description" placeholder="Descripción" />
            </div>
        </div>
    </x-ui.card-form>
    <x-ui.card-form title="Información de transporte"
        description="Aquí podrás agregar información de la compañia de transporte" icon="fad fa-truck">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <x-input wire:model="appointmentForm.transport_company" label="Compañia de transporte"
                error="appointmentForm.transport_company" placeholder="Ingrese nombre de la compañia" />
            <x-input wire:model="appointmentForm.driver_name" label="Nombre del conductor"
                error="appointmentForm.driver_name" placeholder="Ingrese nombre del conductor" />
            <x-input wire:model="appointmentForm.driver_document" label="Documento del conductor"
                error="appointmentForm.driver_document" placeholder="Ingrese documento del conductor"
                x-mask="9999999999" />
            <x-input wire:model="appointmentForm.plate" label="Placa" error="appointmentForm.plate"
                placeholder="Ingrese la placa" />
        </div>
    </x-ui.card-form>
</div>
@push('js')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endpush
