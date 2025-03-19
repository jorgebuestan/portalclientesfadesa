@props(['id', 'maxWidth', 'title' => null, 'footer' => null, 'static' => false])

@php
    $id = $id ?? md5($attributes->wire('model'));

    $maxWidth = [
        'sm' => 'sm:max-w-sm',
        'md' => 'sm:max-w-md',
        'lg' => 'sm:max-w-lg',
        'xl' => 'sm:max-w-xl',
        '2xl' => 'sm:max-w-2xl',
        '3xl' => 'sm:max-w-3xl',
        '4xl' => 'sm:max-w-4xl',
    ][$maxWidth ?? '2xl'];
@endphp

<div x-data="{ show: @entangle($attributes->wire('model')).live, toggle() { this.show = !this.show } }" @if (!$static)
    x-on:close.stop="show = false" x-on:keydown.escape.window="show = false"
    @endif x-show="show"
    id="{{ $id }}" class="fixed inset-0 bg-[black]/60 z-[999] overflow-y-auto" style="display: none;">
    <div x-show="show" class="fixed inset-0 transition-all transform"
        @if (!$static) x-on:click="show = false" @endif x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0">
        <div class="absolute inset-0 bg-gray-500 opacity-75 dark:bg-gray-900"></div>
    </div>

    <div x-show="show" class="w-full p-0 my-8 overflow-hidden border-0 rounded-lg panel {{ $maxWidth }} sm:mx-auto"
        x-trap.inert.noscroll="show" x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
        @if ($title)
            <div class="flex bg-primary text-white dark:bg-[#121c2c] items-center justify-between px-5 py-3">
                <div class="text-lg font-bold">{{ $title ?? 'Modal' }} </div>
                <button type="button" class="text-white-dark hover:text-dark" @click="toggle">
                    <i class="fas fa-window-close"></i>
                </button>
            </div>
        @endif
        {{ $slot }}
        <div class="flex items-center justify-end p-3 mt-8">
            {{ $footer }}
        </div>
    </div>
</div>
