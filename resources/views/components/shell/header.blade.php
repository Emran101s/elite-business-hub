@php($initial = mb_strtoupper(mb_substr(trim(auth()->user()->name), 0, 1)))
<header class="relative z-10 flex h-16 shrink-0 items-center justify-between gap-4 border-b border-line bg-white px-6 shadow-[0_1px_0_rgba(23,38,62,0.03),0_8px_20px_-14px_rgba(23,38,62,0.25)]">
    <x-ui.brand />

    <x-shell.event-switcher />

    <div class="flex items-center gap-2">
        <span class="hidden rounded-full border border-gold/30 bg-gold-wash px-3 py-1.5 text-[11px] font-semibold tracking-[0.14em] text-gold-text md:inline-block">PREMIUM / V4</span>

        <span class="mx-1 hidden h-6 w-px bg-line md:block" aria-hidden="true"></span>

        <button type="button" class="grid size-9 place-items-center rounded-xl border border-line text-slate-600 transition-colors hover:border-gold/50 hover:bg-gold-pale hover:text-gold-muted"
                @click="toggleFullscreen()" :aria-label="fullscreen ? 'Exit fullscreen' : 'Enter fullscreen'"
                :title="fullscreen ? 'Exit fullscreen' : 'Enter fullscreen'">
            {{ svg('lucide-maximize', 'size-4', ['x-show' => '!fullscreen', 'aria-hidden' => 'true']) }}
            {{ svg('lucide-minimize', 'size-4', ['x-show' => 'fullscreen', 'x-cloak' => 'x-cloak', 'aria-hidden' => 'true']) }}
        </button>

        <div class="flex items-center gap-2 rounded-xl border border-line bg-canvas py-1 pr-3 pl-1">
            <span class="grid size-7 place-items-center rounded-lg bg-navy text-xs font-bold text-gold" aria-hidden="true">{{ $initial }}</span>
            <span class="hidden max-w-40 truncate text-xs font-semibold text-ink lg:block" dir="auto">{{ auth()->user()->name }}</span>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="grid size-9 place-items-center rounded-xl border border-line text-slate-600 transition-colors hover:border-gold/50 hover:bg-gold-pale hover:text-gold-muted" aria-label="Sign out" title="Sign out">
                {{ svg('lucide-log-out', 'size-4', ['aria-hidden' => 'true']) }}
            </button>
        </form>
    </div>
</header>
