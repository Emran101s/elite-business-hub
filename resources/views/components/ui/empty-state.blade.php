@props(['icon', 'title'])
<div {{ $attributes->class('flex flex-col items-center justify-center px-6 py-10 text-center') }}>
    <span class="grid size-16 place-items-center rounded-[20px] border border-line bg-gold-pale text-gold-muted shadow-sm">
        <x-dynamic-component :component="'lucide-'.$icon" class="size-7" aria-hidden="true" />
    </span>
    <h3 class="mt-5 text-base font-semibold">{{ $title }}</h3>
    <p class="mt-2 max-w-xs text-sm text-slate-500">{{ $slot }}</p>
</div>
