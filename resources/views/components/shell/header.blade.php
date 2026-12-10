@php($initial = mb_strtoupper(mb_substr(trim(auth()->user()->name), 0, 1)))
<header class="relative z-10 flex h-[72px] shrink-0 items-center justify-between gap-2 px-3 sm:gap-4 sm:px-6">
    <x-ui.brand compact />

    <x-shell.event-switcher class="flex-1" />

    <div class="flex shrink-0 items-center gap-2">
        <button type="button" class="hidden size-10 place-items-center rounded-full bg-white text-slate-600 shadow-soft transition-colors hover:text-accent-strong sm:grid"
                @click="toggleFullscreen()" :aria-label="fullscreen ? 'Exit fullscreen' : 'Enter fullscreen'"
                :title="fullscreen ? 'Exit fullscreen' : 'Enter fullscreen'">
            {{ svg('lucide-maximize', 'size-4', ['x-show' => '!fullscreen', 'aria-hidden' => 'true']) }}
            {{ svg('lucide-minimize', 'size-4', ['x-show' => 'fullscreen', 'x-cloak' => 'x-cloak', 'aria-hidden' => 'true']) }}
        </button>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="grid size-10 place-items-center rounded-full bg-white text-slate-600 shadow-soft transition-colors hover:text-accent-strong" aria-label="Sign out" title="Sign out">
                {{ svg('lucide-log-out', 'size-4', ['aria-hidden' => 'true']) }}
            </button>
        </form>

        <div class="flex items-center gap-2 rounded-full bg-white p-1 shadow-soft lg:pr-4">
            <span class="grid size-8 place-items-center rounded-full bg-accent-strong text-xs font-bold text-white" aria-hidden="true">{{ $initial }}</span>
            <span class="hidden max-w-40 truncate text-xs font-semibold text-ink lg:block" dir="auto">{{ auth()->user()->name }}</span>
        </div>
    </div>
</header>
