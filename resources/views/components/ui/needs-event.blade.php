{{-- Event-scoped modules: the content shows once an active event is chosen in the header. --}}
<div x-show="!activeEvent">
    <x-ui.empty-state icon="calendar-plus" title="No active event">
        Choose or create an event in the header to work here.
    </x-ui.empty-state>
</div>
<div {{ $attributes->class('space-y-4') }} x-show="activeEvent" x-cloak>
    {{ $slot }}
</div>
