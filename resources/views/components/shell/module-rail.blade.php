<nav aria-label="Modules" class="flex w-[68px] shrink-0 flex-col items-center gap-1.5 overflow-auto border-r border-line bg-white/60 py-4">
    @foreach (\App\Support\ModuleRegistry::all() as $key => $module)
        <button type="button" class="group relative grid size-11 shrink-0 place-items-center rounded-2xl text-slate-500 transition-colors hover:bg-gold-pale hover:text-gold-muted"
                :class="isOpen('{{ $key }}') && 'bg-gold-pale text-gold-muted shadow-[inset_0_0_0_1px_var(--color-gold)]'"
                :aria-pressed="isOpen('{{ $key }}')" @click="open('{{ $key }}')"
                title="{{ $module['label'] }}" aria-label="{{ $module['label'] }}">
            <span class="absolute top-2.5 bottom-2.5 -left-[11px] w-[3px] rounded-r-full bg-gold" x-show="isOpen('{{ $key }}')" x-cloak aria-hidden="true"></span>
            {{ svg('lucide-'.$module['icon'], 'size-5 transition-transform group-hover:scale-110', ['aria-hidden' => 'true']) }}
        </button>
    @endforeach
</nav>
