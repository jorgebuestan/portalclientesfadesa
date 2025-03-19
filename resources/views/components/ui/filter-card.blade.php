@props(['title' => 'Búsqueda Avanzada', 'subtitle' => 'Filtra tu búsqueda a continuación'])
<div class="panel">
    <div class="flex items-center justify-between pb-2 mb-5 border-b rounded-tl-md rounded-tr-md dark:border-primary">
        <div>
            <h5 class="text-lg font-semibold text-primary dark:text-white-light">{{ $title }}</h5>
            <h3 class="font-medium text-md text-primary dark:text-white-light">{{ $subtitle }}</h3>
        </div>
        <div>
            <button wire:click='resetFilters' class="cursor-pointer text-primary">
                <i class="fal fa-trash"></i>
                Limpiar filtros</button>
        </div>
    </div>
    <div class="">
        {{ $slot }}
        @if (!isset($actions))
            <div class="flex flex-col justify-end py-3 space-y-1 md:space-y-0 md:space-x-1 md:flex-row">
                <x-button wire:click='$refresh' class="w-full btn btn-primary md:w-36" icon="fas fa-search">
                    Buscar</x-button>
            </div>
        @endif
    </div>
</div>
