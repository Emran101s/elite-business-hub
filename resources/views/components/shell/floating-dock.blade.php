<nav aria-label="Dock" class="absolute bottom-4 left-1/2 z-30 flex -translate-x-1/2 gap-2 rounded-2xl bg-navy p-2 shadow-2xl">
    @foreach (config('orbit.dock') as $key)
        @php($module = config("orbit.modules.$key"))
        <button type="button" class="grid size-10 place-items-center rounded-xl text-slate-300 hover:bg-white/10"
                :class="isOpen('{{ $key }}') && 'bg-white/10 !text-gold'"
                @click="open('{{ $key }}')" title="{{ $module['label'] }}" aria-label="{{ $module['label'] }}">
            <x-dynamic-component :component="'lucide-'.$module['icon']" class="size-[18px]" aria-hidden="true" />
        </button>
    @endforeach

    <button type="button" class="p-2 text-signal" @click="toggleSplit()" :aria-pressed="split" title="Toggle split" aria-label="Toggle split view">
        <x-lucide-columns-2 class="size-6" aria-hidden="true" />
    </button>
</nav>
