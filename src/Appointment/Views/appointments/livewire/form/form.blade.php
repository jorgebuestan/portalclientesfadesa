<div x-data="appointmentForm">
    <x-ui.card-form title="Agendamiento de turno" description="Aquí podrás agendar tu turno"
        icon="fad fa-calendar-check">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <div class="md:col-span-2">
                <x-select2 label="Seleccione localidad" id="locationSelect" required
                    wire:model="appointmentForm.location_id" :disabled="$editMode  && !$puedeEditarHorario" wire:change='changeLocation'
                    error="appointmentForm.location_id">
                    <option value="" disabled>-- Seleccionar --</option>
                    @foreach ($locations as $location)
                        <option value="{{ $location->id }}" 
                                @selected($location->id == $appointmentForm->location_id)>
                            {{ $location->city->name }} - {{ $location->name }}
                        </option>
                    @endforeach
                </x-select2>
            </div>
            {{-- <x-select label="Seleccione anden" id="andemForm" required wire:model.live="appointmentForm.platform_id"
                :disabled="$editMode   && !$puedeEditarHorario" wire:change="$dispatch('disabled-date', { disabled: false })"
                error="appointmentForm.platform_id">
                <option value="" selected>-- Seleccionar --</option>
                @foreach ($platforms as $platform)
                    <option value="{{ $platform['id'] }}">{{ $platform['name'] }}</option>
                @endforeach
            </x-select> --}}
            <x-input wire:model="appointmentForm.date" label="Fecha selecionada" type="text"
                placeholder="Fecha selecionada" disabled error="appointmentForm.date" wire:change='changeDate' />
          
             @php
    $isDisabled = !$puedeEditarHorario ? 'true' : 'false';
@endphp  

@if (!$editMode || $puedeEditarHorario)
    <x-ui.datepicker 
    model="appointmentForm.date" 
    wire:change="changeDate"
    placeholder="Seleccione fecha" 
    min-date="{{ now()->format('Y-m-d') }}"
    label="Seleccione fecha"
    inline="true"
    :disabled="!$puedeEditarHorario" 
/>

            <div class="md:col-span-2">
                <x-label>Seleccione horario</x-label>
                <div class="grid grid-cols-4 gap-4">
                    @foreach ($slots as $time)
                        <button @disabled($time['isOccupied'] || $time['blocked'] || ($editMode && !$puedeEditarHorario)) @class([
                            'rounded-full btn ',
                            'bg-primary text-white' => \Carbon\Carbon::parse($time['start'])->format('H:i') === \Carbon\Carbon::parse($appointmentForm->start_time)->format('H:i'),
                            'bg-danger text-white' => $time['isOccupied'],
                            'btn-outline-primary' => !$time['isOccupied'],
                        ])
                            wire:click='selectTime("{{ $time['start'] }}", "{{ $time['end'] }}", "{{ json_encode($time['andensAvailable']) }}")'>{{ $time['start'] }}</button>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </x-ui.card-form>
    {{-- <x-ui.card-form title="Información de despacho" description="Aquí podrás agregar información de despacho"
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
    </x-ui.card-form> --}}
    <x-ui.card-form title="Información de productos" description="Aquí podrás agregar información de productos"
        icon="fad fa-boxes">
        <div>
            <x-button x-on:click.prevent="addProduct" class="my-2 btn-sm">
                <i class="fas fa-plus-circle"></i>
                Agregar producto
            </x-button>
            <div>
                @error('car.features')
                    <x-error>{{ $message }}</x-error>
                @enderror
            </div>
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th class="text-center">Orden de compra</th>
                        <th class="text-center">SKU Cliente</th>
                        <th class="text-center">Nombre</th>
                        <th class="text-center">Cantidad</th>
                        <th class="text-center">Unidad</th> 
                        <th class="text-center">Mercado</th>
                        <th class="text-center"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($appointmentForm->products as $feature)
                        <tr class="text-white-dark hover:text-black dark:hover:text-white-light/90 group">
                            <td class="text-primary">
                                <x-input wire:model="appointmentForm.products.{{ $loop->index }}.purchase_order"
                                    class="form-control-sm"
                                    error="appointmentForm.products.{{ $loop->index }}.purchase_order"
                                    placeholder="Orden de compra "></x-input>
                            </td>
                            <td class="text-primary">
                                <x-input wire:model="appointmentForm.products.{{ $loop->index }}.sku_customer"
                                    class="form-control-sm"
                                    error="appointmentForm.products.{{ $loop->index }}.sku_customer"
                                    placeholder="SKU Cliente "></x-input>
                            </td>
                            <td class="text-primary">
                                <x-input wire:model="appointmentForm.products.{{ $loop->index }}.name"
                                    class="form-control-sm" error="appointmentForm.products.{{ $loop->index }}.name"
                                    placeholder="Ingrese el nombre "></x-input>
                            </td>
                            <td class="text-primary">
                                <x-input wire:model="appointmentForm.products.{{ $loop->index }}.quantity"
                                    class="text-right form-control-sm" x-mask="999"
                                    error="appointmentForm.products.{{ $loop->index }}.quantity"
                                    placeholder="Ingrese el valor"></x-input>
                            </td>
                            <td class="text-primary">
                                <x-select
                                    wire:model="appointmentForm.products.{{ $loop->index }}.unit"
                                    class="form-control-sm"
                                    error="appointmentForm.products.{{ $loop->index }}.unit"
                                    required
                                >
                                    <option value="" disabled selected>-- Unidad --</option>
                                    <option value="kilos">Kilos</option>
                                    <option value="unidades">Unidades</option>
                                    <option value="cajas">Cajas</option>
                                    <option value="paquetes">Paquetes</option>
                                    <option value="toneladas">Toneladas</option>
                                    <option value="litros">Litros</option>
                                </x-select>
                            </td>
                            <td class="text-primary">
                                <x-input wire:model="appointmentForm.products.{{ $loop->index }}.market"
                                    class="text-right form-control-sm"
                                    error="appointmentForm.products.{{ $loop->index }}.market"
                                    placeholder="Mercado"></x-input>
                            </td>
                            <td class="mx-auto text-dark dark:text-white">
                                <x-button x-on:click.prevent="deleteProduct({{ $loop->index }})" color="info"
                                    class="mx-auto btn-sm">
                                    <i class="fas fa-trash"></i>
                                </x-button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-ui.card-form>

    {{-- <x-ui.card-form title="Información de transporte"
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
    </x-ui.card-form> --}}
    <x-ui.card-form title="Adicional" description="Información adicional del agendamiento" icon="fad fa-info">
        <x-textarea wire:model="appointmentForm.observations" label="Observaciones"
            error="appointmentForm.observations" />
    </x-ui.card-form>
</div>
@push('js')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endpush
@script
    <script>
        Alpine.data('appointmentForm', () => ({
            products: @entangle('appointmentForm.products').live,
            init() {

            },
            addProduct() {
                this.products.push({
                    purchase_order: '',
                    sku_customer: '',
                    name: '',
                    quantity: '',
                    unit: '',
                    market: ''
                });
            },
            deleteProduct(index) {
                this.products.splice(index, 1)
            }
        }));
        $wire.on('disabled-date', (data) => {
            console.log(data);
        });
    </script>
@endscript
