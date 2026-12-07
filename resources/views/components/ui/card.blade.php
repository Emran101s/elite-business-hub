@props(['title'])
<section {{ $attributes->class('overflow-hidden rounded-[16px] border border-line bg-white shadow-sm') }}>
    <h3 class="bg-navy px-4 py-2 text-xs font-semibold text-white">{{ $title }}</h3>
    <div class="p-4 text-xs">{{ $slot }}</div>
</section>
