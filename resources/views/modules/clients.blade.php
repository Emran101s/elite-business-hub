@php
    use App\Models\Client;

    $id = "clients-$side";
    $canDelete = auth()->user()->can('delete-records');
    $config = [
        'resource' => 'clients',
        'needs' => ['contacts', 'events', 'activities'],
        'searchKeys' => ['name', 'contact', 'industry'],
        'tones' => ['Active' => 'positive', 'Prospect' => 'pending', 'Inactive' => 'neutral'],
        'defaults' => ['name' => '', 'industry' => '', 'status' => 'Prospect'],
        'activityTypes' => array_keys(config('orbit.activity_types')),
    ];
    $columns = [
        ['key' => 'name', 'label' => 'Company', 'detail' => 'contact'],
        ['key' => 'industry', 'label' => 'Industry'],
        ['key' => 'projects', 'label' => 'Projects'],
        ['key' => 'status', 'label' => 'Status', 'badge' => true],
    ];
    $fields = [
        ['name' => 'name', 'label' => 'Company name'],
        ['name' => 'industry', 'label' => 'Industry', 'half' => true],
        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => Client::STATUSES, 'half' => true],
    ];
@endphp
<div class="@container space-y-4 p-3 sm:p-4" x-data="resourceList({{ Js::from($config) }})">
    <x-ui.record-list :$id :$columns :$fields :statuses="Client::STATUSES" noun="client" add-label="Add client"
                      :$canDelete empty-icon="building-2">
        <x-slot:bulk>
            <x-ui.button variant="on-dark" @click="mark('Active')">Mark active</x-ui.button>
            <x-ui.button variant="on-dark" @click="mark('Inactive')">Mark inactive</x-ui.button>
            <x-ui.button variant="on-dark" @click="mark('Prospect')">Mark prospect</x-ui.button>
        </x-slot:bulk>

        <div x-show="inspectedId !== null">
            <section class="mt-8" aria-label="Contacts">
                <h4 class="mb-3 text-[10px] font-semibold tracking-[0.12em] text-slate-500 uppercase">Contacts</h4>
                <ul class="space-y-2">
                    <template x-for="contact in contacts" :key="contact.id">
                        <li class="flex items-center justify-between gap-3 rounded-2xl bg-white p-3 text-xs shadow-soft">
                            <span class="grid size-9 shrink-0 place-items-center rounded-full bg-accent-soft text-[11px] font-bold text-accent-strong" aria-hidden="true" x-text="String(contact.name).split(' ').slice(0, 2).map((word) => word[0]).join('').toUpperCase()"></span>
                            <div class="min-w-0 flex-1">
                                <div class="font-bold" dir="auto" x-text="contact.name"></div>
                                <div class="text-slate-500" x-text="[contact.position, contact.email, contact.phone].filter(Boolean).join(' · ')"></div>
                            </div>
                            <div class="flex shrink-0 gap-2">
                                <x-ui.status-badge data-tone="pending" x-show="contact.is_primary">Primary</x-ui.status-badge>
                                <button type="button" class="rounded-full bg-accent-soft px-2.5 py-1 font-semibold text-accent-text transition-colors hover:bg-accent-wash" x-show="!contact.is_primary" @click="makePrimary(contact.id)">Make primary</button>
                                @if ($canDelete)
                                    <button type="button" class="rounded-full px-2.5 py-1 font-semibold text-rose-700 transition-colors hover:bg-rose-50" @click="removeContact(contact.id)" :aria-label="'Remove ' + contact.name">Remove</button>
                                @endif
                            </div>
                        </li>
                    </template>
                </ul>
                <p class="text-xs text-slate-500" x-show="!contacts.length">No contacts yet.</p>

                <form class="mt-3 grid grid-cols-2 gap-2 rounded-2xl bg-white p-3 shadow-soft" @submit.prevent="addContact()" novalidate>
                    @foreach (['name' => 'Contact name', 'position' => 'Position', 'email' => 'Email', 'phone' => 'Phone'] as $name => $label)
                        <x-ui.field :$label :for="$id.'-contact-'.$name" hide-label>
                            <x-ui.input :id="$id.'-contact-'.$name" :placeholder="$label" x-model="contactDraft.{{ $name }}" />
                        </x-ui.field>
                    @endforeach
                    <p class="col-span-2 rounded-2xl bg-rose-50 px-4 py-2.5 text-xs text-rose-700" role="alert" x-show="contactError" x-text="contactError"></p>
                    <x-ui.button type="submit" class="col-span-2">Add contact</x-ui.button>
                </form>
            </section>

            <section class="mt-8" aria-label="Projects">
                <h4 class="mb-3 text-[10px] font-semibold tracking-[0.12em] text-slate-500 uppercase">Projects</h4>
                <ul class="space-y-2 text-xs">
                    <template x-for="project in projects" :key="project.id">
                        <li class="flex items-center justify-between gap-2 rounded-2xl bg-white px-4 py-3 shadow-soft"><span class="font-semibold" dir="auto" x-text="project.name"></span><x-ui.status-badge data-tone="neutral" x-text="project.status"></x-ui.status-badge></li>
                    </template>
                </ul>
                <p class="text-xs text-slate-500" x-show="!projects.length">No events are linked to this client.</p>
            </section>

            <x-ui.activity-timeline :id="$id.'-activity'" class="mt-8" />
        </div>
    </x-ui.record-list>
</div>
