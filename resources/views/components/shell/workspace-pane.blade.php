@props(['side', 'letter'])
<section {{ $attributes->class('flex min-w-0 flex-col') }} aria-label="Pane {{ $letter }}" x-show="shows('{{ $side }}')">
    <div class="mb-2 flex items-center justify-between px-1">
        <strong class="flex items-center gap-2 text-xs text-ink">
            <span class="grid size-5 place-items-center rounded-full bg-dark text-[10px] font-bold text-white" aria-hidden="true">{{ $letter }}</span>
            <span class="sr-only">{{ $letter }} ·</span>
            <span x-text="modules[panes.{{ $side }}].label"></span>
        </strong>
        <button type="button" class="flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold tracking-wider transition-colors"
                :class="active === '{{ $side }}' ? 'bg-white text-accent-text shadow-soft' : 'text-slate-500 hover:bg-white'"
                @click="active = '{{ $side }}'" :aria-pressed="active === '{{ $side }}'">
            <span class="size-1.5 rounded-full" :class="active === '{{ $side }}' ? 'bg-accent' : 'bg-slate-300'" aria-hidden="true"></span>
            <span x-text="active === '{{ $side }}' ? 'ACTIVE' : 'SET ACTIVE'"></span>
        </button>
    </div>

    <div class="min-h-0 flex-1">
        @foreach (\App\Support\ModuleRegistry::all() as $key => $module)
            <article class="flex h-full flex-col overflow-hidden rounded-card bg-white shadow-soft ring-1 transition"
                     :class="splitView && active === '{{ $side }}' ? 'ring-accent/50' : 'ring-transparent'"
                     x-show="panes.{{ $side }} === '{{ $key }}'" x-cloak data-module="{{ $key }}">
                <x-ui.card-header>{{ $module['label'] }}</x-ui.card-header>
                <div class="flex min-h-0 flex-1 flex-col overflow-auto bg-canvas">
                    @if ($key === 'gallery')
                        @include('gallery.index', ['side' => $side])
                    @elseif (view()->exists("modules.$key"))
                        @include("modules.$key", ['side' => $side, 'moduleKey' => $key])
                    @else
                        <x-ui.empty-state class="my-auto" :icon="$module['icon']" title="Nothing here yet">
                            {{ $module['summary'] }}
                        </x-ui.empty-state>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
</section>
