@props(['type'])
@php($name = config("orbit.widgets.$type"))
<section data-widget="{{ $type }}" aria-label="{{ $name }} widget"
         class="pointer-events-auto absolute w-[220px] overflow-hidden rounded-widget bg-white shadow-float ring-1 ring-line"
         x-show="widget('{{ $type }}')" x-cloak :style="widgetStyle('{{ $type }}')" @pointerdown="raise('{{ $type }}')" @focusin="raise('{{ $type }}')">
    <div class="flex cursor-grab touch-none items-center gap-1 border-b border-line bg-canvas p-2 text-ink" @pointerdown="dragWidget($event, '{{ $type }}')">
        <button type="button" class="p-1 text-accent-strong" @keydown="nudgeWidget($event, '{{ $type }}')"
                aria-label="Move {{ $name }} with arrow keys" title="Drag, or use arrow keys">
            {{ svg('lucide-grip-vertical', 'size-[15px]', ['aria-hidden' => 'true']) }}
        </button>
        <h2 class="flex-1 text-xs font-semibold">{{ $name }}</h2>
        <button type="button" data-no-drag class="p-1 text-slate-500 hover:text-ink" @click="toggleMinimized('{{ $type }}')"
                :aria-expanded="!widget('{{ $type }}')?.minimized" aria-label="Minimize {{ $name }}">
            {{ svg('lucide-minus', 'size-3.5', ['aria-hidden' => 'true']) }}
        </button>
        <button type="button" data-no-drag class="p-1 text-slate-500 hover:text-ink" @click="closeWidget('{{ $type }}')" aria-label="Close {{ $name }}">
            {{ svg('lucide-x', 'size-3.5', ['aria-hidden' => 'true']) }}
        </button>
    </div>
    <div class="p-4 text-xs" x-show="!widget('{{ $type }}')?.minimized">
        {{ $slot }}
    </div>
</section>
