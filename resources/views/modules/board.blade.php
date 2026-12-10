@php
    use App\Models\Task;

    $id = "board-$side";
    $tones = ['To do' => 'bg-slate-400', 'In progress' => 'bg-accent', 'Review' => 'bg-accent-strong', 'Done' => 'bg-signal'];
@endphp
<div class="@container p-3 sm:p-4" x-data="taskView({{ Js::from(\App\Support\TaskModuleConfig::make('board')) }})">
    <x-ui.needs-event>
        <x-ui.source-status />
        <div class="flex items-center justify-between gap-2">
            <p class="text-xs text-slate-500">Drag a card, or use its status menu.</p>
            <x-ui.button variant="primary" @click="openCreate()">{{ svg('lucide-plus', 'size-3.5', ['aria-hidden' => 'true']) }} New task</x-ui.button>
        </div>
        <p class="rounded-xl bg-rose-50 p-3 text-xs text-rose-700" role="alert" x-show="notice && inspectedId === null" x-text="notice"></p>

        <div class="overflow-x-auto pb-2">
            <div class="mt-3 grid min-w-[680px] grid-cols-4 gap-3">
                @foreach (Task::STATUSES as $status)
                    <section class="min-h-48 rounded-2xl bg-white p-2.5 shadow-soft ring-2 transition" aria-label="{{ $status }}"
                             x-data="{ over: false }" :class="over ? 'ring-accent/40' : 'ring-transparent'"
                             @dragover.prevent @dragenter="over = true" @dragleave.self="over = false" @drop="over = false"
                             @drop.prevent="drop('status', '{{ $status }}')">
                        <h3 class="mb-3 flex items-center justify-between px-1.5 pt-1 text-xs font-bold text-ink">
                            <span class="flex items-center gap-2"><span class="size-2 rounded-full {{ $tones[$status] }}" aria-hidden="true"></span>{{ $status }}</span>
                            <span class="grid min-w-6 place-items-center rounded-full bg-canvas px-2 py-0.5 text-[11px] font-semibold text-slate-600" x-text="column('{{ $status }}').length"></span>
                        </h3>
                        <ul class="space-y-2.5">
                            <li class="rounded-2xl border-2 border-dashed border-line px-3 py-8 text-center text-xs text-slate-400" x-show="!column('{{ $status }}').length">Drop a task here</li>
                            <template x-for="task in column('{{ $status }}')" :key="task.id">
                                <li class="cursor-grab rounded-2xl bg-canvas p-3 text-xs transition hover:-translate-y-0.5 hover:shadow-soft active:cursor-grabbing" draggable="true" @dragstart="drag($event, task.id)">
                                    <button type="button" class="block w-full text-left text-[13px] leading-snug font-bold" dir="auto" @click="inspect(task.id)" x-text="task.title"></button>
                                    <div class="mt-2 flex flex-wrap gap-1">
                                        <x-ui.status-badge x-bind:data-tone="task.priority === 'High' ? 'pending' : 'neutral'" x-text="task.priority"></x-ui.status-badge>
                                        <template x-for="tag in (task.tags ?? '').split(',').map((t) => t.trim()).filter(Boolean)">
                                            <span class="rounded-full bg-white px-2.5 py-1 text-[11px] text-slate-600" x-text="tag"></span>
                                        </template>
                                    </div>
                                    <div class="mt-3 flex items-center gap-2 text-slate-500">
                                        <span class="grid size-6 place-items-center rounded-full bg-white text-[10px] font-bold text-accent-strong" :title="task.owner" x-text="task.owner.slice(0, 2).toUpperCase()"></span>
                                        <span class="flex items-center gap-1 whitespace-nowrap" x-show="task.due">{{ svg('lucide-calendar', 'size-3', ['aria-hidden' => 'true']) }}<span x-text="task.due"></span></span>
                                    </div>
                                    <select class="control mt-3 !rounded-full !py-1.5 !text-[11px]" :aria-label="'Status of ' + task.title"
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
