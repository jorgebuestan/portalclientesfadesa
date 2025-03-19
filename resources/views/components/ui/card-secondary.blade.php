@props(['title', 'description', 'icon'])
<div class="grid grid-cols-1 px-4 py-16 max-w-7xl gap-x-8 gap-y-10 sm:px-6 md:grid-cols-3 lg:px-8">
    <div>
        <h2 class="text-base font-semibold leading-7 text-primary dark:text-white">{{ $title }}</h2>
        <p class="mt-1 text-sm leading-6 text-gray-400">{{ $description }}</p>
    </div>
    <div class="md:col-span-2">
        {{ $slot }}
    </div>
</div>
