{{-- Isolated stacking context: widgets reorder among themselves and never cover the dock. --}}
<div class="pointer-events-none absolute inset-0 isolate z-20">
    <x-shell.floating-widget type="pulse">
        <div class="text-[10px] font-semibold tracking-[0.12em] text-slate-500 uppercase">Event readiness</div>
        <div class="mt-2 text-4xl leading-none font-extrabold tracking-tight" :class="pulse.readiness === null && 'text-slate-300'" x-text="pulse.readiness === null ? '—' : pulse.readiness + '%'">—</div>
        <div class="mt-3 h-1.5 rounded-full bg-canvas" role="presentation"><div class="h-1.5 rounded-full bg-accent transition-all" :style="`width: ${pulse.readiness ?? 0}%`"></div></div>
        <p class="mt-2 text-slate-500" x-text="!activeEvent ? 'No active event yet.' : pulse.total ? pulse.done + ' of ' + pulse.total + ' tasks done' : 'No tasks yet.'">No active event yet.</p>
    </x-shell.floating-widget>

    <x-shell.floating-widget type="actions">
        <div class="grid grid-cols-2 gap-2">
            @foreach (config('orbit.quick_actions') as $key)
                @php($module = config("orbit.modules.$key"))
                <button type="button" class="rounded-2xl bg-canvas p-3 text-left font-semibold transition-colors hover:bg-accent-soft hover:text-accent-text" @click="open('{{ $key }}')">
                    <span class="mb-2 grid size-7 place-items-center rounded-full bg-white text-accent-strong">{{ svg('lucide-'.$module['icon'], 'size-3.5', ['aria-hidden' => 'true']) }}</span>
                    {{ $module['label'] }}
                </button>
            @endforeach
        </div>
    </x-shell.floating-widget>

    <x-shell.floating-widget type="notes">
        <label for="mission-notes" class="sr-only">Mission notes</label>
        <textarea id="mission-notes" dir="auto" rows="4" x-model="notes" placeholder="Write a note"
                  class="control resize-none !rounded-2xl !bg-canvas"></textarea>
        <p class="mt-2 text-[10px] text-slate-500">Saved to your account.</p>
    </x-shell.floating-widget>

    <x-shell.floating-widget type="checkpoint">
        <div class="text-sm font-bold" dir="auto" x-text="pulse.nextMilestone?.title ?? 'No checkpoint set'">No checkpoint set</div>
        <p class="mt-1.5 inline-block rounded-full bg-canvas px-3 py-1 text-slate-600" x-text="pulse.nextMilestone ? 'Due ' + formatDate(pulse.nextMilestone.due_on) : 'The next open milestone will appear here.'">The next open milestone will appear here.</p>
    </x-shell.floating-widget>
</div>
