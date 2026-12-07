{{-- Local development only. Placeholder content: nothing here is event data or saved anywhere. --}}
@php
    $statuses = ['Active', 'Inactive', 'Pending'];
    $id = "gallery-$side";
    $table = [
        'key' => 'gallery',
        'rows' => collect(range(1, 6))->map(fn (int $number): array => [
            'id' => $number,
            'name' => "Example row $number",
            'note' => 'Placeholder',
            'group' => $number % 2 ? 'Group A' : 'Group B',
            'status' => $statuses[($number - 1) % 3],
        ])->all(),
        'newRow' => ['name' => 'Example row', 'note' => 'Placeholder', 'group' => 'Group A', 'status' => 'Pending'],
        'searchKeys' => ['name', 'group'],
        'filterKey' => 'status',
        'tones' => ['Active' => 'positive', 'Pending' => 'pending', 'Inactive' => 'neutral'],
        'activityTypes' => array_keys(config('orbit.activity_types')),
        'author' => auth()->user()->name,
    ];
    $columns = [
        ['key' => 'name', 'label' => 'Name', 'detail' => 'note'],
        ['key' => 'group', 'label' => 'Group'],
        ['key' => 'status', 'label' => 'Status', 'badge' => true],
    ];
@endphp
<div class="@container space-y-4 p-4" x-data="dataTable({{ Js::from($table) }})">
    <p class="rounded-xl bg-gold-wash px-3 py-2 text-xs text-gold-text">
        <strong>Examples only.</strong> Placeholder content, local development only. Nothing is saved.
    </p>

    <div class="grid grid-cols-1 gap-2 @xs:grid-cols-3">
        <x-ui.metric-card label="Total"><span x-text="table.rows.length"></span></x-ui.metric-card>
        <x-ui.metric-card label="Active"><span x-text="count('Active')"></span></x-ui.metric-card>
        <x-ui.metric-card label="Pending"><span x-text="count('Pending')"></span></x-ui.metric-card>
    </div>

    <x-ui.search-filter-bar :$id :$statuses>
        <x-ui.button variant="primary" @click="addRow()">
            {{ svg('lucide-plus', 'size-3.5', ['aria-hidden' => 'true']) }} Add example
        </x-ui.button>
    </x-ui.search-filter-bar>

    <x-ui.bulk-action-bar>
        <x-ui.button variant="on-dark" @click="mark('Active')">Mark active</x-ui.button>
        <x-ui.button variant="on-dark" @click="mark('Inactive')">Mark inactive</x-ui.button>
        <x-ui.button variant="danger" @click="askDelete()">Delete</x-ui.button>
    </x-ui.bulk-action-bar>

    <x-ui.data-table caption="Example records" :$columns class="rounded-[16px] border border-line" />

    <div class="rounded-[16px] border border-line">
        <h3 class="px-4 pt-3 text-xs font-semibold">Loading state</h3>
        <x-ui.loading-state label="Example loading state" />
    </div>

    <x-ui.confirm-dialog :id="$id.'-confirm'" title="Delete selected rows?" confirm-label="Delete" on-confirm="confirmDelete()"
                         x-ref="confirm" @close="pendingDelete = []">
        <span x-text="pendingDelete.length"></span> selected example row(s) will be removed.
    </x-ui.confirm-dialog>

    <x-ui.record-inspector :id="$id.'-inspector'" x-ref="inspector" @close="inspectedId = null">
        <x-slot:title><span x-text="inspected?.name"></span></x-slot:title>

        <form class="space-y-3" @submit.prevent="save()" novalidate>
            <x-ui.field label="Name" :for="$id.'-name'" error="draftError">
                <x-ui.input :id="$id.'-name'" x-model="draft.name" x-bind:aria-invalid="!!draftError" />
            </x-ui.field>
            <x-ui.field label="Status" :for="$id.'-status'">
                <x-ui.select :id="$id.'-status'" :options="$statuses" x-model="draft.status" />
            </x-ui.field>
            <x-ui.button type="submit" variant="primary">Save changes</x-ui.button>
        </form>

        <x-ui.activity-timeline :id="$id.'-activity'" class="mt-8" />
    </x-ui.record-inspector>
</div>
