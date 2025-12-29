<div>
    <x-slot:title>
        {{ $title ?? '' }}
    </x-slot:title>
    @if ($this->header->count('breadcrumbs') > 0)
        @if (count($this->header->get('breadcrumbs')) > 0)
            <x-slot:breadcrumbs>
                @foreach ($this->header->get('breadcrumbs') as $breadcrumb)
                    @isset($breadcrumb['href'])
                        <x-breadcrumb.li-active icon="fa-users" route="{{ $breadcrumb['href'] }}"
                            title="{{ $breadcrumb['title'] }}"
                            icon="{{ $breadcrumb['icon'] ?? '' }}"></x-breadcrumb.li-active>
                    @else
                        <x-breadcrumb.li title="{{ $breadcrumb['title'] }}"
                            icon="{{ $breadcrumb['icon'] ?? '' }}"></x-breadcrumb.li>
                    @endisset
                @endforeach
            </x-slot:breadcrumbs>
        @endif
    @endif
    @if ($this->header->has('modals'))
        @foreach ($this->header->get('modals') as $modal)
            @include($modal)
        @endforeach
    @endif
    <div class="justify-end my-2 md:flex md:space-x-2">
        @foreach (($this->header?->get('actions') ?? []) as $item)
            @if ($item->getShow())
                <a @if ($item->getDispatch()) wire:click.prevent='{{ $item->getDispatch() }}'
                        @else href="{{ $item->getUrl($item) }}" @endif
                    @class(['btn cursor-pointer', $item->getColor()])>
                    <i class="mx-1 fas {{ $item->getIcon() }}"></i>
                    {{ $item->getTitle() }}</a>
            @endif
        @endforeach
    </div>
    @if ($filterView)
        @include($filterView)
    @endif
    <div class="my-2 panel">
        <div class="items-center justify-between px-5 my-2 space-y-2 md:space-y-0 md:flex">
            <div>
                <h2 class="text-2xl font-extrabold text-primary dark:text-primary-light">
                    {{ $titleList ?? 'Lista' }}</h2>
            </div>
            <x-ui.filter-table :placeholder="$placeholderSearch" :$showSearch :$withPaginator></x-ui.filter-table>
        </div>
        <div class="table-responsive dataTables_scrollBody">
            <table class="table-border">
                <thead>
                    <tr class="">
                        @if ($hasCheckbox)
                            <th>
                                <input type="checkbox"
                                    wire:click="selectAllCheckbox('{{ json_encode($rows->pluck('id')->toArray()) }}')"
                                    class="form-checkbox border-primary" />
                            </th>
                        @endif
                        @foreach ($this->getColumns() as $column)
                            @if ($column->getVisible())
                                @php
                                    $class = $column->getClass($column);
                                @endphp
                                <th @class([
                                    'cursor-pointer' => $column->hasSortable(),
                                    'whitespace-nowrap',
                                    'font-extrabold',
                                ])
                                    @if ($column->hasSortable()) wire:click.prevent="sortBy('{{ $column->getFrom() }}')" @endif>
                                    <div @class([...$class, 'flex space-x-2'])>
                                        @if ($column->hasSortable())
                                            @include('components.ui._sort-icon', [
                                                'field' => $column->getFrom(),
                                            ])
                                        @endif
                                        <div>
                                            {{ $column->getTitle() }}
                                        </div>
                                    </div>
                                </th>
                            @endif
                        @endforeach
                        @if (count($this->actions) > 0)
                            <th></th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @if ($rows->isNotEmpty())
                        @foreach ($rows as $row)
                            <tr wire:key="row-{{ $row->id }}">
                                @if ($hasCheckbox)
                                    <td>
                                        <input type="checkbox" wire:model='checkboxSelected'
                                            value="{{ $row->id }}" class="form-checkbox" />
                                    </td>
                                @endif
                                @foreach ($this->getColumns() as $column)
                                @php
                                    \Log::debug('Valor orden_despacho:', ['valor' => $row->orden_despacho ?? 'NO DEFINIDO']);
                                @endphp
                                    @if ($column->getVisible())
                                        @php
                                            $class = $column->getClass($row);
                                        @endphp
                                        <td @class([...$class, ...['whitespace-nowrap ' => !$column->hasWrap()]])>
                                            @if ($column->getBadge())
                                                @php
                                                    $state = $row->{$column->getField()};
                                                    $color = $color = $column->getColor($state);
                                                    $text = $column->getUpper() ? Str::ucfirst($state) : $state;
                                                @endphp
                                                @if ($withTrashed && $row->trashed())
                                                    <span @class(['badge', 'badge-outline-danger'])>Eliminado</span>
                                                @else
                                                    <span @class(['badge', 'badge-outline-' . $color])>
                                                        @if ($column->hasCustomLabel())
                                                            {!! $column->getLabel($row) !!}
                                                        @else
                                                            {{ $text }}
                                                        @endif
                                                    </span>
                                                @endif
                                            @else
                                                @if ($column->hasCustomLabel())
                                                    {!! $column->getLabel($row) !!}
                                                @else
                                                    {{ $row->{$column->getAlias()} }}
                                                @endif
                                            @endif
                                        </td>
                                    @endif
                                @endforeach
                                @if (count($this->actions) > 0)
                                    <td>
                                        <div class="flex justify-center space-x-1">
                                            @foreach ($this->actions as $action)
                                                @if ($action->getShow($row))
                                                    @if ($action->getUrl($row))
                                                        <a href="{{ $action->getUrl($row) }}"
                                                            @if ($action->hasTooltip()) x-tooltip="{{ $action->getTooltip() }}" @endif
                                                            @class([
                                                                'btn btn-sm',
                                                                $action->getColor(),
                                                                'ltr:rounded-r-none rtl:rounded-l-none' => false,
                                                                $action->getClass(),
                                                            ])>
                                                            @if ($action->hasIcon())
                                                                <i class="{{ $action->getIcon() }}"></i>
                                                            @endif
                                                        </a>
                                                    @else
                                                        @php
                                                            $params = $action->getDispatchParam($row);
                                                            $dispatchParam = is_string($params) ? "$params" : $params;
                                                        @endphp
                                                        <button
                                                            @if ($action->hasTooltip()) x-tooltip="{{ $action->getTooltip() }}" @endif
                                                            @class([
                                                                'btn btn-sm',
                                                                $action->getColor(),
                                                                'ltr:rounded-r-none rtl:rounded-l-none' => false,
                                                                $action->getClass(),
                                                            ])
                                                            @if (is_string($params)) wire:click.prevent="{{ $action->getDispatch() }}('{{ $dispatchParam }}')"
                                                            @else
                                                                 wire:click.prevent='{{ $action->getDispatch() }}({{ $dispatchParam }})' @endif>
                                                            @if ($action->hasIcon())
                                                                <i class="{{ $action->getIcon() }}"></i>
                                                            @endif
                                                        </button>
                                                    @endif
                                                @endif
                                            @endforeach
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="10">
                                <p class="text-center">No hay resultado para la búsqueda
                                    <strong>{{ $search }}</strong> al mostrar <strong>{{ $perPage }}
                                        registros
                                    </strong> por página
                                </p>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        <div class="px-5 my-2">
            {{ $rows->links() }}
        </div>
    </div>
</div>
