@props(['type', 'id'])
{{-- Invoice and Sales order share this list and editor; only the type differs. --}}
@php
    use App\Models\Document;

    $label = Document::TYPES[$type]['label'];
    $noun = strtolower($label);
    $statuses = Document::statuses($type);
    $canDelete = auth()->user()->can('delete-records');
    $config = [
        'key' => $type,
        'resource' => 'documents',
        'needs' => ['clients', 'events'],
        'where' => ['type' => $type],
        'searchKeys' => ['number', 'client_name'],
        'tones' => ['Draft' => 'neutral', 'Issued' => 'pending', Document::TYPES[$type]['done'] => 'positive', 'Cancelled' => 'neutral'],
        'defaults' => ['type' => $type, 'client_id' => null, 'event_id' => null, 'status' => 'Draft', 'issued_on' => '', 'due_on' => '', 'terms' => '', 'lines' => []],
        'transitions' => collect($statuses)->mapWithKeys(fn (string $status): array => [$status => Document::nextStatuses($type, $status)]),
    ];
    $columns = [
        ['key' => 'number', 'label' => 'Number', 'under' => 'client_name'],
        ['key' => 'issued', 'label' => 'Issued'],
        ['key' => 'total', 'label' => 'Total'],
        ['key' => 'status', 'label' => 'Status', 'badge' => true],
    ];
    $fields = [
        ['name' => 'client_id', 'label' => 'Client', 'type' => 'lookup', 'source' => 'clients', 'half' => true],
        ['name' => 'event_id', 'label' => 'Event', 'type' => 'lookup', 'source' => 'events', 'half' => true],
        ['name' => 'issued_on', 'label' => 'Issue date', 'type' => 'date', 'half' => true],
        ['name' => 'due_on', 'label' => $type === 'invoice' ? 'Due date' : 'Delivery date', 'type' => 'date', 'half' => true],
        ['name' => 'terms', 'label' => 'Terms', 'type' => 'textarea'],
    ];
    $input = 'control !px-2.5 !py-1.5';
@endphp
<div class="@container space-y-4 p-4" x-data="documentView({{ Js::from($config) }})">
    <x-ui.source-status />
    <div class="grid grid-cols-1 gap-3 @xs:grid-cols-3">
        <x-ui.metric-card label="{{ $label }}s" icon="files"><span x-text="rows.length"></span></x-ui.metric-card>
        <x-ui.metric-card label="Drafts" icon="pencil-line"><span x-text="rows.filter((row) => row.status === 'Draft').length"></span></x-ui.metric-card>
        <x-ui.metric-card label="{{ Document::TYPES[$type]['done'] }}" icon="circle-check"><span x-text="rows.filter((row) => row.status === '{{ Document::TYPES[$type]['done'] }}').length"></span></x-ui.metric-card>
    </div>
    <x-ui.search-filter-bar :$id :$statuses>
        <x-ui.button variant="primary" @click="openCreate({ event_id: activeEventId, client_id: activeEvent?.client_id ?? null })">
            {{ svg('lucide-plus', 'size-3.5', ['aria-hidden' => 'true']) }} New {{ $noun }}
        </x-ui.button>
    </x-ui.search-filter-bar>
    <p class="rounded-2xl bg-rose-50 px-4 py-3 text-xs text-rose-700" role="alert" x-show="notice && inspectedId === null" x-cloak x-text="notice"></p>

    @if ($canDelete)
        <x-ui.bulk-action-bar>
            <x-ui.button variant="danger" @click="askDelete()">Delete drafts</x-ui.button>
        </x-ui.bulk-action-bar>
    @endif

    <x-ui.data-table :caption="$label.' list'" :$columns title-key="number" class="rounded-2xl bg-white shadow-soft" x-show="rows.length" />
    <x-ui.empty-state :icon="config('orbit.modules.'.str_replace('_', '-', $type).'.icon')" :title="'No '.$noun.'s yet'" x-show="!rows.length && !source.loading">
        Use "New {{ $noun }}" to prepare the first one.
    </x-ui.empty-state>

    <x-ui.confirm-dialog :id="$id.'-confirm'" title="Delete selected drafts?" confirm-label="Delete" on-confirm="confirmDelete()"
                         x-ref="confirm" @close="pendingDelete = []">
        <span x-text="pendingDelete.length"></span> selected {{ $noun }}(s) will be removed. Issued documents cannot be deleted.
    </x-ui.confirm-dialog>

    <x-ui.record-inspector :id="$id.'-inspector'" :eyebrow="'ORBIT / '.strtoupper($label)" class="!max-w-xl" x-ref="inspector" @close="inspectedId = null">
        <x-slot:title><span x-text="inspected ? inspected.number : 'New {{ $noun }}'"></span></x-slot:title>

        <p class="mb-3 flex items-center gap-2 rounded-2xl bg-accent-soft px-4 py-3 text-xs text-accent-text" x-show="!editable">
            {{ svg('lucide-lock', 'size-4 shrink-0', ['aria-hidden' => 'true']) }}
            <span>
            This {{ $noun }} is <span x-text="inspected?.status.toLowerCase()"></span> and can no longer be edited.</span>
        </p>

        <form class="space-y-3" @submit.prevent="save()" novalidate>
            <fieldset class="space-y-3" :disabled="!editable">
                <div class="grid grid-cols-2 gap-3">
                    @foreach ($fields as $field)
                        <x-ui.field :label="$field['label']" :for="$id.'-'.$field['name']" :error="'errors.'.$field['name']"
                                    :class="($field['half'] ?? false) ? 'col-span-1' : 'col-span-2'">
                            @if ($field['type'] === 'lookup')
                                <select id="{{ $id }}-{{ $field['name'] }}" class="control"
                                        @change="draft.{{ $field['name'] }} = Number($event.target.value) || null">
                                    <option value="" :selected="!draft.{{ $field['name'] }}">None</option>
                                    <template x-for="option in $store.data.rows('{{ $field['source'] }}')" :key="option.id">
                                        <option :value="option.id" :selected="option.id === draft.{{ $field['name'] }}" x-text="option.name"></option>
                                    </template>
                                </select>
                            @elseif ($field['type'] === 'textarea')
                                <x-ui.textarea :id="$id.'-'.$field['name']" x-model="draft.{{ $field['name'] }}" />
                            @else
                                <x-ui.input :id="$id.'-'.$field['name']" type="date" x-model="draft.{{ $field['name'] }}" />
                            @endif
                        </x-ui.field>
                    @endforeach
                </div>

                <section class="space-y-2 text-xs" aria-label="Line items">
                    <h4 class="text-[10px] font-semibold tracking-[0.12em] text-slate-500 uppercase">Line items</h4>
                    <p class="text-slate-500">Amounts are in JOD. No tax is applied unless you add one; confirm rates with your accountant.</p>

                    <template x-for="(line, index) in draft.lines ?? []" :key="index">
                        <div class="space-y-3 rounded-2xl bg-white p-4 shadow-soft">
                            <label class="block">
                                <span class="mb-1 block text-[11px] font-semibold text-slate-600">Description</span>
                                <input type="text" dir="auto" class="{{ $input }}" x-model="line.description">
                            </label>
                            <div class="grid grid-cols-3 items-end gap-2">
                                <label><span class="mb-1 block text-[11px] font-semibold text-slate-600">Quantity</span><input type="text" inputmode="decimal" class="{{ $input }}" x-model="line.quantity"></label>
                                <label><span class="mb-1 block text-[11px] font-semibold text-slate-600">Rate</span><input type="text" inputmode="decimal" class="{{ $input }}" x-model="line.rate"></label>
                                <div class="py-1.5 text-right">Line total <strong class="block" x-text="money(totalsOf(line).total_fils)"></strong></div>
                            </div>

                            <template x-for="(tax, position) in line.taxes" :key="position">
                                <div class="flex flex-wrap items-end gap-2 rounded-xl bg-canvas p-3">
                                    <label class="min-w-0 flex-1"><span class="mb-1 block text-[11px] font-semibold text-slate-600">Tax name</span><input type="text" dir="auto" class="{{ $input }}" x-model="tax.name"></label>
                                    <label class="w-20"><span class="mb-1 block text-[11px] font-semibold text-slate-600">Rate %</span><input type="text" inputmode="decimal" class="{{ $input }}" x-model="tax.rate"></label>
                                    <label class="flex items-center gap-1 py-1.5" title="Charge this tax on the amount plus the taxes above it">
                                        <input type="checkbox" class="size-4 rounded accent-accent" x-model="tax.compound"> Compound
                                    </label>
                                    <button type="button" class="py-1.5 text-rose-700" x-show="editable" @click="line.taxes.splice(position, 1)">Remove tax</button>
                                </div>
                            </template>

                            <p class="text-rose-700" role="alert" x-show="lineError(index)" x-text="lineError(index)"></p>
                            <div class="flex justify-between gap-2" x-show="editable">
                                <button type="button" class="rounded-full bg-accent-soft px-3 py-1 font-semibold text-accent-text" x-show="line.taxes.length < 3" @click="addTax(line)">Add tax</button>
                                <button type="button" class="ml-auto text-rose-700" @click="draft.lines.splice(index, 1)">Remove line</button>
                            </div>
                        </div>
                    </template>

                    <p class="text-rose-700" role="alert" x-show="errors.lines" x-text="errors.lines"></p>
                    <x-ui.button x-show="editable" @click="addLine()">Add line</x-ui.button>
                </section>
            </fieldset>

            <dl class="ml-auto grid w-64 grid-cols-2 gap-y-1 rounded-2xl bg-white p-4 text-right text-xs shadow-soft" aria-live="polite">
                <dt class="text-slate-500">Subtotal</dt><dd x-text="money(preview.subtotal_fils)"></dd>
                <dt class="text-slate-500">Tax</dt><dd x-text="money(preview.tax_fils)"></dd>
                <dt class="mt-1 border-t-2 border-accent pt-2 text-sm font-extrabold">Total</dt><dd class="mt-1 border-t-2 border-accent pt-2 text-sm font-extrabold" x-text="money(preview.total_fils)"></dd>
            </dl>

            <p class="rounded-2xl bg-rose-50 px-4 py-3 text-xs text-rose-700" role="alert" x-show="notice" x-text="notice"></p>
            <p class="rounded-2xl bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-800" role="status" x-show="saved">Saved.</p>

            <div class="flex flex-wrap gap-2 border-t border-line pt-4">
                <x-ui.button type="submit" variant="primary" x-show="editable" x-bind:disabled="busy">Save</x-ui.button>
                <template x-for="status in nextStatuses" :key="status">
                    <x-ui.button x-bind:disabled="busy" @click="setStatus(status)"><span x-text="statusAction(status)"></span></x-ui.button>
                </template>
                <a class="flex items-center gap-2 rounded-full border border-line bg-white px-4 py-2 text-xs font-semibold transition-colors hover:bg-canvas" x-show="inspectedId !== null" target="_blank" rel="noopener"
                   :href="'/documents/' + inspectedId + '/print'">{{ svg('lucide-printer', 'size-3.5', ['aria-hidden' => 'true']) }} Print or save PDF</a>
                @if ($canDelete)
                    <x-ui.button variant="danger" x-show="inspectedId !== null && editable"
                                 @click="window.confirm('Delete this draft?') && removeOne()">Delete</x-ui.button>
                @endif
            </div>
        </form>
    </x-ui.record-inspector>
</div>
