@php
    $columns = $this->getColumns();
@endphp
<div @class([
    'grid gap-4',
    'md:grid-cols-1' => $columns === 1,
    'md:grid-cols-2' => $columns === 2,
    'md:grid-cols-3' => $columns === 3,
    'md:grid-cols-2 xl:grid-cols-4' => $columns === 4,
])>
    @foreach ($stats as $stat)
        {{ $stat }}
    @endforeach
</div>
