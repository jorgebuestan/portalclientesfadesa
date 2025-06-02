<div>
    <form wire:submit.prevent="save" enctype="multipart/form-data">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <x-input wire:model="codigo" label="Código de la cita" placeholder="Ingrese código" error="codigo" />
            <x-input wire:model="cedula" label="Cédula" placeholder="Ingrese cédula" error="cedula" wire:blur="buscarPorCedula" />
            <x-input wire:model="nombre" label="Nombre" placeholder="Ingrese nombre" error="nombre" />
            <x-input wire:model="celular" label="Celular" placeholder="Ingrese celular" error="celular" />
            <x-input wire:model="vehiculo" label="Vehículo" placeholder="Ingrese tipo de vehículo" error="vehiculo" />
            <x-input wire:model="placa_vehiculo" label="Placa del vehículo" placeholder="Ingrese placa" error="placa_vehiculo" />
            <x-input wire:model="transporte" label="Transporte" placeholder="Empresa de transporte" error="transporte" />
            <x-input wire:model="destino" label="Destino" placeholder="Destino del viaje" error="destino" />
            <x-textarea wire:model="observaciones" label="Observaciones" error="observaciones" /> 
        </div>

        <div class="mt-4">
            <x-button color="primary" type="submit">
                <i class="fas fa-save mr-2"></i> Guardar
            </x-button>
        </div>
    </form>
</div>
