<x-guest-layout>
    <x-slot:title> - Verificación de 2FA</x-slot:title>
    <div class="flex min-h-screen">
        <div
            class="flex-col items-center justify-center hidden w-1/2 min-h-screen p-4 text-white bg-linear-to-t to-primary-10 from-primary-30 lg:flex dark:text-black">
            <div class="w-full mx-auto mb-5">
                <img src="{{ asset('/assets/images/logotipo.png') }}" alt="img-login"
                    class="lg:max-w-[370px] xl:max-w-[500px] mx-auto" />
            </div>
            <div class="w-2/3">
                <h3 class="mb-4 text-3xl font-extrabold text-center text-primary">VERIFICACIÓN 2FA
                </h3>
                {{-- <p class="text-center text-gray">Explora los análisis que impulsan decisiones estratégicas con nuestras
                    herramientas de
                    visualización avanzadas.</p> --}}
            </div>
        </div>
        <div class="relative flex items-center justify-center w-full lg:w-1/2">
            <div class="w-[450px] p-5 md:p-10">
                @session('status')
                    <div class="flex items-center p-3.5 rounded-xs text-primary bg-primary-light dark:bg-primary-dark-light">
                        <span class="ltr:pr-2 rtl:pl-2">
                            {{ $value }}</span>
                    </div>
                @endsession
                @if (session()->has('error'))
                    <div
                        class="flex items-center p-3.5 rounded-xs text-primary bg-primary-light dark:bg-primary-dark-light">
                        <span class="ltr:pr-2 rtl:pl-2">
                            {!! session()->get('error') !!}</span>
                    </div>
                    <p class="alert alert-info">
                    </p>
                @endif
                <form method="POST" class="space-y-5" action="{{ route('auth.2fa.store') }}">
                    @csrf
                    <div class="block">
                        <x-input label="Token de verificación" id="token" class="mt-1 " type="text"
                            name="token" error="token" :value="old('token')"
                            placeholder="Ingrese el token de verificación" required autofocus autocomplete="username" />
                        @if ($errors->has('token'))
                            <div class="invalid-feedback">
                                {{ $errors->first('token') }}
                            </div>
                        @endif
                    </div>
                    <div class="w-full mt-4 ">
                        <x-button class="w-full">
                            {{ __('Verificar') }}
                        </x-button>
                    </div>
                    <div class="text-sm text-center dark:text-white">

                        <a href="{{ route('login') }}"
                            class="underline transition text-primary hover:text-black dark:hover:text-white">Necesitas
                            un nuevo token?</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
