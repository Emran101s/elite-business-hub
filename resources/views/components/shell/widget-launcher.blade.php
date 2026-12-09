<div class="absolute right-5 bottom-20 z-30" @click.outside="menuOpen = false" @keydown.escape="menuOpen = false; $refs.launcher.focus()">
    <button type="button" x-ref="launcher" class="rounded-full bg-dark px-5 py-3 text-xs font-semibold text-white shadow-float transition-colors hover:bg-accent"
            @click="menuOpen = !menuOpen" :aria-expanded="menuOpen">+ Widgets</button>

    <div class="absolute right-0 bottom-14 rounded-2xl bg-white p-2 shadow-float ring-1 ring-line" x-show="menuOpen" x-cloak>
        @foreach (config('orbit.widgets') as $type => $name)
            <button type="button" class="flex w-44 items-center justify-between rounded-xl p-2 text-left text-xs hover:bg-accent-soft" @click="addWidget('{{ $type }}')">
                <span>+ {{ $name }}</span>
                <span class="text-[10px] text-accent-strong" x-show="widget('{{ $type }}')">Open</span>
            </button>
        @endforeach
    </div>
</div>
