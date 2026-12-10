<nav aria-label="Modules" class="hidden w-[72px] shrink-0 flex-col items-center overflow-y-auto px-2 py-1 sm:flex">
    <div class="flex flex-col items-center gap-1 rounded-full bg-white p-1.5 shadow-soft">
        @foreach (\App\Support\ModuleRegistry::all() as $key => $module)
            <button type="button" class="group relative grid size-10 shrink-0 place-items-center rounded-full text-slate-500 transition-all hover:bg-accent-soft hover:text-accent-text"
                    :class="isOpen('{{ $key }}') && 'bg-dark !text-white shadow-soft hover:!bg-dark'"
                    :aria-pressed="isOpen('{{ $key }}')" @click="open('{{ $key }}')"
                    title="{{ $module['label'] }}" aria-label="{{ $module['label'] }}">
                {{ svg('lucide-'.$module['icon'], 'size-[18px] transition-transform group-hover:scale-110', ['aria-hidden' => 'true']) }}
                <span class="absolute top-1 right-1 size-2 rounded-full bg-accent ring-2 ring-white" x-show="isOpen('{{ $key }}')" x-cloak aria-hidden="true"></span>
            </button>
        @endforeach
    </div>
</nav>
