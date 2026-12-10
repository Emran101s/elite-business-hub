@php
    use App\Models\User;

    $id = "users-$side";
    $canWrite = auth()->user()->can('manage-users');
    $config = [
        'resource' => 'users',
        'searchKeys' => ['name', 'email', 'role_label', 'team'],
        'tones' => ['Active' => 'positive', 'Invited' => 'pending', 'Inactive' => 'neutral'],
        'defaults' => ['name' => '', 'email' => '', 'role' => 'staff', 'team' => '', 'status' => 'Invited', 'password' => ''],
    ];
    $columns = [
        ['key' => 'name', 'label' => 'Name', 'detail' => 'email'],
        ['key' => 'role_label', 'label' => 'Role', 'under' => 'team'],
        ['key' => 'access', 'label' => 'Access'],
        ['key' => 'status', 'label' => 'Status', 'badge' => true],
    ];
    $fields = [
        ['name' => 'name', 'label' => 'Name'],
        ['name' => 'email', 'label' => 'Email', 'type' => 'email'],
        ['name' => 'role', 'label' => 'Role', 'type' => 'select', 'options' => User::ROLES, 'half' => true],
        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => User::STATUSES, 'half' => true],
        ['name' => 'team', 'label' => 'Team'],
        ['name' => 'password', 'label' => 'Password (12+ characters; blank keeps the current one)', 'type' => 'password'],
    ];
@endphp
<div class="@container space-y-4 p-3 sm:p-4" x-data="resourceList({{ Js::from($config) }})">
    @unless ($canWrite)
        <p class="flex items-center gap-2 rounded-2xl bg-accent-soft px-4 py-3 text-xs text-accent-text">
            {{ svg('lucide-lock', 'size-4 shrink-0', ['aria-hidden' => 'true']) }}
            <span>You can view the team, but only an administrator can add or change users.</span>
        </p>
    @endunless

    <div class="grid grid-cols-3 gap-3">
        <x-ui.metric-card label="Total" icon="users"><span x-text="rows.length"></span></x-ui.metric-card>
        <x-ui.metric-card label="Active" icon="user-check"><span x-text="count('Active')"></span></x-ui.metric-card>
        <x-ui.metric-card label="Invited" icon="mail"><span x-text="count('Invited')"></span></x-ui.metric-card>
    </div>

    <x-ui.record-list :$id :$columns :$fields :statuses="User::STATUSES" noun="user" add-label="Add user"
                      :$canWrite :can-delete="$canWrite" empty-icon="users">
        <x-slot:bulk>
            <x-ui.button variant="on-dark" @click="mark('Active')">Mark active</x-ui.button>
            <x-ui.button variant="on-dark" @click="mark('Inactive')">Mark inactive</x-ui.button>
        </x-slot:bulk>
    </x-ui.record-list>
</div>
