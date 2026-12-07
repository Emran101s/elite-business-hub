{{-- Counts only rows a bulk action can reach: selected and visible. --}}
<div {{ $attributes->class('flex flex-wrap items-center gap-2 rounded-xl bg-navy p-3 text-xs text-white shadow-lg') }}
     role="toolbar" aria-label="Bulk actions" x-show="targets.length" x-cloak>
    <strong aria-live="polite"><span x-text="targets.length"></span> selected</strong>
    {{ $slot }}
    <button type="button" class="ml-auto text-gold" @click="clearSelection()">Clear selection</button>
</div>
