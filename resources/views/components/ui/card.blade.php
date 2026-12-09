@props(['title'])
<section {{ $attributes->class('overflow-hidden rounded-card bg-white shadow-soft') }}>
    <h3 class="px-5 pt-4 text-xs font-bold tracking-wide text-ink">{{ $title }}</h3>
    <div class="p-5 pt-3 text-xs">{{ $slot }}</div>
</section>
