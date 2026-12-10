@php($id = "timeline-$side")
<div class="@container p-3 sm:p-4" x-data="taskView({{ Js::from(\App\Support\TaskModuleConfig::make('timeline')) }})">
    <x-ui.needs-event>
        <x-ui.source-status />
        <div class="flex flex-wrap items-center gap-2">
            <x-ui.button class="!size-9 !p-0" @click="pan(-7)" aria-label="Earlier">{{ svg('lucide-chevron-left', 'size-3.5', ['aria-hidden' => 'true']) }}</x-ui.button>
            <x-ui.button @click="showToday()">Today</x-ui.button>
            <x-ui.button class="!size-9 !p-0" @click="pan(7)" aria-label="Later">{{ svg('lucide-chevron-right', 'size-3.5', ['aria-hidden' => 'true']) }}</x-ui.button>
            <x-ui.button class="!size-9 !p-0" @click="zoom(-1)" aria-label="Zoom out">{{ svg('lucide-zoom-out', 'size-3.5', ['aria-hidden' => 'true']) }}</x-ui.button>
            <x-ui.button class="!size-9 !p-0" @click="zoom(1)" aria-label="Zoom in">{{ svg('lucide-zoom-in', 'size-3.5', ['aria-hidden' => 'true']) }}</x-ui.button>
            <x-ui.button variant="primary" class="ml-auto" @click="openCreate()">{{ svg('lucide-plus', 'size-3.5', ['aria-hidden' => 'true']) }} New task</x-ui.button>
        </div>

        <div class="mt-3 flex overflow-hidden rounded-2xl bg-white text-xs shadow-soft" x-show="gantt.rows.length">
            <div class="w-24 shrink-0 border-r border-line bg-white @md:w-40 @4xl:w-64">
                <div class="flex h-10 items-center border-b border-line px-3 text-[10px] font-semibold tracking-[0.12em] text-slate-500 uppercase"><span class="truncate"><span class="hidden @md:inline">Workstream / </span>Task</span></div>
                <template x-for="row in gantt.rows" :key="row.task.id">
                    <button type="button" class="block h-8 w-full truncate border-b border-line px-3 text-left transition-colors hover:bg-accent-wash" @click="inspect(row.task.id)">
                        <span class="hidden text-slate-500 @md:inline" x-show="row.task.stream" x-text="row.task.stream + ' · '"></span><span class="font-semibold" x-text="row.task.title"></span>
                    </button>
                </template>
            </div>
            <div class="min-w-0 flex-1 overflow-x-auto" x-ref="chart" tabindex="0" aria-label="Timeline chart">
                <div class="relative" :style="`width: ${gantt.width}px`">
                    <div class="flex h-10 border-b border-line text-slate-600">
                        <template x-for="day in gantt.days" :key="day">
                            <div class="shrink-0 overflow-hidden text-center text-[10px] leading-5" :style="`width: ${dayWidth}px`">
                                <div class="font-bold text-accent-strong" x-text="dayLabel(day) === '1' || day === gantt.days[0] ? monthLabel(day) : '&nbsp;'"></div>
                                <div x-text="dayLabel(day)"></div>
                            </div>
                        </template>
                    </div>
                    <div class="relative bg-[repeating-linear-gradient(to_bottom,transparent_0_31px,var(--color-line)_31px_32px)]" :style="`height: ${gantt.height}px`">
                        <div class="absolute inset-y-0 w-0.5 bg-accent/70" :style="`left: ${gantt.todayX}px`" aria-hidden="true"></div>
                        <svg class="pointer-events-none absolute inset-0" :width="gantt.width" :height="gantt.height" aria-hidden="true"
                             x-html="gantt.links.map((l) => `<path d='M${l.x1} ${l.y1} H${l.x1 + 6} V${l.y2} H${l.x2}' fill='none' stroke='#A4A19C' stroke-width='1.5'/>`).join('')"></svg>
                        <template x-for="row in gantt.rows" :key="row.task.id">
                            <button type="button" class="absolute h-4 shadow-sm transition hover:brightness-110"
                                    :class="row.task.is_milestone ? 'rotate-45 scale-75 rounded-sm' : 'rounded-full'"
                                    :style="`left: ${row.x}px; top: ${row.y + 8}px; width: ${row.task.is_milestone ? 16 : row.width}px; background: ${colour(row.task)}; opacity: ${row.task.status === 'Done' ? 0.45 : 1}`"
                                    :aria-label="`${row.task.title}, ${row.task.status}${row.task.due ? ', due ' + row.task.due : ''}`" :title="row.task.title"
                                    @click="inspect(row.task.id)"></button>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <x-ui.empty-state icon="clock-3" title="Nothing scheduled" x-show="!gantt.rows.length && !source.loading">
            Give tasks a start or due date to place them on the timeline.
        </x-ui.empty-state>
        <p class="text-xs text-slate-500" x-show="gantt.unscheduled.length">
            <span x-text="gantt.unscheduled.length"></span> task(s) without dates are not shown.
        </p>
    </x-ui.needs-event>

    <x-ui.task-editor :$id />
</div>
