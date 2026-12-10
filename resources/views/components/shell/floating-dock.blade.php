{{--
    On phones the module rail is hidden, so the dock lists every module and scrolls sideways.
    It scrolls itself (never the page) to keep the open module's button in view.
--}}
<nav aria-label="Dock"
     x-effect="(() => { const button = $el.querySelector(`[data-module='${panes[active]}']`); if (button) $el.scrollTo({ left: button.offsetLeft - ($el.clientWidth - button.offsetWidth) / 2, behavior: 'smooth' }); })()"
     class="absolute inset-x-2 bottom-5 z-30 flex items-center gap-1.5 overflow-x-auto rounded-full bg-dark/95 p-2 shadow-float ring-1 ring-white/10 backdrop-blur [scrollbar-width:none] sm:inset-x-auto sm:left-1/2 sm:-translate-x-1/2 sm:overflow-visible">
    @foreach (\App\Support\ModuleRegistry::all() as $key => $module)
        <button type="button" @class(['group relative grid size-10 shrink-0 place-items-center rounded-full text-slate-300 transition-colors hover:bg-white/10 hover:text-white', 'sm:hidden' => ! in_array($key, config('orbit.dock'), true)])
                :class="isOpen('{{ $key }}') && 'bg-white !text-dark hover:bg-white'"
                :aria-pressed="isOpen('{{ $key }}')"
                data-module="{{ $key }}" @click="open('{{ $key }}')" title="{{ $module['label'] }}" aria-label="{{ $module['label'] }}">
            {{ svg('lucide-'.$module['icon'], 'size-[18px]', ['aria-hidden' => 'true']) }}
        </button>
    @endforeach

    <span class="mx-0.5 h-6 w-px bg-white/15" x-show="!narrow" aria-hidden="true"></span>

    <button type="button" class="grid size-10 place-items-center rounded-full bg-accent text-white transition-colors hover:bg-accent-strong" x-show="!narrow"
            :class="!split && 'opacity-80'" @click="toggleSplit()" :aria-pressed="split" title="Toggle split" aria-label="Toggle split view">
        {{ svg('lucide-columns-2', 'size-5', ['aria-hidden' => 'true']) }}
    </button>
</nav>
