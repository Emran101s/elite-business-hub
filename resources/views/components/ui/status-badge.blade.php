{{-- Set data-tone (positive, pending, neutral) statically or with x-bind:data-tone. --}}
<span {{ $attributes->class([
    'inline-block rounded-full px-2 py-1 text-xs whitespace-nowrap',
    'data-[tone=positive]:bg-emerald-50 data-[tone=positive]:text-emerald-800',
    'data-[tone=pending]:bg-gold-wash data-[tone=pending]:text-gold-text',
    'data-[tone=neutral]:bg-slate-100 data-[tone=neutral]:text-slate-600',
]) }}>{{ $slot }}</span>
