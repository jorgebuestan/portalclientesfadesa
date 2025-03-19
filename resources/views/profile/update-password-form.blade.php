<x-form-section submit="updatePassword">
    <x-slot name="title">
        {{ __('Actualizar Contraseña') }}
    </x-slot>

    <x-slot name="description">
        {{ __('Asegúrate de que tu cuenta utilice una contraseña larga y aleatoria para mantener la seguridad.') }}
    </x-slot>

    <x-slot name="form">
        <div class="col-span-6 sm:col-span-4">
            <x-input id="current_password" label="Contraseña actual" type="password" class="block w-full mt-1"
                error="current_password" wire:model="state.current_password" autocomplete="current-password" />
        </div>

        <div class="col-span-6 sm:col-span-4">
            <x-input id="password" label="Nueva Contraseña" type="password" class="block w-full mt-1"
                wire:model="state.password" autocomplete="new-password" error="password" />
        </div>

        <div class="col-span-6 sm:col-span-4">
            <x-input label="Confirmar nueva contraseña" id="password_confirmation" type="password"
                class="block w-full mt-1" wire:model="state.password_confirmation" autocomplete="new-password"
                error="password_confirmation" />
        </div>
    </x-slot>

    <x-slot name="actions">
        <x-action-message class="me-3" on="saved">
            {{ __('Actualizada.') }}
        </x-action-message>

        <x-button>
            {{ __('Guardar') }}
        </x-button>
    </x-slot>
</x-form-section>
