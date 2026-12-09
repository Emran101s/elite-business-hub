<nav aria-label="Dock" class="absolute bottom-4 left-1/2 z-30 flex -translate-x-1/2 items-center gap-1.5 rounded-2xl bg-navy/95 p-2 shadow-[0_18px_40px_-12px_rgba(23,38,62,0.55)] ring-1 ring-white/10 backdrop-blur">
    @foreach (config('orbit.dock') as $key)
        @php($module = config("orbit.modules.$key"))
        <button type="button" class="group relative grid size-10 place-items-center rounded-xl text-slate-300 transition-colors hover:bg-white/10 hover:text-white"
                :class="isOpen('{{ $key }}') && 'bg-white/10 !text-gold'"
                :aria-pressed="isOpen('{{ $key }}')"
                @click="open('{{ $key }}')" title="{{ $module['label'] }}" aria-label="{{ $module['label'] }}">
            {{ svg('lucide-'.$module['icon'], 'size-[18px] transition-transform group-hover:-translate-y-px', ['aria-hidden' => 'true']) }}
            <span class="absolute bottom-0.5 left-1/2 h-0.5 w-3 -translate-x-1/2 rounded-full bg-gold" x-show="isOpen('{{ $key }}')" x-cloak aria-hidden="true"></span>
        </button>
    @endforeach

    <span class="mx-0.5 h-6 w-px bg-white/15" aria-hidden="true"></span>

    <button type="button" class="grid size-10 place-items-center rounded-xl text-signal transition-colors hover:bg-white/10"
            :class="split && 'bg-white/10'" @click="toggleSplit()" :aria-pressed="split" title="Toggle split" aria-label="Toggle split view">
        {{ svg('lucide-columns-2', 'size-6', ['aria-hidden' => 'true']) }}
    </button>
</nav>
