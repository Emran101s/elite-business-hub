@props(['id'])
@php
    use App\Models\Task;

    $fields = [
        ['name' => 'title', 'label' => 'Title'],
        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => Task::STATUSES, 'half' => true],
        ['name' => 'priority', 'label' => 'Priority', 'type' => 'select', 'options' => Task::PRIORITIES, 'half' => true],
        ['name' => 'owner_id', 'label' => 'Owner', 'type' => 'lookup', 'source' => 'users', 'half' => true],
        ['name' => 'workstream', 'label' => 'Workstream', 'half' => true],
        ['name' => 'start_on', 'label' => 'Starts', 'type' => 'date', 'half' => true],
        ['name' => 'due_on', 'label' => 'Due', 'type' => 'date', 'half' => true],
        ['name' => 'tags', 'label' => 'Tags (comma separated)'],
        ['name' => 'is_milestone', 'label' => 'Milestone', 'type' => 'checkbox'],
    ];
@endphp
<x-ui.record-inspector :id="$id.'-inspector'" eyebrow="ORBIT / TASK" x-ref="inspector" @close="inspectedId = null">
    <x-slot:title><span x-text="inspected ? inspected.title : 'New task'"></span></x-slot:title>
    <x-ui.record-form :$id :$fields>
        @can('delete-records')
            <x-ui.button variant="danger" x-show="inspectedId !== null" @click="window.confirm('Delete this task?') && removeOne()">Delete</x-ui.button>
        @endcan
    </x-ui.record-form>
    <x-ui.field label="Depends on (save to apply)" :for="$id.'-depends'" error="errors.depends_on_id" class="mt-3">
        <select id="{{ $id }}-depends" class="w-full rounded-xl border border-line bg-white px-3 py-2 text-xs" @change="draft.depends_on_id = Number($event.target.value) || null">
            <option value="" :selected="!draft.depends_on_id">Nothing</option>
            <template x-for="task in otherTasks" :key="task.id">
                <option :value="task.id" :selected="task.id === draft.depends_on_id" x-text="task.title"></option>
            </template>
        </select>
    </x-ui.field>
</x-ui.record-inspector>
