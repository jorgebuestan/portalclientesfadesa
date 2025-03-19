  @props(['title', 'icon' => null])
  <li
      class="before:content-['/'] before:px-1.5">
      <a
          class="">
          @if ($icon)
              <i class="fad {{ $icon }} mr-1"></i>
          @endif
          {{ $title }}
      </a>
  </li>
