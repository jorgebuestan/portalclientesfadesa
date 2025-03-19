<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">
            <div class="block">
                <x-input id="email" label="{{ __('Correo electrónico') }}" class="block w-full mt-1" type="email"
                    name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            </div>
            <div class="mt-4">
                <x-input id="password" label="{{ __('Contraseña') }}" class="block w-full mt-1" type="password"
                    name="password" required autocomplete="new-password" />
            </div>
            <div class="mt-4">
                <x-input id="password_confirmation" label="{{ __('Confirmar contraseña') }}" class="block w-full mt-1"
                    type="password" name="password_confirmation" required autocomplete="new-password" />
            </div>

            <div class="flex items-center justify-end mt-4">
                <x-button>
                    {{ __('Restablecer contraseña') }}
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>
