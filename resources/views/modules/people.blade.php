@php($config = ['key' => 'people', 'resource' => 'users', 'needs' => ['tasks', 'events', 'clients', 'contacts']])
<div class="@container p-3 sm:p-4" x-data="overviewView({{ Js::from($config) }})">
    <x-ui.needs-event>
        <x-ui.source-status />
        <div class="grid grid-cols-1 gap-3 @xs:grid-cols-3">
            <x-ui.metric-card label="People" icon="users"><span x-text="team.length"></span></x-ui.metric-card>
            <x-ui.metric-card label="Open tasks" icon="list-checks"><span x-text="team.reduce((sum, person) => sum + person.open, 0)"></span></x-ui.metric-card>
            <x-ui.metric-card label="Contacts" icon="contact-round"><span x-text="clientContacts.length"></span></x-ui.metric-card>
        </div>
        <x-ui.card title="Team on this event" icon="users">
            <ul class="space-y-2">
                <template x-for="person in team" :key="person.id">
                    <li class="flex items-center gap-3 rounded-2xl bg-canvas p-3">
                        <span class="grid size-9 shrink-0 place-items-center rounded-full bg-white text-[11px] font-bold text-accent-strong" aria-hidden="true" x-text="String(person.name).split(' ').slice(0, 2).map((word) => word[0]).join('').toUpperCase()"></span>
                        <div class="min-w-0 flex-1">
                            <div class="truncate font-bold" dir="auto" x-text="person.name"></div>
                            <div class="truncate text-slate-500" x-text="person.team || person.email"></div>
                            <div class="mt-1.5 h-1 rounded-full bg-white" role="presentation"><div class="h-1 rounded-full bg-accent" :style="`width: ${person.total ? Math.round(((person.total - person.open) / person.total) * 100) : 0}%`"></div></div>
                        </div>
                        <x-ui.status-badge data-tone="pending" x-text="person.open + ' open of ' + person.total"></x-ui.status-badge>
                    </li>
                </template>
            </ul>
            <p class="text-slate-500" x-show="!team.length">People appear here once they own a task in this event.</p>
        </x-ui.card>

        <x-ui.card title="Client contacts" icon="contact-round">
            <ul class="space-y-2">
                <template x-for="contact in clientContacts" :key="contact.id">
                    <li class="flex items-center gap-3 rounded-2xl bg-canvas p-3">
                        <span class="grid size-9 shrink-0 place-items-center rounded-full bg-white text-[11px] font-bold text-accent-strong" aria-hidden="true" x-text="String(contact.name).split(' ').slice(0, 2).map((word) => word[0]).join('').toUpperCase()"></span>
                        <div class="min-w-0">
                            <div class="truncate font-bold" dir="auto" x-text="contact.name"></div>
                            <div class="text-slate-500" x-text="[contact.position, contact.email, contact.phone].filter(Boolean).join(' · ')"></div>
                        </div>
                    </li>
                </template>
            </ul>
            <p class="text-slate-500" x-show="!clientContacts.length">Link a client with contacts to this event to see them here.</p>
        </x-ui.card>
    </x-ui.needs-event>
</div>
