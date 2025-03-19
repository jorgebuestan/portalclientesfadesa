@props(['value', 'required' => false])

<label {{ $attributes->merge(['class' => 'block font-bold text-sm text-gray-700 dark:text-gray-300']) }}>
    {{ $value ?? $slot }}
    @if ($required)
        <small class="text-danger">*</small>
    @endif
</label>
