@props(['title', 'description', 'icon'])
<div class="divide-y divide-gray-900/10">
    <div class="grid grid-cols-1 py-10 gap-y-8 md:grid-cols-3">
        <div class="py-4 rounded-tr-none rounded-br-none shadow-xs bg-primary-10/40 panel dark:bg-black dark:shadow-xs">
            <i @class(['text-primary text-8xl', $icon])></i>
            <h5 class="mb-2 text-xl font-extrabold tracking-tight text-gray-900 dark:text-white">{{ $title }}
            </h5>
            <p class="mt-1 text-gray-600 text-sm/6 dark:text-gray-400">{{ $description }}</p>
        </div>
        <div class="w-full rounded-tl-none rounded-bl-none md:col-span-2 panel">
            <div class="px-4 py-6 sm:p-8">
                {{ $slot }}
            </div>
            @if (isset($actions))
                <div class="flex items-center justify-end px-4 py-4 border-t gap-x-6 border-gray-900/10 sm:px-8">
                    {{ $actions }}
                </div>
            @endif
        </div>
    </div>
</div>
