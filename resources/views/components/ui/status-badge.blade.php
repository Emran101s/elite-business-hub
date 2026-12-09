{{-- Set data-tone (positive, pending, neutral) statically or with x-bind:data-tone. --}}
<span {{ $attributes->class([
    'inline-block rounded-full px-2.5 py-1 text-[11px] font-semibold whitespace-nowrap',
    'data-[tone=positive]:bg-emerald-50 data-[tone=positive]:text-emerald-700',
    'data-[tone=pending]:bg-accent-wash data-[tone=pending]:text-accent-text',
    'data-[tone=neutral]:bg-slate-100 data-[tone=neutral]:text-slate-600',
]) }}>{{ $slot }}</span>
