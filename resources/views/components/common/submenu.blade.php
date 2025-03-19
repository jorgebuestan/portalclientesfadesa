@props(['menu'])
<ul x-cloak x-show="activeDropdown === '{{ $menu->slug }}'" x-collapse class="text-white sub-menu">
    @foreach ($menu->submenu as $submenu)
        @if (Auth::user()->can($submenu->can) || (isset($submenu->restringido) && !$submenu->restringido))
            <li>
                <a href="{{ $submenu->url }}">{{ $submenu->name }}</a>
            </li>
        @endif
    @endforeach
</ul>
