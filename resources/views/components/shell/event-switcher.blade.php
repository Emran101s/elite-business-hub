@php
    use App\Models\Event;

    $config = [
        'resource' => 'events',
        'needs' => ['clients', 'tasks'],
        'defaults' => ['name' => '', 'client_id' => null, 'venue' => '', 'starts_on' => '', 'ends_on' => '', 'status' => 'Planned'],
        'tones' => ['Planned' => 'pending', 'Confirmed' => 'positive', 'Completed' => 'neutral', 'Cancelled' => 'neutral'],
    ];
    $fields = [
        ['name' => 'name', 'label' => 'Event name'],
        ['name' => 'client_id', 'label' => 'Client', 'type' => 'lookup', 'source' => 'clients'],
        ['name' => 'venue', 'label' => 'Venue'],
        ['name' => 'starts_on', 'label' => 'Starts', 'type' => 'date', 'half' => true],
        ['name' => 'ends_on', 'label' => 'Ends', 'type' => 'date', 'half' => true, 'min' => 'draft.starts_on'],
        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => Event::STATUSES],
    ];
@endphp
<div {{ $attributes->class('mx-auto flex w-full max-w-xl min-w-0 items-center gap-1 rounded-full bg-white py-0.5 pr-0.5 pl-3 text-xs shadow-soft sm:gap-2 sm:py-1.5 sm:pr-2 sm:pl-4 ring-1 ring-transparent transition focus-within:ring-accent') }}
     x-data="eventEditor({{ Js::from($config) }})">
    <span class="size-2 shrink-0 rounded-full max-sm:hidden" :class="activeEvent ? 'bg-signal' : 'bg-slate-300'" aria-hidden="true"></span>
    <label for="active-event" class="shrink-0 text-slate-500 max-sm:sr-only">Active event</label>
    <select id="active-event" x-ref="activeSelect" class="min-w-0 flex-1 truncate bg-transparent py-1.5 font-semibold" @change="selectEvent(Number($event.target.value) || null)">
        <option value="" :selected="!activeEvent">No event selected</option>
        <template x-for="event in $store.data.rows('events')" :key="event.id">
            <option :value="event.id" :selected="event.id === activeEventId" x-text="event.name"></option>
        </template>
    </select>
    <button type="button" class="grid size-10 shrink-0 place-items-center rounded-full text-slate-500 sm:size-7 hover:bg-canvas hover:text-ink" x-show="activeEvent" x-cloak @click="inspect(activeEventId)" aria-label="Edit active event" title="Edit event">
        {{ svg('lucide-pencil', 'size-3.5', ['aria-hidden' => 'true']) }}
    </button>
    <button type="button" class="grid size-10 shrink-0 place-items-center rounded-full bg-dark sm:size-8 text-white hover:bg-accent" @click="openCreate()" aria-label="New event" title="New event">
        {{ svg('lucide-plus', 'size-4', ['aria-hidden' => 'true']) }}
    </button>
    <span class="sr-only" role="status" x-text="announcement"></span>

    <x-ui.record-inspector id="event-inspector" eyebrow="ORBIT / EVENT" x-ref="inspector" @close="inspectedId = null">
        <x-slot:title><span x-text="inspected ? inspected.name : 'New event'"></span></x-slot:title>
        <x-slot:meta>
            <template x-if="inspected">
                <div class="mt-2.5 flex flex-wrap items-center gap-x-2.5 gap-y-1.5 text-xs text-slate-500">
                    <x-ui.status-badge x-bind:data-tone="toneFor(inspected.status)" x-text="inspected.status"></x-ui.status-badge>
                    <span x-show="summary" x-text="summary"></span>
                </div>
            </template>
        </x-slot:meta>

        <div class="mb-4 rounded-2xl bg-white p-4 shadow-soft" x-show="inspected" x-cloak>
            <div class="flex items-baseline justify-between gap-3 text-xs">
                <h3 class="font-bold">Task progress</h3>
                <span class="text-slate-500" x-text="progressLabel"></span>
            </div>
            <div class="mt-2.5 h-2 overflow-hidden rounded-full bg-canvas" role="progressbar" aria-label="Tasks done" aria-valuemin="0" aria-valuemax="100"
                 :aria-valuenow="progressReady ? (progress.readiness ?? 0) : null" :aria-valuetext="progressLabel">
                <div class="h-full rounded-full bg-accent transition-all" :style="{ width: (progressReady ? (progress.readiness ?? 0) : 0) + '%' }"></div>
            </div>
            <p class="mt-2.5 flex flex-wrap gap-x-3 gap-y-1 text-[11px] text-slate-500" x-show="progressReady && progress.total">
                <span x-text="progress.open + ' open'"></span>
                <span class="font-semibold text-rose-700" x-show="progress.overdue" x-text="progress.overdue + ' overdue'"></span>
                <span x-show="progress.nextMilestone">Next milestone: <bdi x-text="progress.nextMilestone?.title"></bdi></span>
            </p>
        </div>

        <x-ui.record-form id="event" :$fields>
            @can('delete-records')
                <x-ui.button variant="danger-soft" x-show="inspectedId !== null"
                             @click="confirmRemoveOne({ title: 'Delete this event?', message: 'Its tasks and calendar entries will be hidden with it.' })">Delete event</x-ui.button>
            @endcan
        </x-ui.record-form>
    </x-ui.record-inspector>
</div>
