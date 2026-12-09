@php
    use App\Models\Event;

    $config = [
        'resource' => 'events',
        'needs' => ['clients'],
        'defaults' => ['name' => '', 'client_id' => null, 'venue' => '', 'starts_on' => '', 'ends_on' => '', 'status' => 'Planned'],
    ];
    $fields = [
        ['name' => 'name', 'label' => 'Event name'],
        ['name' => 'client_id', 'label' => 'Client', 'type' => 'lookup', 'source' => 'clients'],
        ['name' => 'venue', 'label' => 'Venue'],
        ['name' => 'starts_on', 'label' => 'Starts', 'type' => 'date', 'half' => true],
        ['name' => 'ends_on', 'label' => 'Ends', 'type' => 'date', 'half' => true],
        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => Event::STATUSES],
    ];
@endphp
<div class="flex min-w-0 items-center gap-2 rounded-xl border border-line bg-canvas px-3 py-1 text-xs transition-colors focus-within:border-gold hover:border-gold/50" x-data="resourceList({{ Js::from($config) }})">
    <span class="size-2 shrink-0 rounded-full" :class="activeEvent ? 'bg-signal' : 'bg-slate-300'" aria-hidden="true"></span>
    <label for="active-event" class="shrink-0 text-slate-500">Active event</label>
    <select id="active-event" class="max-w-56 min-w-0 truncate bg-transparent py-1 font-semibold" @change="activeEventId = Number($event.target.value) || null">
        <option value="" :selected="!activeEvent">No event selected</option>
        <template x-for="event in $store.data.rows('events')" :key="event.id">
            <option :value="event.id" :selected="event.id === activeEventId" x-text="event.name"></option>
        </template>
    </select>
    <button type="button" class="p-1" x-show="activeEvent" x-cloak @click="inspect(activeEventId)" aria-label="Edit active event" title="Edit event">
        {{ svg('lucide-pencil', 'size-3.5', ['aria-hidden' => 'true']) }}
    </button>
    <button type="button" class="p-1 text-gold-muted" @click="openCreate()" aria-label="New event" title="New event">
        {{ svg('lucide-plus', 'size-4', ['aria-hidden' => 'true']) }}
    </button>

    <x-ui.record-inspector id="event-inspector" eyebrow="ORBIT / EVENT" x-ref="inspector" @close="inspectedId = null">
        <x-slot:title><span x-text="inspected ? inspected.name : 'New event'"></span></x-slot:title>
        <x-ui.record-form id="event" :$fields>
            @can('delete-records')
                <x-ui.button variant="danger" x-show="inspectedId !== null"
                             @click="window.confirm('Delete this event? Its tasks and calendar entries will be hidden with it.') && removeOne()">Delete event</x-ui.button>
            @endcan
        </x-ui.record-form>
    </x-ui.record-inspector>
</div>
