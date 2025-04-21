@props(['title', 'description', 'icon'])
<div class="flex flex-col mt-4 lg:flex-row">
    <div
        class="p-5 bg-gray-100 dark:bg-black dark:shadow-xs rounded-t-md lg:rounded-l-md lg:rounded-t-none md:basis-3/12 basis-1/2">
        <i @class(['text-gray-400 text-8xl', $icon])></i>
        <h5 class="mb-2 text-xl font-extrabold tracking-tight text-gray-900 dark:text-white">{{ $title }}
        </h5>
        <p>{{ $description }}</p>
    </div>
    <div class="p-5 bg-white md:basis-4/5 basis-1/2 dark:bg-black-dark-light">
        {{ $slot }}
    </div>
</div>
