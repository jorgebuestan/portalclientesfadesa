@props([
    'disabled' => false,
    'error' => null,
    'required' => false,
    'label' => null,
    'inline' => false,
    'customEventName' => null, // nombre del evento Livewire a disparar
])

<div
    x-data="{
        model: @entangle($attributes->wire('model')).live,
        eventName: @js($customEventName ?? 'select2Change'),
        select2: null,
    }"

    x-init="
        // inicializa select2
        select2 = $($refs.select).select2({
            theme: 'tailwindcss-3',
            disabled: @js($disabled),
            width: '100%',
        });

        // set inicial
        select2.val(model).trigger('change');

        // cuando select2 cambia -> actualiza modelo Alpine
        select2.on('select2:select select2:unselect', (event) => {
            if (event.target.hasAttribute('multiple')) {
                model = Array.from(event.target.options)
                    .filter(o => o.selected)
                    .map(o => o.value);
            } else {
                model = event.params.data.id;
            }
        });

        // cuando Alpine cambia -> sincroniza select2 y avisa a Livewire
        $watch('model', (value) => {
            select2.val(value).trigger('change');
            $wire.dispatch(eventName, { value });
        });
    "

    class="w-full"
>
    {{-- Label --}}
    @if ($label)
        <x-label
            :required="$required"
            @class(['w-1/3 my-auto md:text-right' => $inline])
        >
            {{ $label }}
        </x-label>
    @endif

    {{-- Select --}}
    <div class="w-full" wire:ignore>
        <select
            x-ref="select"
            {{ $attributes->except(['wire:model']) }}
            class="w-full"
        >
            {{ $slot }}
        </select>
    </div>

    {{-- Error --}}
    @error($error)
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>
