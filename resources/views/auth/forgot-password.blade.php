<x-guest-layout>
    <x-slot:title> - Recuperar contraseña</x-slot:title>
    <div class="flex min-h-screen">
        <div
            class="flex-col items-center justify-center hidden w-1/2 min-h-screen p-4 text-white bg-linear-to-t to-primary from-secondary lg:flex dark:text-black">
            <div class="w-full mx-auto mb-5">
                <img src="{{ asset('/assets/images/logo.png') }}" alt="coming_soon"
                    class="lg:max-w-[370px] xl:max-w-[500px] mx-auto" />
            </div>
            <h3 class="mb-4 text-3xl font-bold text-center">Recuperar contraseña</h3>
            <p class="text-center"></p>
        </div>
        <div class="relative flex items-center justify-center w-full lg:w-1/2">

            {{-- <x-slot name="logo">
                <x-authentication-card-logo />
            </x-slot>

            <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
                {{ __('¿Ha olvidado su contraseña? No se preocupe. Díganos su dirección de correo electrónico y le enviaremos un enlace para restablecer la contraseña que le permitirá elegir una nueva.') }}
            </div> --}}


            <div class="w-[450px] p-5 md:p-10">
                @session('status')
                    <div class="flex items-center p-3.5 rounded-xs text-primary bg-primary-light dark:bg-primary-dark-light">
                        <span class="ltr:pr-2 rtl:pl-2">
                            {{ $value }}</span>
                    </div>
                @endsession
                {{-- <x-validation-errors class="mb-4" /> --}}
                <form method="POST" class="space-y-5" action="{{ route('password.email') }}">
                    @csrf
                    <div class="block">
                        <x-input label="Correo electrónico" id="email" class="mt-1 " type="email" name="email"
                            error="email" :value="old('email')" placeholder="Correo electrónico" required autofocus
                            autocomplete="username" />
                    </div>
                    <div class="w-full mt-4 ">
                        <x-button class="w-full">
                            {{ __('Recuperar Contraseña') }}
                        </x-button>
                    </div>
                    <div class="text-sm text-center dark:text-white">
                        ¿Ya tienes una cuenta?
                        <a href="{{ route('login') }}"
                            class="underline transition text-primary hover:text-black dark:hover:text-white">Inicia
                            sesión</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
