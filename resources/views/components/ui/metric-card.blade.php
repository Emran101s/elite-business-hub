@props(['label'])
<div {{ $attributes->class('rounded-2xl bg-white p-4 shadow-soft') }}>
    <div class="text-[10px] tracking-widest text-slate-500 uppercase">{{ $label }}</div>
    <div class="mt-1 text-2xl font-bold tracking-tight">{{ $slot }}</div>
</div>
