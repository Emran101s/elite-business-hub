@props(['title', 'icon' => null])
<section {{ $attributes->class('overflow-hidden rounded-card bg-white shadow-soft') }}>
    <h3 class="flex items-center gap-2 px-5 pt-4 text-xs font-bold tracking-wide text-ink">
        @if ($icon)
            <span class="grid size-7 place-items-center rounded-full bg-accent-soft text-accent-strong">{{ svg('lucide-'.$icon, 'size-3.5', ['aria-hidden' => 'true']) }}</span>
        @endif
        {{ $title }}
    </h3>
    <div class="p-5 pt-3 text-xs">{{ $slot }}</div>
</section>
