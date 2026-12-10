@php
    use App\Models\Opportunity;

    $config = [
        'key' => 'cards',
        'resource' => 'tasks',
        'needs' => ['events', 'clients', 'contacts', 'opportunities', 'documents', 'activities'],
        'stages' => Opportunity::STAGES,
    ];
@endphp
<div class="@container p-3 sm:p-4" x-data="overviewView({{ Js::from($config) }})">
    <x-ui.needs-event>
        <x-ui.source-status />
        <div class="grid grid-cols-3 gap-3">
            <x-ui.metric-card label="Tasks" icon="list-checks"><span x-text="metrics.total"></span></x-ui.metric-card>
            <x-ui.metric-card label="Open" icon="circle-dot"><span x-text="metrics.open"></span></x-ui.metric-card>
            <x-ui.metric-card label="Overdue" icon="alarm-clock"><span x-text="metrics.overdue" :class="metrics.overdue && 'text-rose-700'"></span></x-ui.metric-card>
        </div>

        <div class="mt-3 grid grid-cols-1 gap-3 @md:grid-cols-2">
            <x-ui.card title="Event readiness" icon="gauge">
                <div class="text-4xl leading-none font-extrabold tracking-tight" x-text="metrics.readiness === null ? '—' : metrics.readiness + '%'"></div>
                <div class="mt-3 h-2 rounded-full bg-canvas" role="presentation">
                    <div class="h-2 rounded-full bg-accent transition-all" :style="`width: ${metrics.readiness ?? 0}%`"></div>
                </div>
                <p class="mt-2 text-slate-500" x-text="metrics.total ? metrics.done + ' of ' + metrics.total + ' tasks done' : 'Add tasks to measure readiness.'"></p>
            </x-ui.card>

            <x-ui.card title="Progress" icon="activity">
                @foreach (\App\Models\Task::STATUSES as $status)
                    @php($bar = ['To do' => 'bg-slate-400', 'In progress' => 'bg-accent', 'Review' => 'bg-accent-strong', 'Done' => 'bg-signal'][$status])
                    <div class="mb-3 last:mb-0">
                        <div class="mb-1 flex justify-between"><span class="font-medium">{{ $status }}</span><span class="font-semibold" x-text="eventTasks.filter((t) => t.status === '{{ $status }}').length"></span></div>
                        <div class="h-2 rounded-full bg-canvas">
                            <div class="h-2 rounded-full {{ $bar }}" :style="`width: ${metrics.total ? eventTasks.filter((t) => t.status === '{{ $status }}').length / metrics.total * 100 : 0}%`"></div>
                        </div>
                    </div>
                @endforeach
            </x-ui.card>

            <x-ui.card title="Event pulse" icon="heart-pulse">
                <div class="text-sm font-bold" dir="auto" x-text="activeEvent?.name"></div>
                <p class="mt-0.5 text-slate-500"><template x-for="(part, index) in [activeEvent?.status, activeEvent?.venue, formatDate(activeEvent?.starts_on)].filter(Boolean)" :key="index"><span><span x-show="index" aria-hidden="true"> · </span><bdi x-text="part"></bdi></span></template></p>
                <p class="mt-3 rounded-2xl bg-canvas px-3 py-2" x-show="metrics.nextMilestone">Next milestone: <bdi class="font-semibold" x-text="metrics.nextMilestone?.title"></bdi>, <span x-text="formatDate(metrics.nextMilestone?.due_on)"></span></p>
                <p class="mt-3 rounded-2xl bg-canvas px-3 py-2 text-slate-500" x-show="!metrics.nextMilestone">No upcoming milestone.</p>
            </x-ui.card>

            <x-ui.card title="Alerts" icon="bell">
                <p x-show="metrics.overdue" class="mb-2 rounded-2xl bg-rose-50 px-3 py-2 font-medium text-rose-700"><span x-text="metrics.overdue"></span> overdue task(s).</p>
                <p x-show="metrics.highPriority" class="mb-2 rounded-2xl bg-accent-wash px-3 py-2 font-medium text-accent-text"><span x-text="metrics.highPriority"></span> open high-priority task(s).</p>
                <p x-show="!metrics.overdue && !metrics.highPriority" class="rounded-2xl bg-canvas px-3 py-2 text-slate-500">No alerts.</p>
            </x-ui.card>

            <x-ui.card title="Operational health" icon="shield-check">
                <x-ui.status-badge class="!px-3 !py-1.5 !text-xs"
                    x-bind:data-tone="!metrics.total ? 'neutral' : metrics.overdue ? 'pending' : 'positive'"
                    x-text="!metrics.total ? 'Not enough data' : metrics.overdue ? 'Needs attention' : 'On schedule'" />
                <p class="mt-2 text-slate-500">Based only on task due dates.</p>
            </x-ui.card>

            <x-ui.card title="Client summary" icon="building-2">
                <div x-show="client">
                    <div class="text-sm font-bold" dir="auto" x-text="client?.name"></div>
                    <p class="text-slate-500"><template x-for="(part, index) in [client?.industry, client?.status, client?.contact].filter(Boolean)" :key="index"><span><span x-show="index" aria-hidden="true"> · </span><bdi x-text="part"></bdi></span></template></p>
                </div>
                <p x-show="!client" class="text-slate-500">This event has no client linked.</p>
            </x-ui.card>

            <x-ui.card title="Event financial snapshot" icon="wallet">
                <div x-show="invoiced.count">
                    <div class="flex justify-between rounded-2xl bg-canvas px-3 py-2"><span class="text-slate-500">Invoiced</span><strong x-text="money(invoiced.billed)"></strong></div>
                    <div class="mt-2 flex justify-between rounded-2xl bg-canvas px-3 py-2"><span class="text-slate-500">Paid</span><strong x-text="money(invoiced.paid)"></strong></div>
                </div>
                <p x-show="!invoiced.count" class="text-slate-500">No issued invoices for this event.</p>
            </x-ui.card>

            <x-ui.card title="Quick actions" icon="zap">
                <div class="grid grid-cols-2 gap-2">
                    @foreach (['tasks', 'board', 'calendar', 'timeline'] as $key)
                        <button type="button" class="flex items-center gap-2 rounded-2xl bg-canvas px-3 py-3 text-left text-xs font-semibold transition-colors hover:bg-accent-soft hover:text-accent-text" @click="open('{{ $key }}')">
                            {{ svg('lucide-'.config("orbit.modules.$key.icon"), 'size-4', ['aria-hidden' => 'true']) }}
                            {{ config("orbit.modules.$key.label") }}
                        </button>
                    @endforeach
                </div>
            </x-ui.card>
        </div>
    </x-ui.needs-event>
</div>
