@props(['id', 'statuses'])
{{-- Works with the dataTable component. Changing either field drops hidden rows from the selection. --}}
<div {{ $attributes->class('flex flex-wrap items-center gap-2') }}>
    <x-ui.field label="Search records" :for="$id.'-search'" hide-label class="relative min-w-40 flex-1">
        {{ svg('lucide-search', 'pointer-events-none absolute top-1/2 left-4 size-4 -translate-y-1/2 text-slate-400', ['aria-hidden' => 'true']) }}
        <x-ui.input :id="$id.'-search'" type="search" placeholder="Search records" class="!rounded-full !py-3 !pl-10" x-model="table.search" @input="prune()" />
    </x-ui.field>
    <x-ui.field label="Filter by status" :for="$id.'-filter'" hide-label class="w-36">
        <x-ui.select :id="$id.'-filter'" :options="['All', ...$statuses]" class="!rounded-full !py-3 !pl-4" x-model="table.filter" @change="prune()" />
    </x-ui.field>
    {{ $slot }}
</div>
