@props(['tagline' => true, 'compact' => false])
<div class="flex items-center gap-2.5">
    <span class="grid size-9 place-items-center rounded-full bg-dark text-accent">{{ svg('lucide-orbit', 'size-5', ['aria-hidden' => 'true']) }}</span>
    <div @class(['leading-tight', 'max-sm:sr-only' => $compact])>
        <div class="text-lg font-extrabold tracking-tight text-dark">ORBIT<span class="text-accent">.</span></div>
        @if ($tagline)
            <div class="hidden text-[10px] tracking-[0.14em] text-slate-500 md:block">LANDSCAPE CONTROL ROOM</div>
        @endif
    </div>
</div>
