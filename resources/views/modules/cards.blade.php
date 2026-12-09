@php
    use App\Models\Opportunity;

    $config = [
        'key' => 'cards',
        'resource' => 'tasks',
        'needs' => ['events', 'clients', 'contacts', 'opportunities', 'documents', 'activities'],
        'stages' => Opportunity::STAGES,
    ];
@endphp
<div class="@container p-4" x-data="overviewView({{ Js::from($config) }})">
    <x-ui.needs-event>
        <x-ui.source-status />
        <div class="grid grid-cols-3 gap-2">
            <x-ui.metric-card label="Tasks"><span x-text="metrics.total"></span></x-ui.metric-card>
            <x-ui.metric-card label="Open"><span x-text="metrics.open"></span></x-ui.metric-card>
            <x-ui.metric-card label="Overdue"><span x-text="metrics.overdue"></span></x-ui.metric-card>
        </div>

        <div class="grid grid-cols-1 gap-3 @md:grid-cols-2">
            <x-ui.card title="Event readiness">
                <div class="text-3xl font-semibold" x-text="metrics.readiness === null ? '—' : metrics.readiness + '%'"></div>
                <p class="text-slate-500" x-text="metrics.total ? metrics.done + ' of ' + metrics.total + ' tasks done' : 'Add tasks to measure readiness.'"></p>
            </x-ui.card>

            <x-ui.card title="Progress">
                @foreach (\App\Models\Task::STATUSES as $status)
                    <div class="mb-2">
                        <div class="flex justify-between"><span>{{ $status }}</span><span x-text="eventTasks.filter((t) => t.status === '{{ $status }}').length"></span></div>
                        <div class="h-1.5 rounded-full bg-line">
                            <div class="h-1.5 rounded-full bg-accent" :style="`width: ${metrics.total ? eventTasks.filter((t) => t.status === '{{ $status }}').length / metrics.total * 100 : 0}%`"></div>
                        </div>
                    </div>
                @endforeach
            </x-ui.card>

            <x-ui.card title="Event pulse">
                <div class="font-semibold" dir="auto" x-text="activeEvent?.name"></div>
                <p class="text-slate-500" x-text="[activeEvent?.status, activeEvent?.venue, formatDate(activeEvent?.starts_on)].filter(Boolean).join(' · ')"></p>
                <p class="mt-2" x-text="metrics.nextMilestone ? 'Next milestone: ' + metrics.nextMilestone.title + ', ' + formatDate(metrics.nextMilestone.due_on) : 'No upcoming milestone.'"></p>
            </x-ui.card>

            <x-ui.card title="Alerts">
                <p x-show="metrics.overdue" class="text-rose-700"><span x-text="metrics.overdue"></span> overdue task(s).</p>
                <p x-show="metrics.highPriority" class="text-accent-text"><span x-text="metrics.highPriority"></span> open high-priority task(s).</p>
                <p x-show="!metrics.overdue && !metrics.highPriority" class="text-slate-500">No alerts.</p>
            </x-ui.card>

            <x-ui.card title="Operational health">
                <div class="text-lg font-semibold" x-text="!metrics.total ? 'Not enough data' : metrics.overdue ? 'Needs attention' : 'On schedule'"></div>
                <p class="text-slate-500">Based only on task due dates.</p>
            </x-ui.card>

            <x-ui.card title="Client summary">
                <div x-show="client">
                    <div class="font-semibold" dir="auto" x-text="client?.name"></div>
                    <p class="text-slate-500" x-text="[client?.industry, client?.status, client?.contact].filter(Boolean).join(' · ')"></p>
                </div>
                <p x-show="!client" class="text-slate-500">This event has no client linked.</p>
            </x-ui.card>

            <x-ui.card title="Event financial snapshot">
                <div x-show="invoiced.count">
                    <div>Invoiced: <strong x-text="money(invoiced.billed)"></strong></div>
                    <div>Paid: <strong x-text="money(invoiced.paid)"></strong></div>
                </div>
                <p x-show="!invoiced.count" class="text-slate-500">No issued invoices for this event.</p>
            </x-ui.card>

            <x-ui.card title="Quick actions">
                <div class="grid grid-cols-2 gap-2">
                    @foreach (['tasks', 'board', 'calendar', 'timeline'] as $key)
                        <x-ui.button @click="open('{{ $key }}')">{{ config("orbit.modules.$key.label") }}</x-ui.button>
                    @endforeach
                </div>
            </x-ui.card>
        </div>
    </x-ui.needs-event>
</div>
