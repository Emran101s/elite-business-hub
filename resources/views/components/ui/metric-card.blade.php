@props(['label', 'icon' => null])
<div {{ $attributes->class('@container flex items-start justify-between gap-3 rounded-2xl bg-white p-3 shadow-soft sm:p-4') }}>
    <div class="min-w-0">
        <div class="text-[10px] font-semibold tracking-[0.12em] text-slate-500 uppercase">{{ $label }}</div>
        <div class="mt-1.5 text-3xl leading-none font-extrabold tracking-tight whitespace-nowrap">{{ $slot }}</div>
    </div>
    @if ($icon)
        <span class="hidden size-9 shrink-0 place-items-center rounded-full bg-accent-soft text-accent-strong @min-[11.5rem]:grid">{{ svg('lucide-'.$icon, 'size-[18px]', ['aria-hidden' => 'true']) }}</span>
    @endif
</div>
