@props(['id', 'title', 'confirmLabel' => 'Confirm', 'onConfirm'])
{{-- Native modal dialog: traps focus, closes on Escape and sits above widgets and dock. --}}
<dialog {{ $attributes->class('m-auto w-full max-w-sm overflow-hidden rounded-card bg-white p-0 text-ink shadow-float backdrop:bg-dark/30 backdrop:backdrop-blur-sm') }}
        aria-labelledby="{{ $id }}-title">
    <div class="px-6 pt-6">
        <h3 id="{{ $id }}-title" class="text-base font-bold tracking-tight">{{ $title }}</h3>
    </div>
    <div class="px-6 py-3 text-sm text-slate-600">{{ $slot }}</div>
    <div class="flex justify-end gap-2 p-6 pt-2">
        <x-ui.button autofocus @click="$el.closest('dialog').close()">Cancel</x-ui.button>
        <x-ui.button variant="danger" @click="{{ $onConfirm }}">{{ $confirmLabel }}</x-ui.button>
    </div>
</dialog>
