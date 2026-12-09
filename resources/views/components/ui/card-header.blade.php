@props(['eyebrow' => 'ORBIT / WORKSPACE'])
<div {{ $attributes->class('flex items-center justify-between gap-3 border-b border-line px-6 py-5') }}>
    <div class="min-w-0">
        <div class="text-[10px] font-semibold tracking-[0.16em] text-accent-strong">{{ $eyebrow }}</div>
        <h2 class="mt-1 truncate text-xl font-bold tracking-tight text-ink">{{ $slot }}</h2>
    </div>
    {{ $actions ?? '' }}
</div>
