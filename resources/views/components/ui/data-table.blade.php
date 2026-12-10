@props(['caption', 'columns', 'titleKey' => 'name'])
{{--
    Works with the dataTable component. Each column: key, label, and optionally
    badge (render as a status badge) and detail (a second key shown under the value).

    In a pane narrower than 576px (any phone, or a narrow split pane) each record stacks into a card: the first column is its title, the others
    follow as "label: value" lines (empty ones are left out), and the header becomes a bar of sort buttons. The explicit
    roles keep table semantics for assistive technology once the layout is no longer a table.
--}}
<div {{ $attributes->class('@xl:overflow-x-auto') }}>
    <table role="table" class="w-full text-left text-xs @max-xl:block @xl:min-w-[560px]">
        <caption class="sr-only">{{ $caption }}</caption>
        <thead role="rowgroup" class="border-b border-line text-slate-500 @max-xl:block">
            <tr role="row" class="@max-xl:flex @max-xl:flex-wrap @max-xl:items-center @max-xl:gap-x-4 @max-xl:gap-y-2 @max-xl:px-3 @max-xl:py-3">
                <th role="columnheader" class="w-10 py-3.5 pr-0 pl-4 @max-xl:w-auto @max-xl:p-0">
                    <input type="checkbox" class="size-4 rounded accent-accent @max-xl:block" aria-label="Select all visible rows"
                           :checked="headerState === 'all'" x-effect="$el.indeterminate = headerState === 'mixed'"
                           :disabled="!visible.length" @change="toggleAll()">
                </th>
                @foreach ($columns as $column)
                    <th role="columnheader" class="px-2 py-3.5 @max-xl:p-0 @3xl:px-3" :aria-sort="ariaSort('{{ $column['key'] }}')">
                        <button type="button" class="inline-flex items-center gap-1 text-[10px] font-semibold tracking-[0.12em] uppercase @max-xl:py-1" @click="sortBy('{{ $column['key'] }}')">
                            {{ $column['label'] }}
                            {{ svg('lucide-arrow-up', 'size-3', ['aria-hidden' => 'true', 'x-show' => 'ariaSort(\''.$column['key'].'\') === \'ascending\'']) }}
                            {{ svg('lucide-arrow-down', 'size-3', ['aria-hidden' => 'true', 'x-show' => 'ariaSort(\''.$column['key'].'\') === \'descending\'']) }}
                        </button>
                    </th>
                @endforeach
                <th role="columnheader" class="p-3 @max-xl:hidden"><span class="sr-only">Actions</span></th>
            </tr>
        </thead>
        <tbody role="rowgroup" class="@max-xl:block">
            <template x-for="row in visible" :key="row.id">
                <tr role="row" class="border-t border-line transition-colors first:border-t-0 hover:bg-canvas @max-xl:grid @max-xl:grid-cols-[auto_minmax(0,1fr)_auto] @max-xl:items-center @max-xl:gap-x-3 @max-xl:gap-y-1.5 @max-xl:p-3" :class="table.selected.includes(row.id) && 'bg-accent-wash'">
                    <td role="cell" class="py-3.5 pr-0 pl-4 @max-xl:p-0">
                        <input type="checkbox" class="size-4 rounded accent-accent @max-xl:block" :aria-label="'Select ' + row.{{ $titleKey }}"
                               :checked="table.selected.includes(row.id)" @change="toggle(row.id)">
                    </td>
                    @foreach ($columns as $column)
                        <td role="cell" @class([
                            'px-2 py-3.5 @xl:whitespace-nowrap @max-xl:col-start-2 @max-xl:min-w-0 @max-xl:p-0 @3xl:px-3',
                            '@max-xl:col-span-2 @max-xl:flex @max-xl:items-baseline @max-xl:justify-between @max-xl:gap-3' => ! $loop->first,
                        ]) @unless ($loop->first) :class="(row.{{ $column['key'] }} ?? '') === '' && '@max-xl:!hidden'" @endunless>
                            @unless ($loop->first)
                                <span class="shrink-0 text-[10px] font-semibold tracking-[0.12em] text-slate-500 uppercase @xl:hidden" aria-hidden="true">{{ $column['label'] }}</span>
                            @endunless
                            @if ($column['badge'] ?? false)
                                <x-ui.status-badge x-bind:data-tone="toneFor(row.{{ $column['key'] }})" x-text="row.{{ $column['key'] }}" />
                            @elseif ($column['detail'] ?? false)
                                <span class="flex items-center gap-2">
                                    <span class="grid size-8 shrink-0 place-items-center rounded-full bg-accent-soft font-semibold text-accent-strong" aria-hidden="true"
                                          x-text="String(row.{{ $column['key'] }}).split(' ').slice(0, 2).map((word) => word[0]).join('').toUpperCase()"></span>
                                    <span class="min-w-0">
                                        <span class="block font-bold @max-xl:truncate" dir="auto" x-text="row.{{ $column['key'] }}"></span>
                                        <span class="block text-slate-500 @max-xl:truncate" x-text="row.{{ $column['detail'] }}"></span>
                                    </span>
                                </span>
                            @else
                                <span @class(['@max-xl:min-w-0 @max-xl:text-right' => ! $loop->first, '@max-xl:font-bold' => $loop->first])>
                                    <span dir="auto" x-text="row.{{ $column['key'] }}"></span>
                                    @if ($column['under'] ?? false)
                                        <span class="block font-normal text-slate-500" x-text="row.{{ $column['under'] }}"></span>
                                    @endif
                                </span>
                            @endif
                        </td>
                    @endforeach
                    <td role="cell" class="px-3 py-3.5 text-right @3xl:px-4 @max-xl:col-start-3 @max-xl:row-start-1 @max-xl:p-0">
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
