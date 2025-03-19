@props(['itemsSelected', 'items' => [], 'optionId' => 'id', 'optionText' => 'description', 'label' => 'opciones'])
@php
    $items = json_decode(json_encode($items), true);
@endphp
<div>
    <div x-data="{
        options: $wire.entangle('{{ $itemsSelected }}').live,
        open: false,
        filter: '',
        label: '{{ $label }}'
    }" class="relative w-full">
        <div @click="open = !open" class="flex w-full gap-2 truncate cursor-pointer form-input"
            x-text="options.length +' '+ label +' seleccionadas'">
        </div>
        <div class="absolute flex flex-col max-h-72 overflow-y-auto w-full gap-3 p-3 mt-3 bg-white dark:bg-[#121e32] rounded-lg shadow-lg"
            x-show="open" x-trap="open" @click.outside="open = false" @keydown.escape.window="open = false"
            x-transition:enter=" ease-[cubic-bezier(.3,2.3,.6,1)] duration-200"
            x-transition:enter-start="!opacity-0 !mt-0" x-transition:enter-end="!opacity-1 !mt-3"
            x-transition:leave=" ease-out duration-200" x-transition:leave-start="!opacity-1 !mt-3"
            x-transition:leave-end="!opacity-0 !mt-0">
            <input x-model="filter" placeholder="Buscar" class="form-input" type="text">
            <p x-show="! $el.parentNode.innerText.toLowerCase().includes(filter.toLowerCase())"
                class="text-2xl font-bold text-center text-neutral-400">
                –
            </p>
            @foreach ($items as $item)
                <div x-show="$el.innerText.toLowerCase().includes(filter.toLowerCase())" class="flex items-center">
                    <input x-model="options" id="{{ $item[$optionId] }}" type="checkbox" value="{{ $item[$optionId] }}"
                        class="form-checkbox">
                    <x-label for="{{ $item[$optionId] }}" class="my-auto cursor-pointer">
                        {{ $item[$optionText] }} </x-label>
                </div>
            @endforeach
        </div>
    </div>
</div>
