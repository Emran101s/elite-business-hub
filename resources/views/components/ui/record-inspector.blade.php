@props(['id', 'eyebrow' => 'RECORD INSPECTOR'])
{{-- Side panel. Clicking the backdrop closes it. --}}
<dialog {{ $attributes->class('m-0 ml-auto h-dvh max-h-dvh w-full max-w-md bg-white p-0 text-ink shadow-2xl backdrop:bg-navy/30') }}
        aria-labelledby="{{ $id }}-title" @click="$event.target === $el && $el.close()">
    <div class="flex min-h-full flex-col">
        <x-ui.dark-card-header :$eyebrow>
            <span id="{{ $id }}-title" dir="auto">{{ $title }}</span>
            <x-slot:actions>
                <button type="button" class="p-1 text-white" aria-label="Close panel" @click="$el.closest('dialog').close()">
                    {{ svg('lucide-x', 'size-5', ['aria-hidden' => 'true']) }}
                </button>
            </x-slot:actions>
        </x-ui.dark-card-header>
        <div class="flex-1 p-5">{{ $slot }}</div>
    </div>
</dialog>
