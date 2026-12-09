@props(['label', 'icon' => null])
<div {{ $attributes->class('flex items-start justify-between gap-3 rounded-2xl bg-white p-4 shadow-soft') }}>
    <div class="min-w-0">
        <div class="text-[10px] font-semibold tracking-[0.12em] text-slate-500 uppercase">{{ $label }}</div>
        <div class="mt-1.5 text-3xl leading-none font-extrabold tracking-tight">{{ $slot }}</div>
    </div>
    @if ($icon)
        <span class="grid size-9 shrink-0 place-items-center rounded-full bg-accent-soft text-accent-strong">{{ svg('lucide-'.$icon, 'size-[18px]', ['aria-hidden' => 'true']) }}</span>
    @endif
</div>
