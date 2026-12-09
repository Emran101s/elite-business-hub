@props(['id', 'eyebrow' => 'RECORD INSPECTOR'])
{{-- Side panel. Clicking the backdrop closes it. --}}
<dialog {{ $attributes->class('m-0 ml-auto h-dvh max-h-dvh w-full max-w-md bg-white p-0 text-ink shadow-float backdrop:bg-dark/30 backdrop:backdrop-blur-sm') }}
        aria-labelledby="{{ $id }}-title" @click="$event.target === $el && $el.close()">
    <div class="flex min-h-full flex-col">
        <x-ui.card-header :$eyebrow>
            <span id="{{ $id }}-title" dir="auto">{{ $title }}</span>
            <x-slot:actions>
                <button type="button" class="p-1 text-slate-500 hover:text-ink" aria-label="Close panel" @click="$el.closest('dialog').close()">
                    {{ svg('lucide-x', 'size-5', ['aria-hidden' => 'true']) }}
                </button>
            </x-slot:actions>
        </x-ui.card-header>
        <div class="flex-1 bg-canvas p-6">{{ $slot }}</div>
    </div>
</dialog>
