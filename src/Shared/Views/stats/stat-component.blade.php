<div @class('panel')>
    <dt class="my-3">
        <div class="absolute p-3 size-10 bg-{{ $getColor() }} rounded-md flex items-center justify-center">
            <i class="text-md text-white {{ $getIcon() }}"></i>
        </div>
        <p class="ml-16 text-sm font-medium text-gray-500 truncate">{{ $getLabel() }}</p>
    </dt>
    <dd @class([
        'flex items-baseline my-2 ml-16 ',
        'pb-6 sm:pb-7' => $getSeeMore(),
    ])>
        <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ $getValue() }}</p>
        @if ($getSeeMore())
            <div class="absolute inset-x-0 bottom-0 p-4 bg-gray-50 sm:px-6 dark:dark:bg-dark-dark-light">
                <div class="text-sm">
                    <a href="{{ $getUrl() }}" class="font-medium text-indigo-600 hover:text-indigo-500">Ver
                        todos<span class="sr-only"> Ver mas</span></a>
                </div>
            </div>
        @endif

    </dd>
</div>
