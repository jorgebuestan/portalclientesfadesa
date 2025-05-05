<x-ui.card-form
    title="Registrar transportista"
    description="Formulario de registro de nuevo transportista"
    icon="fas fa-truck"
    class="xl:w-2/3"
>
    <div>
        {!! app('view')->file(base_path('src/Transportist/Views/transportists/livewire/form/form.blade.php'))->render() !!}
    </div>
</x-ui.card-form>
@if (session()->has('success'))
    <div class="mt-4 px-4 py-2 bg-green-100 text-green-800 rounded shadow">
        {{ session('success') }}
    </div>
@endif