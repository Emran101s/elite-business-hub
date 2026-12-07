@php
    use App\Models\Task;

    $id = "board-$side";
@endphp
<div class="@container p-4" x-data="taskView({{ Js::from(\App\Support\TaskModuleConfig::make('board')) }})">
    <x-ui.needs-event>
        <x-ui.source-status />
        <div class="flex items-center justify-between gap-2">
            <p class="text-xs text-slate-500">Drag a card, or use its status menu.</p>
            <x-ui.button variant="primary" @click="openCreate()">{{ svg('lucide-plus', 'size-3.5', ['aria-hidden' => 'true']) }} New task</x-ui.button>
        </div>
        <p class="rounded-xl bg-rose-50 p-3 text-xs text-rose-700" role="alert" x-show="notice && inspectedId === null" x-text="notice"></p>

        <div class="overflow-x-auto pb-2">
            <div class="grid min-w-[640px] grid-cols-4 gap-2">
                @foreach (Task::STATUSES as $status)
                    <section class="min-h-48 rounded-[16px] border border-line bg-canvas p-2" aria-label="{{ $status }}"
                             @dragover.prevent @drop.prevent="drop('status', '{{ $status }}')">
                        <h3 class="mb-2 flex justify-between rounded-lg bg-navy px-3 py-2 text-xs font-semibold text-white">
                            {{ $status }} <span class="text-gold" x-text="column('{{ $status }}').length"></span>
                        </h3>
                        <ul class="space-y-2">
                            <template x-for="task in column('{{ $status }}')" :key="task.id">
                                <li class="cursor-grab rounded-[13px] border border-line bg-white p-3 text-xs shadow-sm" draggable="true" @dragstart="drag($event, task.id)">
                                    <button type="button" class="block w-full text-left font-semibold" dir="auto" @click="inspect(task.id)" x-text="task.title"></button>
                                    <div class="mt-2 flex flex-wrap gap-1">
                                        <x-ui.status-badge x-bind:data-tone="task.priority === 'High' ? 'pending' : 'neutral'" x-text="task.priority"></x-ui.status-badge>
                                        <template x-for="tag in (task.tags ?? '').split(',').map((t) => t.trim()).filter(Boolean)">
                                            <span class="rounded-full border border-line px-2 py-1" x-text="tag"></span>
                                        </template>
                                    </div>
                                    <div class="mt-2 flex items-center gap-2 text-slate-500">
                                        <span class="grid size-6 place-items-center rounded-full bg-gold-pale text-[10px] font-semibold text-gold-muted" :title="task.owner" x-text="task.owner.slice(0, 2).toUpperCase()"></span>
                                        <span x-text="task.due"></span>
                                    </div>
                                    <select class="mt-2 w-full rounded-lg border border-line bg-white p-1" :aria-label="'Status of ' + task.title"
                                            @change="move(task.id, { status: $event.target.value })">
                                        @foreach (Task::STATUSES as $option)
                                            <option :selected="task.status === '{{ $option }}'">{{ $option }}</option>
                                        @endforeach
                                    </select>
                                </li>
                            </template>
                        </ul>
                    </section>
                @endforeach
            </div>
        </div>
    </x-ui.needs-event>

    <x-ui.task-editor :$id />
</div>
