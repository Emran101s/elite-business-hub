{{-- Isolated stacking context: widgets reorder among themselves and never cover the dock. --}}
<div class="pointer-events-none absolute inset-0 isolate z-20">
    <x-shell.floating-widget type="pulse">
        <div>Event readiness</div>
        <div class="mt-2 text-3xl font-semibold" :class="pulse.readiness === null && 'text-slate-300'" x-text="pulse.readiness === null ? '—' : pulse.readiness + '%'">—</div>
        <p class="mt-1 text-slate-500" x-text="!activeEvent ? 'No active event yet.' : pulse.total ? pulse.done + ' of ' + pulse.total + ' tasks done' : 'No tasks yet.'">No active event yet.</p>
    </x-shell.floating-widget>

    <x-shell.floating-widget type="actions">
        <div class="grid grid-cols-2 gap-2">
            @foreach (config('orbit.quick_actions') as $key)
                @php($module = config("orbit.modules.$key"))
                <button type="button" class="rounded-lg bg-canvas p-2 text-left hover:bg-accent-soft" @click="open('{{ $key }}')">
                    {{ svg('lucide-'.$module['icon'], 'mb-1 size-4', ['aria-hidden' => 'true']) }}
                    {{ $module['label'] }}
                </button>
            @endforeach
        </div>
    </x-shell.floating-widget>

    <x-shell.floating-widget type="notes">
        <label for="mission-notes" class="sr-only">Mission notes</label>
        <textarea id="mission-notes" dir="auto" rows="4" x-model="notes" placeholder="Write a note"
                  class="w-full resize-none rounded-lg border border-line p-2"></textarea>
        <p class="mt-1 text-[10px] text-slate-500">Saved to your account.</p>
    </x-shell.floating-widget>

    <x-shell.floating-widget type="checkpoint">
        <div class="font-semibold" dir="auto" x-text="pulse.nextMilestone?.title ?? 'No checkpoint set'">No checkpoint set</div>
        <p class="mt-1 text-slate-500" x-text="pulse.nextMilestone ? 'Due ' + formatDate(pulse.nextMilestone.due_on) : 'The next open milestone will appear here.'">The next open milestone will appear here.</p>
    </x-shell.floating-widget>
</div>
