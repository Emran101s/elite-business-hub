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
<div class="@container space-y-4 p-4" x-data="resourceList({{ Js::from($config) }})">
    <x-ui.record-list :$id :$columns :$fields :statuses="Client::STATUSES" noun="client" add-label="Add client"
                      :$canDelete empty-icon="building-2">
        <x-slot:bulk>
            <x-ui.button variant="on-dark" @click="mark('Active')">Mark active</x-ui.button>
            <x-ui.button variant="on-dark" @click="mark('Inactive')">Mark inactive</x-ui.button>
            <x-ui.button variant="on-dark" @click="mark('Prospect')">Mark prospect</x-ui.button>
        </x-slot:bulk>

        <div x-show="inspectedId !== null">
            <section class="mt-8" aria-label="Contacts">
                <h4 class="mb-3 text-sm font-semibold">Contacts</h4>
                <ul class="space-y-2">
                    <template x-for="contact in contacts" :key="contact.id">
                        <li class="flex items-start justify-between gap-2 rounded-xl border border-line p-3 text-xs">
                            <div class="min-w-0">
                                <div class="font-semibold" dir="auto" x-text="contact.name"></div>
                                <div class="text-slate-500" x-text="[contact.position, contact.email, contact.phone].filter(Boolean).join(' · ')"></div>
                            </div>
                            <div class="flex shrink-0 gap-2">
                                <x-ui.status-badge data-tone="pending" x-show="contact.is_primary">Primary</x-ui.status-badge>
                                <button type="button" class="text-accent-strong" x-show="!contact.is_primary" @click="makePrimary(contact.id)">Make primary</button>
                                @if ($canDelete)
                                    <button type="button" class="text-rose-700" @click="removeContact(contact.id)" :aria-label="'Remove ' + contact.name">Remove</button>
                                @endif
                            </div>
                        </li>
                    </template>
                </ul>
                <p class="text-xs text-slate-500" x-show="!contacts.length">No contacts yet.</p>

                <form class="mt-3 grid grid-cols-2 gap-2" @submit.prevent="addContact()" novalidate>
                    @foreach (['name' => 'Contact name', 'position' => 'Position', 'email' => 'Email', 'phone' => 'Phone'] as $name => $label)
                        <x-ui.field :$label :for="$id.'-contact-'.$name" hide-label>
                            <x-ui.input :id="$id.'-contact-'.$name" :placeholder="$label" x-model="contactDraft.{{ $name }}" />
                        </x-ui.field>
                    @endforeach
                    <p class="col-span-2 text-xs text-rose-700" role="alert" x-show="contactError" x-text="contactError"></p>
                    <x-ui.button type="submit" class="col-span-2">Add contact</x-ui.button>
                </form>
            </section>

            <section class="mt-8" aria-label="Projects">
                <h4 class="mb-3 text-sm font-semibold">Projects</h4>
                <ul class="space-y-1 text-xs">
                    <template x-for="project in projects" :key="project.id">
                        <li class="flex justify-between gap-2"><span dir="auto" x-text="project.name"></span><span class="text-slate-500" x-text="project.status"></span></li>
                    </template>
                </ul>
                <p class="text-xs text-slate-500" x-show="!projects.length">No events are linked to this client.</p>
            </section>

            <x-ui.activity-timeline :id="$id.'-activity'" class="mt-8" />
        </div>
    </x-ui.record-list>
</div>
