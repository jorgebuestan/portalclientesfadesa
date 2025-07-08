<div>
    <x-slot:breadcrumbs>
        <x-breadcrumb.li-active icon="fa-calendar" route="{{ route('appointment.me') }}" title="Mis turnos" />
        <x-breadcrumb.li :title="($editMode ? 'Actualizar' : 'Crear') . ' turno'" />
    </x-slot:breadcrumbs>
    @include('appointments.livewire.form.form')
    <div class="flex flex-col justify-end lg:flex-row">
        @if ($editMode ?? false)
            <x-form.primary-button wire:click.prevent="questionEdit" type="submit" icon="fas fa-save"
                class="mt-6 btn">Actualizar
                turno</x-form.primary-button>
        @else
            <x-form.primary-button wire:click.prevent="questionStore" type="submit" icon="fas fa-save"
                class="mt-6 btn">Agendar turno</x-form.primary-button>
        @endif
        <a href="{{ Auth::user()->hasRole('administrador') || Auth::user()->hasRole('super-admin') 
             ? route('appointment.index') 
             : route('appointment.me') }}"
        class="mt-6 btn btn-dark">
            Cancelar
        </a>
    </div>
</div>
