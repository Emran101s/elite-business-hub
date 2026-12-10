@props(['id', 'eyebrow' => 'RECORD INSPECTOR'])
{{--
    Side sheet for one record. The header stays put while the body scrolls. Clicking the backdrop
    closes it, but only when the press began and ended there, so selecting text never loses an edit.
    Optional `meta` slot: a line of context under the title. The header is a div: a header element
    here would be exposed to screen readers as a second page banner.
--}}
<dialog {{ $attributes->class('my-2 mr-2 ml-auto h-auto max-h-none w-[calc(100%-1rem)] max-w-md overflow-hidden rounded-card bg-white p-0 text-ink shadow-float backdrop:bg-dark/30 backdrop:backdrop-blur-sm open:motion-safe:animate-sheet-in backdrop:motion-safe:animate-fade-in sm:my-3 sm:mr-3 sm:w-full') }}
        aria-labelledby="{{ $id }}-title" x-backdrop-close>
    <div class="flex h-full flex-col">
        <div class="flex shrink-0 items-start justify-between gap-3 border-b border-line px-6 py-5">
            <div class="min-w-0">
                <div class="text-[10px] font-semibold tracking-[0.16em] text-accent-strong">{{ $eyebrow }}</div>
                <h2 class="mt-1 truncate text-left text-xl font-bold tracking-tight text-ink" dir="auto"><span id="{{ $id }}-title">{{ $title }}</span></h2>
                {{ $meta ?? '' }}
            </div>
            <button type="button" class="grid size-9 shrink-0 place-items-center rounded-full bg-canvas text-slate-500 transition-colors hover:bg-accent-soft hover:text-accent-text"
                    aria-label="Close panel" @click="$el.closest('dialog').close()">
                {{ svg('lucide-x', 'size-4', ['aria-hidden' => 'true']) }}
            </button>
        </div>
        <div class="flex-1 overflow-y-auto overscroll-contain bg-canvas p-6">{{ $slot }}</div>
    </div>
</dialog>
