@props(['variant' => 'secondary'])
<button {{ $attributes->merge(['type' => 'button'])->class([
    'inline-flex items-center justify-center gap-1.5 rounded-xl px-3 py-2 text-xs font-semibold disabled:opacity-50',
    'bg-gold text-navy hover:brightness-95' => $variant === 'primary',
    'border border-line bg-white text-ink hover:bg-gold-pale' => $variant === 'secondary',
    'bg-navy text-white hover:brightness-125' => $variant === 'dark',
    'bg-white/15 text-white hover:bg-white/25' => $variant === 'on-dark',
    'bg-rose-700 text-white hover:bg-rose-800' => $variant === 'danger',
]) }}>{{ $slot }}</button>
