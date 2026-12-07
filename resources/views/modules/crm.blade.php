@php
    use App\Models\Opportunity;

    $id = "crm-$side";
    $config = [
        'resource' => 'opportunities',
        'needs' => ['clients', 'users'],
        'searchKeys' => ['title', 'client'],
        'stages' => Opportunity::STAGES,
        'defaults' => ['client_id' => null, 'title' => '', 'stage' => 'Qualified', 'amount' => '', 'confidence' => 25, 'owner_id' => null, 'next_action' => ''],
    ];
    $fields = [
        ['name' => 'client_id', 'label' => 'Client', 'type' => 'lookup', 'source' => 'clients'],
        ['name' => 'title', 'label' => 'Event or project'],
        ['name' => 'stage', 'label' => 'Stage', 'type' => 'select', 'options' => Opportunity::STAGES, 'half' => true],
        ['name' => 'owner_id', 'label' => 'Owner', 'type' => 'lookup', 'source' => 'users', 'half' => true],
        ['name' => 'amount', 'label' => 'Value (JOD)', 'half' => true],
        ['name' => 'confidence', 'label' => 'Confidence %', 'type' => 'number', 'half' => true],
        ['name' => 'next_action', 'label' => 'Next action'],
    ];
@endphp
<div class="@container space-y-4 p-4" x-data="pipelineView({{ Js::from($config) }})">
    <x-ui.source-status />
    <div class="grid grid-cols-1 gap-2 @sm:grid-cols-3">
        <x-ui.metric-card label="Open pipeline"><span class="text-base" x-text="money(totals.open)"></span></x-ui.metric-card>
        <x-ui.metric-card label="Weighted forecast"><span class="text-base" x-text="money(totals.weighted)"></span></x-ui.metric-card>
        <x-ui.metric-card label="Won"><span class="text-base" x-text="money(totals.won)"></span></x-ui.metric-card>
    </div>
    <div class="flex justify-end">
        <x-ui.button variant="primary" @click="openCreate()">{{ svg('lucide-plus', 'size-3.5', ['aria-hidden' => 'true']) }} New opportunity</x-ui.button>
    </div>
    <p class="rounded-xl bg-rose-50 p-3 text-xs text-rose-700" role="alert" x-show="notice && inspectedId === null" x-cloak x-text="notice"></p>

    <div class="overflow-x-auto pb-2">
        <div class="grid min-w-[640px] grid-cols-4 gap-2">
            @foreach (Opportunity::STAGES as $stage)
                <section class="min-h-48 rounded-[16px] border border-line bg-canvas p-2" aria-label="{{ $stage }}"
                         @dragover.prevent @drop.prevent="drop('stage', '{{ $stage }}')">
                    <h3 class="rounded-lg bg-navy px-3 py-2 text-xs font-semibold text-white">
                        <span class="flex justify-between">{{ $stage }} <span class="text-gold" x-text="column('{{ $stage }}').length"></span></span>
                        <span class="block font-normal text-slate-300" x-text="money(totals.stages['{{ $stage }}'].total)"></span>
                    </h3>
                    <ul class="mt-2 space-y-2">
                        <template x-for="deal in column('{{ $stage }}')" :key="deal.id">
                            <li class="cursor-grab rounded-[13px] border border-line bg-white p-3 text-xs shadow-sm" draggable="true" @dragstart="drag($event, deal.id)">
                                <button type="button" class="block w-full text-left font-semibold" dir="auto" @click="inspect(deal.id)" x-text="deal.title"></button>
                                <div class="text-slate-500" dir="auto" x-text="deal.client"></div>
                                <div class="mt-2 font-semibold" x-text="money(deal.amount_fils)"></div>
                                <div class="text-slate-500" x-text="deal.owner + ' · ' + deal.confidence + '%'"></div>
                                <div class="mt-1 text-gold-muted" x-text="deal.next_action"></div>
                                <select class="mt-2 w-full rounded-lg border border-line bg-white p-1" :aria-label="'Stage of ' + deal.title"
                                        @change="move(deal.id, { stage: $event.target.value })">
                                    @foreach (Opportunity::STAGES as $option)
                                        <option :selected="deal.stage === '{{ $option }}'">{{ $option }}</option>
                                    @endforeach
                                </select>
                            </li>
                        </template>
                    </ul>
                </section>
            @endforeach
        </div>
    </div>

    <x-ui.record-inspector :id="$id.'-inspector'" eyebrow="ORBIT / OPPORTUNITY" x-ref="inspector" @close="inspectedId = null">
        <x-slot:title><span x-text="inspected ? inspected.title : 'New opportunity'"></span></x-slot:title>
        <x-ui.record-form :$id :$fields>
            @can('delete-records')
                <x-ui.button variant="danger" x-show="inspectedId !== null" @click="window.confirm('Delete this opportunity?') && removeOne()">Delete</x-ui.button>
            @endcan
        </x-ui.record-form>
    </x-ui.record-inspector>
</div>
