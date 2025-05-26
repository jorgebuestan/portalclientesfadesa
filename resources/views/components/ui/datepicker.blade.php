@props([
    'model' => '',
    'placeholder' => '',
    'format' => 'Y-m-d',
    'inline' => true,
    'disabledEventName' => 'disabled-date',
    'minDate' => null,
    'disabled' => true,
])
<div wire:ignore x-data="{
    eventName: @js($attributes->wire('change')) ?? 'selectedDate',
    disabled: @js($disabled),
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
    @endif defaultDate: $wire.get('{{ $model }}'),
    onChange: function(selectedDates, dateStr) {
        @this.set('{{ $model }}', dateStr);
        @this.dispatch(eventName.value, { date: dateStr });
    }
});
$wire.on('{{ $disabledEventName }}', (data) => {
    disabled = data.disabled;
    calendar.redraw();
    calendar.setDate($wire.get('{{ $model }}'));
});">
    <input x-ref="input" type="text" class="{{ $inline ? 'hidden' : 'border p-2 rounded w-full' }}"
        placeholder="{{ $placeholder }}" value="{{ $model }}" />
</div>
