 <div class="min-h-screen flex flex-col items-center justify-center" style="background-color: #d7e7e3;">
    {{-- Card principal con formulario --}}
    <x-ui.card-form
        title="Registrar transportista"
        description="Formulario de registro transportista en la Cita agendada"
        icon="fad fa-truck"
        class="xl:w-2/3"
    >
        <div>
            {!! app('view')->file(base_path('src/Transportist/Views/transportists/livewire/form/form.blade.php'))->render() !!}
        </div>
    </x-ui.card-form>

    {{-- Ícono visual decorativo debajo --}}
    <div class="mt-6 text-7xl text-gray-400">
        <i class="fad fa-truck"></i>
    </div>

    {{-- Mensaje de éxito --}}
    @if (session()->has('success'))
        <div class="mt-4 p-3 rounded bg-green-100 border border-green-300 text-green-800 text-sm">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}
        </div>
    @endif
</div>
