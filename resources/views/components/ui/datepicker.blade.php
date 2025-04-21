@props(['model' => '', 'placeholder' => '', 'format' => 'Y-m-d', 'inline' => true])
<div wire:ignore x-data="{
    eventName: @js($attributes->wire('change')) ?? 'selectedDate',
}" x-init="flatpickr($refs.input, {
    locale: 'es',
    dateFormat: '{{ $format }}',
    @if ($inline) inline: true, @endif defaultDate: '{{ old($model, data_get($this, $model)) }}',
    onChange: function(selectedDates, dateStr) {
        @this.set('{{ $model }}', dateStr);
        @this.dispatch(eventName.value, { date: dateStr });
    }
})">
    <input x-ref="input" type="text" class="{{ $inline ? 'hidden' : 'border p-2 rounded w-full' }}"
        placeholder="{{ $placeholder }}" value="{{ old($model, data_get($this, $model)) }}" />
</div>
