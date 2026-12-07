@props(['id', 'title', 'confirmLabel' => 'Confirm', 'onConfirm'])
{{-- Native modal dialog: traps focus, closes on Escape and sits above widgets and dock. --}}
<dialog {{ $attributes->class('m-auto w-full max-w-sm overflow-hidden rounded-card bg-white p-0 text-ink shadow-2xl backdrop:bg-navy/30') }}
        aria-labelledby="{{ $id }}-title">
    <div class="bg-navy p-4 text-white">
        <h3 id="{{ $id }}-title" class="text-sm font-semibold">{{ $title }}</h3>
    </div>
    <div class="p-4 text-sm">{{ $slot }}</div>
    <div class="flex justify-end gap-2 p-4 pt-0">
        <x-ui.button autofocus @click="$el.closest('dialog').close()">Cancel</x-ui.button>
        <x-ui.button variant="danger" @click="{{ $onConfirm }}">{{ $confirmLabel }}</x-ui.button>
    </div>
</dialog>
