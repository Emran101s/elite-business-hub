<div class="absolute right-5 bottom-20 z-30" @click.outside="menuOpen = false" @keydown.escape="menuOpen = false; $refs.launcher.focus()">
    <button type="button" x-ref="launcher" class="rounded-full bg-navy px-4 py-3 text-xs text-white shadow-lg"
            @click="menuOpen = !menuOpen" :aria-expanded="menuOpen">+ Widgets</button>

    <div class="absolute right-0 bottom-14 rounded-xl border border-line bg-white p-2 shadow-xl" x-show="menuOpen" x-cloak>
        @foreach (config('orbit.widgets') as $type => $name)
            <button type="button" class="flex w-44 items-center justify-between rounded-lg p-2 text-left text-xs hover:bg-gold-pale" @click="addWidget('{{ $type }}')">
                <span>+ {{ $name }}</span>
                <span class="text-[10px] text-gold-muted" x-show="widget('{{ $type }}')">Open</span>
            </button>
        @endforeach
    </div>
</div>
