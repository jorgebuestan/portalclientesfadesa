<div>
    @include('appointments.livewire.form.form')
    <div class="flex flex-col justify-end lg:flex-row">
        @if ($editMode ?? false)
            <x-form.primary-button wire:click.prevent="questionEdit" type="submit" icon="fas fa-save"
                class="mt-6 btn">Actualizar
                Agendamiento</x-form.primary-button>
        @else
            <x-form.primary-button wire:click.prevent="questionStore" type="submit" icon="fas fa-save"
                class="mt-6 btn">Agendar turno</x-form.primary-button>
        @endif
        <a class="mt-6 btn btn-dark">
            Cancelar
        </a>
    </div>
</div>
