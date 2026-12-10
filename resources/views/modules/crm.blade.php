@php
    use App\Models\Opportunity;

    $id = "crm-$side";
    $tones = ['Qualified' => 'bg-slate-400', 'Proposal' => 'bg-accent', 'Negotiation' => 'bg-accent-strong', 'Won' => 'bg-signal'];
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
<div class="@container space-y-4 p-3 sm:p-4" x-data="pipelineView({{ Js::from($config) }})">
    <x-ui.source-status />
    <div class="grid grid-cols-1 gap-3 @sm:grid-cols-3">
        <x-ui.metric-card label="Open pipeline" icon="wallet"><span class="text-lg" x-text="money(totals.open)"></span></x-ui.metric-card>
        <x-ui.metric-card label="Weighted forecast" icon="trending-up"><span class="text-lg" x-text="money(totals.weighted)"></span></x-ui.metric-card>
        <x-ui.metric-card label="Won" icon="trophy"><span class="text-lg" x-text="money(totals.won)"></span></x-ui.metric-card>
    </div>
    <div class="flex justify-end">
        <x-ui.button variant="primary" @click="openCreate()">{{ svg('lucide-plus', 'size-3.5', ['aria-hidden' => 'true']) }} New opportunity</x-ui.button>
    </div>
    <p class="rounded-xl bg-rose-50 p-3 text-xs text-rose-700" role="alert" x-show="notice && inspectedId === null" x-cloak x-text="notice"></p>

    <div class="overflow-x-auto pb-2">
        <div class="grid min-w-[680px] grid-cols-4 gap-3">
            @foreach (Opportunity::STAGES as $stage)
                <section class="min-h-48 rounded-2xl bg-white p-2.5 shadow-soft ring-2 transition" aria-label="{{ $stage }}"
                         x-data="{ over: false }" :class="over ? 'ring-accent/40' : 'ring-transparent'"
                         @dragover.prevent @dragenter="over = true" @dragleave.self="over = false" @drop="over = false"
                         @drop.prevent="drop('stage', '{{ $stage }}')">
                    <h3 class="mb-3 px-1.5 pt-1 text-xs font-bold text-ink">
                        <span class="flex items-center justify-between">
                            <span class="flex items-center gap-2"><span class="size-2 rounded-full {{ $tones[$stage] }}" aria-hidden="true"></span>{{ $stage }}</span>
                            <span class="grid min-w-6 place-items-center rounded-full bg-canvas px-2 py-0.5 text-[11px] font-semibold text-slate-600" x-text="column('{{ $stage }}').length"></span>
                        </span>
                        <span class="mt-1 block pl-4 font-medium text-slate-500" x-text="money(totals.stages['{{ $stage }}'].total)"></span>
                    </h3>
                    <ul class="space-y-2.5">
                        <li class="rounded-2xl border-2 border-dashed border-line px-3 py-8 text-center text-xs text-slate-400" x-show="!column('{{ $stage }}').length">Drop a deal here</li>
                        <template x-for="deal in column('{{ $stage }}')" :key="deal.id">
                            <li class="cursor-grab rounded-2xl bg-canvas p-3 text-xs transition hover:-translate-y-0.5 hover:shadow-soft active:cursor-grabbing" draggable="true" @dragstart="drag($event, deal.id)">
                                <button type="button" class="block w-full text-left text-[13px] leading-snug font-bold" dir="auto" @click="inspect(deal.id)" x-text="deal.title"></button>
                                <div class="text-slate-500" dir="auto" x-text="deal.client"></div>
                                <div class="mt-2.5 text-sm font-extrabold tracking-tight" x-text="money(deal.amount_fils)"></div>
                                <div class="mt-2 h-1.5 rounded-full bg-white" role="presentation">
                                    <div class="h-1.5 rounded-full bg-accent" :style="`width: ${Math.min(100, deal.confidence)}%`"></div>
                                </div>
                                <div class="mt-2 flex items-center gap-2 text-slate-500">
                                    <span class="grid size-6 place-items-center rounded-full bg-white text-[10px] font-bold text-accent-strong" :title="deal.owner" x-text="(deal.owner ?? '').slice(0, 2).toUpperCase()"></span>
                                    <span x-text="deal.confidence + '% confidence'"></span>
                                </div>
                                <div class="mt-2 rounded-xl bg-accent-wash px-2.5 py-1.5 font-medium text-accent-text" x-show="deal.next_action" x-text="deal.next_action"></div>
                                <select class="control mt-3 !rounded-full !py-1.5 !text-[11px]" :aria-label="'Stage of ' + deal.title"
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
                <x-ui.button variant="danger-soft" x-show="inspectedId !== null" @click="confirmRemoveOne({ title: 'Delete this opportunity?', message: 'It will be removed from the pipeline.' })">Delete</x-ui.button>
            @endcan
        </x-ui.record-form>
    </x-ui.record-inspector>
</div>
