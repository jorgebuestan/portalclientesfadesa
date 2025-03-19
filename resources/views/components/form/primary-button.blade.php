@props(['icon' => null])

<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn btn-primary']) }}>
    @if ($icon)
        <i @class([$icon, 'font-bold mx-1'])></i>
    @endif
    {{ $slot }}
</button>
