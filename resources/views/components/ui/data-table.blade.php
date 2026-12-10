@props(['caption', 'columns', 'titleKey' => 'name'])
{{--
    Works with the dataTable component. Each column: key, label, and optionally
    badge (render as a status badge) and detail (a second key shown under the value).

    Below 640px each record stacks into a card: the first column is its title, the others
    follow as "label: value" lines (empty ones are left out), and the header becomes a bar of sort buttons. The explicit
    roles keep table semantics for assistive technology once the layout is no longer a table.
--}}
<div {{ $attributes->class('sm:overflow-x-auto') }}>
    <table role="table" class="w-full text-left text-xs max-sm:block sm:min-w-[560px]">
        <caption class="sr-only">{{ $caption }}</caption>
        <thead role="rowgroup" class="border-b border-line text-slate-500 max-sm:block">
            <tr role="row" class="max-sm:flex max-sm:flex-wrap max-sm:items-center max-sm:gap-x-4 max-sm:gap-y-2 max-sm:px-3 max-sm:py-3">
                <th role="columnheader" class="w-10 py-3.5 pr-0 pl-4 max-sm:w-auto max-sm:p-0">
                    <input type="checkbox" class="size-4 rounded accent-accent max-sm:block" aria-label="Select all visible rows"
                           :checked="headerState === 'all'" x-effect="$el.indeterminate = headerState === 'mixed'"
                           :disabled="!visible.length" @change="toggleAll()">
                </th>
                @foreach ($columns as $column)
                    <th role="columnheader" class="px-2 py-3.5 max-sm:p-0 @3xl:px-3" :aria-sort="ariaSort('{{ $column['key'] }}')">
                        <button type="button" class="inline-flex items-center gap-1 text-[10px] font-semibold tracking-[0.12em] uppercase max-sm:py-1" @click="sortBy('{{ $column['key'] }}')">
                            {{ $column['label'] }}
                            {{ svg('lucide-arrow-up', 'size-3', ['aria-hidden' => 'true', 'x-show' => 'ariaSort(\''.$column['key'].'\') === \'ascending\'']) }}
                            {{ svg('lucide-arrow-down', 'size-3', ['aria-hidden' => 'true', 'x-show' => 'ariaSort(\''.$column['key'].'\') === \'descending\'']) }}
                        </button>
                    </th>
                @endforeach
                <th role="columnheader" class="p-3 max-sm:hidden"><span class="sr-only">Actions</span></th>
            </tr>
        </thead>
        <tbody role="rowgroup" class="max-sm:block">
            <template x-for="row in visible" :key="row.id">
                <tr role="row" class="border-t border-line transition-colors first:border-t-0 hover:bg-canvas max-sm:grid max-sm:grid-cols-[auto_minmax(0,1fr)_auto] max-sm:items-center max-sm:gap-x-3 max-sm:gap-y-1.5 max-sm:p-3" :class="table.selected.includes(row.id) && 'bg-accent-wash'">
                    <td role="cell" class="py-3.5 pr-0 pl-4 max-sm:p-0">
                        <input type="checkbox" class="size-4 rounded accent-accent max-sm:block" :aria-label="'Select ' + row.{{ $titleKey }}"
                               :checked="table.selected.includes(row.id)" @change="toggle(row.id)">
                    </td>
                    @foreach ($columns as $column)
                        <td role="cell" @class([
                            'px-2 py-3.5 sm:whitespace-nowrap max-sm:col-start-2 max-sm:min-w-0 max-sm:p-0 @3xl:px-3',
                            'max-sm:col-span-2 max-sm:flex max-sm:items-baseline max-sm:justify-between max-sm:gap-3' => ! $loop->first,
                        ]) @unless ($loop->first) :class="(row.{{ $column['key'] }} ?? '') === '' && 'max-sm:!hidden'" @endunless>
                            @unless ($loop->first)
                                <span class="shrink-0 text-[10px] font-semibold tracking-[0.12em] text-slate-500 uppercase sm:hidden" aria-hidden="true">{{ $column['label'] }}</span>
                            @endunless
                            @if ($column['badge'] ?? false)
                                <x-ui.status-badge x-bind:data-tone="toneFor(row.{{ $column['key'] }})" x-text="row.{{ $column['key'] }}" />
                            @elseif ($column['detail'] ?? false)
                                <span class="flex items-center gap-2">
                                    <span class="grid size-8 shrink-0 place-items-center rounded-full bg-accent-soft font-semibold text-accent-strong" aria-hidden="true"
                                          x-text="String(row.{{ $column['key'] }}).split(' ').slice(0, 2).map((word) => word[0]).join('').toUpperCase()"></span>
                                    <span class="min-w-0">
                                        <span class="block font-bold max-sm:truncate" dir="auto" x-text="row.{{ $column['key'] }}"></span>
                                        <span class="block text-slate-500 max-sm:truncate" x-text="row.{{ $column['detail'] }}"></span>
                                    </span>
                                </span>
                            @else
                                <span @class(['max-sm:min-w-0 max-sm:text-right' => ! $loop->first, 'max-sm:font-bold' => $loop->first])>
                                    <span dir="auto" x-text="row.{{ $column['key'] }}"></span>
                                    @if ($column['under'] ?? false)
                                        <span class="block text-slate-500" x-text="row.{{ $column['under'] }}"></span>
                                    @endif
                                </span>
                            @endif
                        </td>
                    @endforeach
                    <td role="cell" class="px-3 py-3.5 text-right @3xl:px-4 max-sm:col-start-3 max-sm:row-start-1 max-sm:p-0">
                        <x-ui.button class="!px-3.5 !py-1.5" @click="inspect(row.id)" x-bind:aria-label="'View ' + row.{{ $titleKey }}">View</x-ui.button>
                    </td>
                </tr>
            </template>
        </tbody>
    </table>

    <x-ui.empty-state icon="search-x" title="No matching records" x-show="!visible.length" x-cloak>
        Change the search or filter to see records.
    </x-ui.empty-state>
</div>
