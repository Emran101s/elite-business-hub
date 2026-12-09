@php($widgetIcons = ['pulse' => 'activity', 'actions' => 'zap', 'notes' => 'sticky-note', 'checkpoint' => 'flag'])
<div class="absolute right-5 bottom-20 z-30" @click.outside="menuOpen = false" @keydown.escape="menuOpen = false; $refs.launcher.focus()">
    <button type="button" x-ref="launcher" class="flex items-center gap-2 rounded-full bg-dark px-5 py-3 text-xs font-semibold text-white shadow-float transition-colors hover:bg-accent-strong"
            @click="menuOpen = !menuOpen" :aria-expanded="menuOpen">
        {{ svg('lucide-plus', 'size-3.5 transition-transform', ['aria-hidden' => 'true', ':class' => "menuOpen && 'rotate-45'"]) }} Widgets
    </button>

    <div class="absolute right-0 bottom-14 w-56 rounded-3xl bg-white p-2 shadow-float ring-1 ring-black/5" x-show="menuOpen" x-cloak>
        <div class="px-3 pt-2 pb-1.5 text-[10px] font-semibold tracking-[0.12em] text-slate-500 uppercase">Add a widget</div>
        @foreach (config('orbit.widgets') as $type => $name)
            <button type="button" class="flex w-full items-center gap-3 rounded-2xl p-2 text-left text-xs font-semibold transition-colors hover:bg-canvas" @click="addWidget('{{ $type }}')">
                <span class="grid size-8 shrink-0 place-items-center rounded-full bg-accent-soft text-accent-strong">{{ svg('lucide-'.($widgetIcons[$type] ?? 'layout-grid'), 'size-4', ['aria-hidden' => 'true']) }}</span>
                <span class="flex-1">{{ $name }}</span>
                <span class="rounded-full bg-accent-soft px-2 py-0.5 text-[10px] text-accent-text" x-show="widget('{{ $type }}')">Open</span>
            </button>
        @endforeach
    </div>
</div>
