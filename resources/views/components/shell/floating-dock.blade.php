<nav aria-label="Dock" class="absolute bottom-5 left-1/2 z-30 flex -translate-x-1/2 items-center gap-1.5 rounded-full bg-dark/95 p-2 shadow-float ring-1 ring-white/10 backdrop-blur">
    @foreach (config('orbit.dock') as $key)
        @php($module = config("orbit.modules.$key"))
        <button type="button" class="group relative grid size-10 place-items-center rounded-full text-slate-300 transition-colors hover:bg-white/10 hover:text-white"
                :class="isOpen('{{ $key }}') && 'bg-white !text-dark hover:bg-white'"
                :aria-pressed="isOpen('{{ $key }}')"
                @click="open('{{ $key }}')" title="{{ $module['label'] }}" aria-label="{{ $module['label'] }}">
            {{ svg('lucide-'.$module['icon'], 'size-[18px]', ['aria-hidden' => 'true']) }}
        </button>
    @endforeach

    <span class="mx-0.5 h-6 w-px bg-white/15" x-show="!narrow" aria-hidden="true"></span>

    <button type="button" class="grid size-10 place-items-center rounded-full bg-accent text-white transition-colors hover:bg-accent-strong" x-show="!narrow"
            :class="!split && 'opacity-80'" @click="toggleSplit()" :aria-pressed="split" title="Toggle split" aria-label="Toggle split view">
        {{ svg('lucide-columns-2', 'size-5', ['aria-hidden' => 'true']) }}
    </button>
</nav>
