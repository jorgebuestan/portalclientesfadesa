  @props(['title', 'route', 'icon' => null])
  <li class="before:content-['/'] before:px-1.5">
      <a href="{{ $route ?? '' }}"
          class="font-extrabold text-primary/95 dark:text-white-light hover:text-black/70 dark:hover:text-white-light/70">
          @if ($icon)
              <i class="fad {{ $icon }} mr-1"></i>
          @endif
          {{ $title }}
      </a>
  </li>
