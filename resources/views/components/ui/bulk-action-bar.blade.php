{{-- Counts only rows a bulk action can reach: selected and visible. --}}
<div {{ $attributes->class('flex flex-wrap items-center gap-2 rounded-full bg-dark px-4 py-2.5 text-xs text-white shadow-float') }}
     role="toolbar" aria-label="Bulk actions" x-show="targets.length" x-cloak>
    <strong aria-live="polite"><span x-text="targets.length"></span> selected</strong>
    {{ $slot }}
    <button type="button" class="ml-auto text-accent" @click="clearSelection()">Clear selection</button>
</div>
