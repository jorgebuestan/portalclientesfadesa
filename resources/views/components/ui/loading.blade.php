<div wire:loading.class.remove="hidden" {!! $attributes->merge([
    'class' =>
        'fixed inset-0 bg-[black]/60 z-[999999] flex items-center justify-center animate__animated animate__pulse hidden',
]) !!}>
    <img class="flex-none w-80" src="{{ asset('/assets/images/logotipo.png') }}" alt="image" />
</div>
