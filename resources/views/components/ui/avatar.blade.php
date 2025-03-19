 @props(['name'])
 @php
     $words = explode(' ', $name);
     $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
     $bgColor = '#' . substr(md5($name), 0, 6);
 @endphp
 <span class="flex items-center justify-center object-cover text-xs text-center text-white rounded-full size-8"
     style="background-color: {{ $bgColor }}">
     {{ $initials }}</span>
