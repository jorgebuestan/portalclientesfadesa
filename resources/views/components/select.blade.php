@props(['disabled' => false, 'error' => null, 'required' => false, 'label' => null, 'inline' => false])
<div @class([
    'has-error' => $errors->has($error),
    'md:flex space-x-1 rtl:space-x-reverse' => $inline,
])>
    @if ($label)
        <x-label :required="$required" @class(['w-1/3 my-auto md:text-right' => $inline])>
            {{ $label }}
        </x-label>
    @endif
    <div class="w-full">
        <select {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'form-select text-white-dark']) !!}>
            {{ $slot }}
        </select>
    </div>
    @error($error)
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>
