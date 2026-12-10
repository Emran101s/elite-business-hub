@php
    use App\Models\CalendarEntry;

    $id = "calendar-$side";
    $config = [
        'resource' => 'calendar',
        'needs' => ['tasks'],
        'eventScoped' => true,
        'searchKeys' => ['title'],
        'categories' => CalendarEntry::CATEGORIES,
        'defaults' => ['event_id' => null, 'title' => '', 'category' => 'Production', 'date' => '', 'starts_at' => '', 'ends_at' => '', 'notes' => ''],
    ];
    $fields = [
        ['name' => 'title', 'label' => 'Title'],
        ['name' => 'category', 'label' => 'Category', 'type' => 'select', 'options' => CalendarEntry::CATEGORIES, 'half' => true],
        ['name' => 'date', 'label' => 'Date', 'type' => 'date', 'half' => true],
        ['name' => 'starts_at', 'label' => 'Starts', 'type' => 'time', 'half' => true],
        ['name' => 'ends_at', 'label' => 'Ends', 'type' => 'time', 'half' => true],
        ['name' => 'notes', 'label' => 'Notes', 'type' => 'textarea'],
    ];
    $chip = "{ 'bg-dark text-white': item.layer === 'Production', 'bg-accent-soft text-accent-text': item.layer === 'Logistics', 'bg-emerald-50 text-emerald-700': item.layer === 'Approvals', 'bg-slate-200 text-ink': item.layer === 'Meetings', 'border border-line bg-white text-slate-600': item.layer === 'Tasks' }";
    $dot = "{ 'bg-dark': layer === 'Production', 'bg-accent': layer === 'Logistics', 'bg-signal': layer === 'Approvals', 'bg-slate-400': layer === 'Meetings', 'bg-white ring-1 ring-slate-400': layer === 'Tasks' }";
@endphp
<div class="@container p-3 sm:p-4" x-data="calendarView({{ Js::from($config) }})">
    <x-ui.needs-event>
        <x-ui.source-status />
        <div class="flex flex-wrap items-center gap-2">
            <div class="flex rounded-full bg-white p-1 shadow-soft" role="group" aria-label="Calendar view">
                @foreach (['Month', 'Week', 'Agenda'] as $mode)
                    <button type="button" class="rounded-full px-4 py-1.5 text-xs font-semibold text-slate-600 transition-colors" :class="mode === '{{ $mode }}' ? 'bg-dark !text-white' : 'hover:text-ink'"
                            :aria-pressed="mode === '{{ $mode }}'" @click="mode = '{{ $mode }}'">{{ $mode }}</button>
                @endforeach
            </div>
            <x-ui.button class="!size-9 !p-0" @click="step(-1)" aria-label="Previous">{{ svg('lucide-chevron-left', 'size-3.5', ['aria-hidden' => 'true']) }}</x-ui.button>
            <x-ui.button @click="goToday()">Today</x-ui.button>
            <x-ui.button class="!size-9 !p-0" @click="step(1)" aria-label="Next">{{ svg('lucide-chevron-right', 'size-3.5', ['aria-hidden' => 'true']) }}</x-ui.button>
            <strong class="mx-1 text-base font-bold tracking-tight" x-text="heading" aria-live="polite"></strong>
            <x-ui.button variant="primary" class="ml-auto" @click="openCreate({ date: selectedDay })">{{ svg('lucide-plus', 'size-3.5', ['aria-hidden' => 'true']) }} New activity</x-ui.button>
        </div>

        <div class="mt-3 flex flex-wrap gap-1.5" aria-label="Layers">
            <template x-for="layer in layers" :key="layer">
                <button type="button" class="flex items-center gap-1.5 rounded-full bg-white px-3 py-1.5 text-xs font-semibold shadow-soft transition-opacity" :class="hiddenLayers.includes(layer) ? 'text-slate-400 line-through opacity-60' : 'text-ink'"
                        :aria-pressed="!hiddenLayers.includes(layer)" @click="toggleLayer(layer)">
                    <span class="size-2 rounded-full" :class="{{ $dot }}" aria-hidden="true"></span><span x-text="layer"></span>
                </button>
            </template>
        </div>

        <div class="mt-3" x-show="mode !== 'Agenda'">
            <div class="grid grid-cols-7 text-center text-[10px] font-semibold tracking-[0.12em] text-slate-500 uppercase">
                @foreach (['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $day)
                    <div class="py-2">{{ $day }}</div>
                @endforeach
            </div>
            <div class="grid grid-cols-7 gap-px overflow-hidden rounded-2xl bg-line shadow-soft">
                <template x-for="day in days" :key="day">
                    <button type="button" class="flex min-h-20 min-w-0 flex-col items-stretch gap-1 bg-white p-1.5 text-left text-[10px] transition-colors hover:bg-accent-wash"
                            :class="{ '!bg-canvas text-slate-400': !inMonth(day), 'ring-2 ring-accent ring-inset': day === selectedDay, 'min-h-44': mode === 'Week' }"
                            :aria-label="[dayNumber(day), ...on(day).map((item) => item.title), longDay(day), on(day).length + ' items'].join(' ')" @click="selectedDay = day">
                        <span class="grid size-5 place-items-center self-start rounded-full text-[10px] font-semibold" :class="isToday(day) && 'bg-accent-strong font-bold text-white'" x-text="dayNumber(day)"></span>
                        <template x-for="item in on(day).slice(0, mode === 'Week' ? 8 : 2)" :key="item.key">
                            <span class="truncate rounded-md px-1.5 py-0.5 font-medium" :class="{{ $chip }}" x-text="item.title"></span>
                        </template>
                        <span class="text-slate-500" x-show="on(day).length > (mode === 'Week' ? 8 : 2)" x-text="'+' + (on(day).length - (mode === 'Week' ? 8 : 2))"></span>
                    </button>
                </template>
            </div>
        </div>

        <div class="mt-3 space-y-4" x-show="mode === 'Agenda'">
            <template x-for="day in agenda" :key="day">
                <div>
                    <h4 class="text-xs font-bold text-accent-strong" x-text="longDay(day)"></h4>
                    <ul class="mt-1.5 space-y-2">
                        <template x-for="item in on(day)" :key="item.key">
                            <li class="flex items-center gap-2 rounded-2xl bg-white px-3 py-2.5 text-xs shadow-soft">
                                <span class="rounded-md px-1.5 py-0.5 font-medium" :class="{{ $chip }}" x-text="item.layer"></span>
                                <span class="text-slate-500" x-text="item.starts_at ?? ''"></span><span class="font-semibold" dir="auto" x-text="item.title"></span>
                            </li>
                        </template>
                    </ul>
                </div>
            </template>
            <p class="text-xs text-slate-500" x-show="!agenda.length">Nothing scheduled this month.</p>
        </div>

        <section class="mt-3 overflow-hidden rounded-2xl bg-white shadow-soft" aria-label="Selected day">
            <h3 class="border-b border-line px-5 py-3.5 text-xs font-bold text-accent-strong" x-text="longDay(selectedDay)"></h3>
            <ul class="space-y-3 p-5 text-xs">
                <template x-for="item in on(selectedDay)" :key="item.key">
                    <li class="flex items-start justify-between gap-2">
                        <div>
                            <div class="font-semibold" dir="auto" x-text="item.title"></div>
                            <div class="text-slate-500" x-text="[item.layer, [item.starts_at, item.ends_at].filter(Boolean).join('–'), item.notes].filter(Boolean).join(' · ')"></div>
                        </div>
                        <button type="button" class="rounded-full bg-canvas px-3 py-1 font-semibold transition-colors hover:bg-accent-soft hover:text-accent-text" x-show="item.layer !== 'Tasks'" @click="inspect(item.id)">Edit</button>
                    </li>
                </template>
                <li class="text-slate-500" x-show="!on(selectedDay).length">Nothing on this day.</li>
            </ul>
        </section>
    </x-ui.needs-event>

    <x-ui.record-inspector :id="$id.'-inspector'" eyebrow="ORBIT / CALENDAR" x-ref="inspector" @close="inspectedId = null">
        <x-slot:title><span x-text="inspected ? inspected.title : 'New activity'"></span></x-slot:title>
        <x-ui.record-form :$id :$fields>
            @can('delete-records')
                <x-ui.button variant="danger-soft" x-show="inspectedId !== null" @click="confirmRemoveOne({ title: 'Delete this activity?', message: 'It will be removed from the calendar.' })">Delete</x-ui.button>
            @endcan
        </x-ui.record-form>
    </x-ui.record-inspector>
</div>
