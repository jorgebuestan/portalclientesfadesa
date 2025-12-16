@props([
    'disabled' => false,
    'error' => null,
    'required' => false,
    'label' => null,
    'inline' => false,
    'customEventName' => null,
])
<div x-data="{
    model: @entangle($attributes->wire('model')),
    eventName: @js($attributes->wire('change')) ?? 'select2Change',
    eventName: @js($attributes->wire('change')) ?? 'select2Change',
}" x-init="select2 = $($refs.select)
    .select2({
        theme: 'tailwindcss-3',
        disabled: @js($disabled),
    });
select2.val(model).trigger('change');

select2.on('select2:select', (event) => {
    if (event.target.hasAttribute('multiple')) {
        model = Array.from(event.target.options).filter(option => option.selected).map(option => option.value);
    } else {
        model = event.params.data.id
    }
});
select2.on('select2:unselect', (event) => {
    if (event.target.hasAttribute('multiple')) {
        model = Array.from(event.target.options).filter(option => option.selected).map(option => option.value);
    } else {
        model = event.params.data.id
    }
});
$watch('model', (value) => {
    select2.val(value).trigger('change');
    console.log(value, eventName);
    $wire.dispatch(eventName.value, {
        value: value
    });
});" class="w-full">
    @if ($label)
        <x-label :required="$required" @class(['w-1/3 my-auto md:text-right' => $inline])>
            {{ $label }}
        </x-label>
    @endif
    <div class="w-full" wire:ignore>
        <select x-ref="select" class="w-full">
            {{ $slot }}
        </select>
    </div>
    @error($error)
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>
