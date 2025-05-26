<x-guest-layout>
    <x-slot:title> - Iniciar Sesión</x-slot:title>
    <div class="flex min-h-screen">
        <div
            class="flex-col items-center justify-center hidden w-1/2 min-h-screen p-4 text-white bg-gradient-to-t to-primary-10 from-primary-30 lg:flex dark:text-black">
            <div class="w-full mx-auto mb-5">
                <img src="{{ asset('/assets/images/logotipo.png') }}" alt="img-login"
                    class="lg:max-w-[370px] xl:max-w-[500px] mx-auto" />
            </div>
            <div class="w-2/3">
                <h3 class="mb-4 text-3xl font-extrabold text-center text-primary">AGENDAMIENTO DE TURNOS
                </h3>
                {{-- <p class="text-center text-gray">Explora los análisis que impulsan decisiones estratégicas con nuestras
                    herramientas de
                    visualización avanzadas.</p> --}}
            </div>
        </div>
        <div class="relative flex items-center justify-center w-full lg:w-1/2">
            <div class="w-[450px] p-5 md:p-10">
                <h2 class="mb-3 text-3xl font-bold">Iniciar sesión</h2>
                <p class="text-sm mb-7">Ingresa tus datos, y accede a nuestra plataforma</p>
                <form class="space-y-5" method="POST" action="{{ route('login.store') }}">
                    @csrf
                    <div>
                        {{-- <label for="email">Usuario o correo</label> --}}
                        <input id="email" type="text" placeholder="Usuario o Correo"
                            class="form-input  @error('email') text-red-600 border border-red-50 @enderror"
                            placeholder="Usuario o correo" name="email" value="{{ old('email') }}" required
                            autocomplete="email" autofocus />
                        @error('email')
                            <span class="text-red-600" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="relative" x-data="{ show: true }">
                        {{-- <label for="password">Contraseña</label> --}}
                        <input id="password" :type="show ? 'password' : 'text'"
                            class="form-input @error('password') text-red-600 border border-red-50 @enderror"
                            type="password" placeholder="Contraseña" name="password" required
                            autocomplete="current-password" />
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 text-sm leading-5 cursor-pointer">
                            <svg class="h-4 text-gray-700" fill="none" @click="show = !show"
                                :class="{ 'hidden': !show, 'block': show }" xmlns="http://www.w3.org/2000/svg"
                                viewbox="0 0 576 512">
                                <path fill="currentColor"
                                    d="M572.52 241.4C518.29 135.59 410.93 64 288 64S57.68 135.64 3.48 241.41a32.35 32.35 0 0 0 0 29.19C57.71 376.41 165.07 448 288 448s230.32-71.64 284.52-177.41a32.35 32.35 0 0 0 0-29.19zM288 400a144 144 0 1 1 144-144 143.93 143.93 0 0 1-144 144zm0-240a95.31 95.31 0 0 0-25.31 3.79 47.85 47.85 0 0 1-66.9 66.9A95.78 95.78 0 1 0 288 160z">
                                </path>
                            </svg>
                            <svg class="h-4 text-gray-700" fill="none" @click="show = !show"
                                :class="{ 'block': !show, 'hidden': show }" xmlns="http://www.w3.org/2000/svg"
                                viewbox="0 0 640 512">
                                <path fill="currentColor"
                                    d="M320 400c-75.85 0-137.25-58.71-142.9-133.11L72.2 185.82c-13.79 17.3-26.48 35.59-36.72 55.59a32.35 32.35 0 0 0 0 29.19C89.71 376.41 197.07 448 320 448c26.91 0 52.87-4 77.89-10.46L346 397.39a144.13 144.13 0 0 1-26 2.61zm313.82 58.1l-110.55-85.44a331.25 331.25 0 0 0 81.25-102.07 32.35 32.35 0 0 0 0-29.19C550.29 135.59 442.93 64 320 64a308.15 308.15 0 0 0-147.32 37.7L45.46 3.37A16 16 0 0 0 23 6.18L3.37 31.45A16 16 0 0 0 6.18 53.9l588.36 454.73a16 16 0 0 0 22.46-2.81l19.64-25.27a16 16 0 0 0-2.82-22.45zm-183.72-142l-39.3-30.38A94.75 94.75 0 0 0 416 256a94.76 94.76 0 0 0-121.31-92.21A47.65 47.65 0 0 1 304 192a46.64 46.64 0 0 1-1.54 10l-73.61-56.89A142.31 142.31 0 0 1 320 112a143.92 143.92 0 0 1 144 144c0 21.63-5.29 41.79-13.9 60.11z">
                                </path>
                            </svg>
                        </div>
                        @error('password')
                            <span class="text-red-600" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="flex items-start justify-between">
                        <div>
                            <label class="cursor-pointer">
                                <input type="checkbox" class="form-checkbox" />
                                <span class="text-xs text-white-dark">Recuérdame</span>
                            </label>
                        </div>
                        {{-- <div class="text-xs text-center dark:text-white">
                            <a href="{{ route('password.request') }}"
                                class="underline transition text-primary hover:text-black dark:hover:text-white">¿Olvidaste
                                tu contraseña?
                            </a>
                        </div> --}}
                    </div>
                    <button type="submit" class="w-full btn btn-primary">Ingresar</button>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
