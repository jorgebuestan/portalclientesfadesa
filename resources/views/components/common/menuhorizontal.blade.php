@props(['menu'])
@if (Auth::user()->can($menu->can) || (isset($menu->restringido) && !$menu->restringido))
    @if (count($menu->submenu ?? []) > 0)
        <li class="menu nav-item">
            <button href="" type="button" class="nav-link group"
                :class="{ 'active': activeDropdown === '{{ $menu->slug }}' }"
                @click="activeDropdown === '{{ $menu->slug }}' ? activeDropdown = null : activeDropdown = '{{ $menu->slug }}'">
                <div class="flex items-center">
                    <i @class([$menu->icon,''])
                       ></i>
                    <span
                        class="ltr:pl-3 rtl:pr-3 text-white dark:text-[#506690] dark:group-hover:text-white-dark">{{ $menu->name }}</span>
                </div>
                <div class="text-white rtl:rotate-180"
                    :class="{ '!rotate-90': activeDropdown === '{{ $menu->slug }}' }">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 5L15 12L9 19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </div>
            </button>
            @if (count($menu->submenu ?? []) > 0)
                <x-common.submenu :menu="$menu"></x-common.submenu>
            @endif
        </li>
    @else
        <li class="nav-item">
            <a href="{{ $menu->url }}" id="{{ $menu->slug }}" class="group">
                <div class="flex items-center">
                    <i class="{{ $menu->icon }}"
                        style="--fa-primary-color: white; --fa-secondary-color: #70cfde;"></i>
                    <span
                        class="ltr:pl-3 rtl:pr-3 text-white dark:text-[#506690] dark:group-hover:text-white-dark">{{ $menu->name }}</span>
                </div>
            </a>
        </li>
    @endif
@endif
