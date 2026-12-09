<nav aria-label="Modules" class="flex w-[72px] shrink-0 flex-col items-center gap-1.5 overflow-auto py-2">
    @foreach (\App\Support\ModuleRegistry::all() as $key => $module)
        <button type="button" class="group grid size-11 shrink-0 place-items-center rounded-full text-slate-500 transition-colors hover:bg-white hover:text-ink hover:shadow-soft"
                :class="isOpen('{{ $key }}') && 'bg-dark !text-white shadow-soft hover:bg-dark'"
                :aria-pressed="isOpen('{{ $key }}')" @click="open('{{ $key }}')"
                title="{{ $module['label'] }}" aria-label="{{ $module['label'] }}">
            {{ svg('lucide-'.$module['icon'], 'size-5 transition-transform group-hover:scale-105', ['aria-hidden' => 'true']) }}
        </button>
    @endforeach
</nav>
