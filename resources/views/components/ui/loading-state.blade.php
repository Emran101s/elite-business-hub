@props(['label' => 'Loading', 'lines' => 3])
<div {{ $attributes->class('space-y-3 p-4') }} role="status">
    <span class="sr-only">{{ $label }}</span>
    @for ($line = 0; $line < $lines; $line++)
        <div class="flex items-center gap-3 rounded-2xl bg-white p-3 shadow-soft motion-safe:animate-pulse" aria-hidden="true">
            <div class="size-9 rounded-full bg-canvas"></div>
            <div class="h-3 flex-1 rounded-full bg-canvas"></div>
            <div class="h-3 w-16 rounded-full bg-accent-soft"></div>
        </div>
    @endfor
</div>
