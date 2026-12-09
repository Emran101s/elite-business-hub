@props([
    'id', 'columns', 'fields', 'statuses', 'noun', 'addLabel', 'titleKey' => 'name',
    'canWrite' => true, 'canDelete' => false, 'emptyIcon' => 'inbox',
])
{{-- Complete list module. Must sit inside a resourceList component. --}}
<x-ui.source-status />

<x-ui.search-filter-bar :$id :$statuses>
    @if ($canWrite)
        <x-ui.button variant="primary" @click="openCreate()">
            {{ svg('lucide-plus', 'size-3.5', ['aria-hidden' => 'true']) }} {{ $addLabel }}
        </x-ui.button>
    @endif
</x-ui.search-filter-bar>

<p class="rounded-2xl bg-rose-50 px-4 py-3 text-xs font-medium text-rose-700" role="alert" x-show="notice && inspectedId === null" x-cloak x-text="notice"></p>

@if ($canWrite || $canDelete)
    <x-ui.bulk-action-bar>
        {{ $bulk ?? '' }}
        @if ($canDelete)
            <x-ui.button variant="danger" @click="askDelete()">Delete</x-ui.button>
        @endif
    </x-ui.bulk-action-bar>
@endif

<x-ui.data-table :caption="ucfirst($noun).' records'" :$columns :$titleKey class="rounded-2xl bg-white shadow-soft"
                 x-show="rows.length" x-cloak />

<x-ui.empty-state :icon="$emptyIcon" :title="'No '.$noun.'s yet'" x-show="!rows.length && !source.loading && !source.error" x-cloak>
    {{ $canWrite ? 'Use "'.$addLabel.'" to create the first one.' : 'Nothing has been added yet.' }}
</x-ui.empty-state>

<x-ui.confirm-dialog :id="$id.'-confirm'" :title="'Delete selected '.$noun.'s?'" confirm-label="Delete" on-confirm="confirmDelete()"
                     x-ref="confirm" @close="pendingDelete = []">
    <span x-text="pendingDelete.length"></span> selected {{ $noun }}(s) will be removed from the lists.
</x-ui.confirm-dialog>

<x-ui.record-inspector :id="$id.'-inspector'" x-ref="inspector" @close="inspectedId = null">
    <x-slot:title><span x-text="inspected ? inspected.{{ $titleKey }} : 'New {{ $noun }}'"></span></x-slot:title>

    <x-ui.record-form :$id :$fields :$canWrite />
    {{ $slot }}
</x-ui.record-inspector>
