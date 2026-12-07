<nav aria-label="Modules" class="flex w-16 shrink-0 flex-col items-center gap-2 overflow-auto border-r border-line py-5">
    @foreach (\App\Support\ModuleRegistry::all() as $key => $module)
        <button type="button" class="grid size-11 shrink-0 place-items-center rounded-2xl hover:bg-gold-pale"
                :class="isOpen('{{ $key }}') && 'bg-gold-pale text-gold-muted ring-1 ring-gold'"
                :aria-pressed="isOpen('{{ $key }}')" @click="open('{{ $key }}')"
                title="{{ $module['label'] }}" aria-label="{{ $module['label'] }}">
            <x-dynamic-component :component="'lucide-'.$module['icon']" class="size-5" aria-hidden="true" />
        </button>
    @endforeach
</nav>
