@props(['variant' => 'secondary'])
<button {{ $attributes->merge(['type' => 'button'])->class([
    'inline-flex items-center justify-center gap-1.5 rounded-full px-4 py-2 text-xs font-semibold transition-colors disabled:opacity-50',
    'bg-dark text-white hover:bg-accent-strong' => $variant === 'primary',
    'bg-accent-strong text-white hover:bg-accent-text' => $variant === 'accent',
    'border border-line bg-white text-ink hover:bg-canvas' => $variant === 'secondary',
    'bg-canvas text-ink hover:bg-line' => $variant === 'soft',
    'bg-dark text-white hover:bg-ink' => $variant === 'dark',
    'bg-white/15 text-white hover:bg-white/25' => $variant === 'on-dark',
    'bg-rose-700 text-white hover:bg-rose-800' => $variant === 'danger',
    'bg-rose-50 text-rose-700 ring-1 ring-rose-200 ring-inset hover:bg-rose-100' => $variant === 'danger-soft',
]) }}>{{ $slot }}</button>
