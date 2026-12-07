@php
    use App\Models\Task;

    $id = "tasks-$side";
    $canDelete = auth()->user()->can('delete-records');
    $columns = [
        ['key' => 'title', 'label' => 'Task', 'under' => 'owner'],
        ['key' => 'priority', 'label' => 'Priority'],
        ['key' => 'due', 'label' => 'Due'],
        ['key' => 'status', 'label' => 'Status', 'badge' => true],
        ['key' => 'stream', 'label' => 'Workstream'],
    ];
@endphp
<div class="@container p-4" x-data="taskView({{ Js::from(\App\Support\TaskModuleConfig::make('tasks')) }})">
    <x-ui.needs-event>
        <x-ui.source-status />
        <x-ui.search-filter-bar :$id :statuses="Task::STATUSES">
            <x-ui.button variant="primary" @click="openCreate()">{{ svg('lucide-plus', 'size-3.5', ['aria-hidden' => 'true']) }} New task</x-ui.button>
        </x-ui.search-filter-bar>
        <p class="rounded-xl bg-rose-50 p-3 text-xs text-rose-700" role="alert" x-show="notice && inspectedId === null" x-text="notice"></p>

        <x-ui.bulk-action-bar>
            <label class="sr-only" for="{{ $id }}-bulk-status">Set status</label>
            <select id="{{ $id }}-bulk-status" class="rounded-lg bg-white px-2 py-1.5 text-ink" x-model="bulkStatus">
                <option value="">Set status…</option>
                @foreach (Task::STATUSES as $status)
                    <option>{{ $status }}</option>
                @endforeach
            </select>
            <label class="sr-only" for="{{ $id }}-bulk-owner">Assign owner</label>
            <select id="{{ $id }}-bulk-owner" class="rounded-lg bg-white px-2 py-1.5 text-ink" x-model="bulkOwner">
                <option value="">Assign to…</option>
                <option value="none">Unassigned</option>
                <template x-for="user in $store.data.rows('users')" :key="user.id">
                    <option :value="user.id" x-text="user.name"></option>
                </template>
            </select>
            <x-ui.button variant="on-dark" @click="applyBulk()">Apply</x-ui.button>
            @if ($canDelete)
                <x-ui.button variant="danger" @click="askDelete()">Delete</x-ui.button>
            @endif
        </x-ui.bulk-action-bar>

        <x-ui.data-table caption="Tasks" :$columns title-key="title" class="rounded-[16px] border border-line" x-show="rows.length" />
        <x-ui.empty-state icon="list-checks" title="No tasks yet" x-show="!rows.length && !source.loading">
            Use "New task" to plan the first piece of work for this event.
        </x-ui.empty-state>

        <x-ui.confirm-dialog :id="$id.'-confirm'" title="Delete selected tasks?" confirm-label="Delete" on-confirm="confirmDelete()"
                             x-ref="confirm" @close="pendingDelete = []">
            <span x-text="pendingDelete.length"></span> selected task(s) will be removed.
        </x-ui.confirm-dialog>
    </x-ui.needs-event>

    <x-ui.task-editor :$id />
</div>
