@props(['eyebrow' => 'ORBIT / WORKSPACE'])
<div {{ $attributes->class('flex items-center justify-between gap-3 bg-navy p-5 text-white') }}>
    <div class="min-w-0">
        <div class="text-[10px] tracking-widest text-gold">{{ $eyebrow }}</div>
        <h2 class="mt-1 truncate text-lg font-semibold">{{ $slot }}</h2>
    </div>
    {{ $actions ?? '' }}
</div>
