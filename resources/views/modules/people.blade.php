@php($config = ['key' => 'people', 'resource' => 'users', 'needs' => ['tasks', 'events', 'clients', 'contacts']])
<div class="@container p-4" x-data="overviewView({{ Js::from($config) }})">
    <x-ui.needs-event>
        <x-ui.source-status />
        <x-ui.card title="Team on this event">
            <ul class="space-y-2">
                <template x-for="person in team" :key="person.id">
                    <li class="flex items-center justify-between gap-2">
                        <div><div class="font-semibold" dir="auto" x-text="person.name"></div><div class="text-slate-500" x-text="person.team || person.email"></div></div>
                        <x-ui.status-badge data-tone="pending" x-text="person.open + ' open of ' + person.total"></x-ui.status-badge>
                    </li>
                </template>
            </ul>
            <p class="text-slate-500" x-show="!team.length">People appear here once they own a task in this event.</p>
        </x-ui.card>

        <x-ui.card title="Client contacts">
            <ul class="space-y-2">
                <template x-for="contact in clientContacts" :key="contact.id">
                    <li>
                        <div class="font-semibold" dir="auto" x-text="contact.name"></div>
                        <div class="text-slate-500" x-text="[contact.position, contact.email, contact.phone].filter(Boolean).join(' · ')"></div>
                    </li>
                </template>
            </ul>
            <p class="text-slate-500" x-show="!clientContacts.length">Link a client with contacts to this event to see them here.</p>
        </x-ui.card>
    </x-ui.needs-event>
</div>
