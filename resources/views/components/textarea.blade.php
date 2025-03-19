@props(['disabled' => false, 'error' => null, 'required' => false, 'label' => null])
<div @class(['has-error' => $error && $errors->has($error)])>
    @if ($label)
        <x-label :required="$required">
            {{ $label }}
        </x-label>
    @endif
    <textarea {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge([
        'class' =>
            'form-input disabled:pointer-events-none disabled:bg-[#eee] dark:disabled:bg-[#1b2e4b] disabled:cursor-not-allowed dark:disabled:cursor-not-allowed',
    ]) !!}></textarea>
    <div>
        @if ($error)
            @error($error)
                <span class="text-danger">{{ $message }}</span>
            @enderror
        @endif
    </div>
</div>
