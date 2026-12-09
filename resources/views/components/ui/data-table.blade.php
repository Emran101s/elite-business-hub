@props(['caption', 'columns', 'titleKey' => 'name'])
{{--
    Works with the dataTable component. Each column: key, label, and optionally
    badge (render as a status badge) and detail (a second key shown under the value).
--}}
<div {{ $attributes->class('overflow-x-auto') }}>
    <table class="w-full min-w-[420px] text-left text-xs">
        <caption class="sr-only">{{ $caption }}</caption>
        <thead class="text-slate-500">
            <tr>
                <th class="w-10 p-3">
                    <input type="checkbox" class="accent-accent" aria-label="Select all visible rows"
                           :checked="headerState === 'all'" x-effect="$el.indeterminate = headerState === 'mixed'"
                           :disabled="!visible.length" @change="toggleAll()">
                </th>
                @foreach ($columns as $column)
                    <th class="p-3" :aria-sort="ariaSort('{{ $column['key'] }}')">
                        <button type="button" class="inline-flex items-center gap-1 text-[10px] font-semibold tracking-[0.12em] uppercase" @click="sortBy('{{ $column['key'] }}')">
                            {{ $column['label'] }}
                            {{ svg('lucide-arrow-up', 'size-3', ['aria-hidden' => 'true', 'x-show' => 'ariaSort(\''.$column['key'].'\') === \'ascending\'']) }}
                            {{ svg('lucide-arrow-down', 'size-3', ['aria-hidden' => 'true', 'x-show' => 'ariaSort(\''.$column['key'].'\') === \'descending\'']) }}
                        </button>
                    </th>
                @endforeach
                <th class="p-3"><span class="sr-only">Actions</span></th>
            </tr>
        </thead>
        <tbody>
            <template x-for="row in visible" :key="row.id">
                <tr class="border-t border-line transition-colors hover:bg-canvas" :class="table.selected.includes(row.id) && 'bg-accent-wash'">
                    <td class="p-3">
                        <input type="checkbox" class="accent-accent" :aria-label="'Select ' + row.{{ $titleKey }}"
                               :checked="table.selected.includes(row.id)" @change="toggle(row.id)">
                    </td>
                    @foreach ($columns as $column)
                        <td class="p-3">
                            @if ($column['badge'] ?? false)
                                <x-ui.status-badge x-bind:data-tone="toneFor(row.{{ $column['key'] }})" x-text="row.{{ $column['key'] }}" />
                            @elseif ($column['detail'] ?? false)
                                <span class="flex items-center gap-2">
                                    <span class="grid size-8 shrink-0 place-items-center rounded-full bg-accent-soft font-semibold text-accent-strong" aria-hidden="true"
                                          x-text="String(row.{{ $column['key'] }}).split(' ').slice(0, 2).map((word) => word[0]).join('').toUpperCase()"></span>
                                    <span class="min-w-0">
                                        <span class="block font-semibold" dir="auto" x-text="row.{{ $column['key'] }}"></span>
                                        <span class="block text-slate-500" x-text="row.{{ $column['detail'] }}"></span>
                                    </span>
                                </span>
                            @else
                                <span dir="auto" x-text="row.{{ $column['key'] }}"></span>
                                @if ($column['under'] ?? false)
                                    <span class="block text-slate-500" x-text="row.{{ $column['under'] }}"></span>
                                @endif
                            @endif
                        </td>
                    @endforeach
                    <td class="p-3 text-right">
                        <x-ui.button @click="inspect(row.id)" x-bind:aria-label="'View ' + row.{{ $titleKey }}">View</x-ui.button>
                    </td>
                </tr>
            </template>
        </tbody>
    </table>

    <x-ui.empty-state icon="search-x" title="No matching records" x-show="!visible.length" x-cloak>
        Change the search or filter to see records.
    </x-ui.empty-state>
</div>
