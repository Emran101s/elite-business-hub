@props(['eyebrow' => 'ORBIT / WORKSPACE'])
<div {{ $attributes->class('relative flex items-center justify-between gap-3 bg-gradient-to-br from-navy to-[#1f3354] p-5 text-white after:absolute after:inset-x-0 after:bottom-0 after:h-px after:bg-gradient-to-r after:from-gold/60 after:via-gold/10 after:to-transparent') }}>
    <div class="min-w-0">
        <div class="text-[10px] font-medium tracking-[0.18em] text-gold">{{ $eyebrow }}</div>
        <h2 class="mt-1 truncate text-lg font-semibold tracking-tight">{{ $slot }}</h2>
    </div>
    {{ $actions ?? '' }}
</div>
