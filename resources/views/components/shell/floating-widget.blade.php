@props(['type'])
@php
    $name = config("orbit.widgets.$type");
    $icon = ['pulse' => 'activity', 'actions' => 'zap', 'notes' => 'sticky-note', 'checkpoint' => 'flag'][$type] ?? 'layout-grid';
@endphp
<section data-widget="{{ $type }}" aria-label="{{ $name }} widget"
         class="pointer-events-auto absolute w-[240px] overflow-hidden rounded-widget bg-white shadow-float ring-1 ring-black/5"
         x-show="widget('{{ $type }}')" x-cloak :style="widgetStyle('{{ $type }}')" @pointerdown="raise('{{ $type }}')" @focusin="raise('{{ $type }}')">
    <div class="flex cursor-grab touch-none items-center gap-2 px-3 pt-3 pb-1 text-ink active:cursor-grabbing" @pointerdown="dragWidget($event, '{{ $type }}')">
        <button type="button" class="grid size-7 shrink-0 place-items-center rounded-full bg-accent-soft text-accent-strong" @keydown="nudgeWidget($event, '{{ $type }}')"
                aria-label="Move {{ $name }} with arrow keys" title="Drag, or use arrow keys">
            {{ svg('lucide-'.$icon, 'size-3.5', ['aria-hidden' => 'true']) }}
        </button>
        <h2 class="flex-1 text-xs font-bold">{{ $name }}</h2>
        <button type="button" data-no-drag class="grid size-7 place-items-center rounded-full text-slate-500 transition-colors hover:bg-canvas hover:text-ink" @click="toggleMinimized('{{ $type }}')"
                :aria-expanded="!widget('{{ $type }}')?.minimized" aria-label="Minimize {{ $name }}">
            {{ svg('lucide-minus', 'size-3.5', ['aria-hidden' => 'true']) }}
        </button>
        <button type="button" data-no-drag class="grid size-7 place-items-center rounded-full text-slate-500 transition-colors hover:bg-canvas hover:text-ink" @click="closeWidget('{{ $type }}')" aria-label="Close {{ $name }}">
            {{ svg('lucide-x', 'size-3.5', ['aria-hidden' => 'true']) }}
        </button>
    </div>
    <div class="px-4 pt-2 pb-4 text-xs" x-show="!widget('{{ $type }}')?.minimized">
        {{ $slot }}
    </div>
</section>
