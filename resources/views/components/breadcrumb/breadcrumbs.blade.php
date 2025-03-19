<div class="">
    <ol class="flex flex-wrap items-center font-semibold text-primary dark:text-white-dark gap-y-4">
        <li class="">
            <a href="{{ route('index') }}"
                class="hover:text-gray-500/70 dark:hover:text-white-dark/70">
                <i class="fad fa-home"></i>
            </a>
        </li>
        {{ $slot }}
    </ol>
</div>
