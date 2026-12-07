<header class="flex h-16 shrink-0 items-center justify-between gap-4 border-b border-line bg-white px-6">
    <x-ui.brand />

    <div class="flex min-w-0 items-center gap-2 rounded-xl border border-line bg-canvas px-3 py-2 text-xs">
        <span class="size-2 shrink-0 rounded-full bg-slate-300" aria-hidden="true"></span>
        <span class="text-slate-500">Active event</span>
        <strong class="truncate">No event selected</strong>
    </div>

    <div class="flex items-center gap-3">
        <span class="rounded-full bg-gold-wash px-3 py-2 text-xs text-gold-text">PREMIUM / V4</span>

        <button type="button" class="rounded-xl border border-line p-2 hover:bg-gold-pale"
                @click="toggleFullscreen()" :aria-label="fullscreen ? 'Exit fullscreen' : 'Enter fullscreen'"
                :title="fullscreen ? 'Exit fullscreen' : 'Enter fullscreen'">
            <x-lucide-maximize class="size-4" x-show="!fullscreen" aria-hidden="true" />
            <x-lucide-minimize class="size-4" x-show="fullscreen" x-cloak aria-hidden="true" />
        </button>

        <span class="hidden max-w-40 truncate text-xs font-semibold lg:block" dir="auto">{{ auth()->user()->name }}</span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="rounded-xl border border-line p-2 hover:bg-gold-pale" aria-label="Sign out" title="Sign out">
                <x-lucide-log-out class="size-4" aria-hidden="true" />
            </button>
        </form>
    </div>
</header>
