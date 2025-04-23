@props([
    'model' => '',
    'placeholder' => '',
    'format' => 'Y-m-d',
    'inline' => true,
    'disabledEventName' => 'disabled-date',
    'minDate' => null,
])
<div wire:ignore x-data="{
    eventName: @js($attributes->wire('change')) ?? 'selectedDate',
    disabled: true
}" x-init="const calendar = flatpickr($refs.input, {
    locale: 'es',
    disable: [
        (date) =>
        disabled
    ],
    dateFormat: '{{ $format }}',
    minDate: '{{ $minDate }}',
    @if($inline)
    inline: true,
    @endif defaultDate: '{{ old($model, data_get($this, $model)) }}',
    onChange: function(selectedDates, dateStr) {
        @this.set('{{ $model }}', dateStr);
        @this.dispatch(eventName.value, { date: dateStr });
    }
});
$wire.on('{{ $disabledEventName }}', (data) => {
    disabled = data.disabled;
    calendar.redraw();
});">
    <input x-ref="input" type="text" class="{{ $inline ? 'hidden' : 'border p-2 rounded w-full' }}"
        placeholder="{{ $placeholder }}" value="{{ old($model, data_get($this, $model)) }}" />
</div>
