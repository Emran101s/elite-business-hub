@props(['icon', 'title'])
<div {{ $attributes->class('flex flex-col items-center justify-center px-6 py-10 text-center') }}>
    <span class="grid size-20 place-items-center rounded-full bg-accent-soft ring-8 ring-accent-soft/50">
        <span class="grid size-14 place-items-center rounded-full bg-white text-accent-strong shadow-soft">
            {{ svg('lucide-'.$icon, 'size-6', ['aria-hidden' => 'true']) }}
        </span>
    </span>
    <h3 class="mt-6 text-base font-bold tracking-tight">{{ $title }}</h3>
    <p class="mt-2 max-w-xs text-sm leading-relaxed text-slate-500">{{ $slot }}</p>
</div>
