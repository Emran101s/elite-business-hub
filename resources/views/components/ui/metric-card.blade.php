@props(['label'])
<div {{ $attributes->class('rounded-[16px] border border-line bg-white p-3 shadow-sm') }}>
    <div class="text-[10px] tracking-widest text-slate-500 uppercase">{{ $label }}</div>
    <div class="mt-1 text-2xl font-semibold">{{ $slot }}</div>
</div>
