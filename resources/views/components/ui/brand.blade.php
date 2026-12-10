@props(['tagline' => true, 'compact' => false])
<div class="flex items-center gap-2.5">
    <img src="{{ asset('brand/ebh-symbol.svg') }}" alt="" width="44" height="41" class="h-10 w-auto shrink-0 sm:h-11">
    <div @class(['leading-tight', 'max-sm:sr-only' => $compact])>
        <div class="font-display text-lg font-extrabold tracking-tight text-dark">ORBIT<span class="text-accent">.</span></div>
        @if ($tagline)
            <div class="hidden text-[10px] tracking-[0.14em] text-slate-500 md:block">ELITE BUSINESS HUB</div>
        @endif
    </div>
</div>
