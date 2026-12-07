{{-- Loading and failure states for the component's server records. --}}
<div {{ $attributes }}>
    <x-ui.loading-state x-show="source.loading && !source.rows.length" x-cloak />
    <p class="rounded-xl bg-rose-50 p-3 text-xs text-rose-700" role="alert" x-show="source.error" x-cloak>
        <span x-text="source.error"></span>
        <button type="button" class="ml-2 font-bold underline" @click="$store.data.refresh()">Try again</button>
    </p>
</div>
