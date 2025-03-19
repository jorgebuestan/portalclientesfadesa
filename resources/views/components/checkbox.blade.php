@props(['disabled' => false, 'error' => null, 'required' => false, 'label' => null])
<label class="inline-flex">
    <input type="checkbox" {!! $attributes->merge(['class' => 'form-checkbox text-primary']) !!} />
    @if ($label)
        <span> {{ $label }}</span>
    @endif
</label>
