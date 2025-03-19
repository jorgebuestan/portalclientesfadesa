@props(['icon' => null, 'color' => 'primary', 'disabled' => false, 'iconPosition' => 'right'])

<button {{ $attributes->merge(['type' => 'submit', 'class' => "btn btn-{$color}"]) }}>
    @if ($icon && $iconPosition == 'left')
        <i @class([$icon, 'font-bold mx-1'])></i>
    @endif
    {{ $slot }}
    @if ($icon && $iconPosition == 'right')
        <i @class([$icon, 'font-bold mx-1'])></i>
    @endif
</button>
