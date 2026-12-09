@props(['side', 'letter'])
<section {{ $attributes->class('flex min-w-0 flex-col') }} aria-label="Pane {{ $letter }}" x-show="shows('{{ $side }}')">
    <div class="mb-2 flex items-center justify-between">
        <strong class="flex items-center gap-2 text-xs text-ink">
            <span class="grid size-5 place-items-center rounded-md bg-navy text-[10px] font-bold text-gold" aria-hidden="true">{{ $letter }}</span>
            <span class="sr-only">{{ $letter }} ·</span>
            <span x-text="modules[panes.{{ $side }}].label"></span>
        </strong>
        <button type="button" class="flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold tracking-wider transition-colors"
                :class="active === '{{ $side }}' ? 'bg-gold-wash text-gold-text' : 'text-gold-muted hover:bg-gold-pale'"
                @click="active = '{{ $side }}'" :aria-pressed="active === '{{ $side }}'">
            <span class="size-1.5 rounded-full" :class="active === '{{ $side }}' ? 'bg-gold' : 'bg-slate-300'" aria-hidden="true"></span>
            <span x-text="active === '{{ $side }}' ? 'ACTIVE' : 'SET ACTIVE'"></span>
        </button>
    </div>

    <div class="min-h-0 flex-1">
        @foreach (\App\Support\ModuleRegistry::all() as $key => $module)
            <article class="flex h-full flex-col overflow-hidden rounded-card border bg-white shadow-sm transition-colors"
                     :class="split && active === '{{ $side }}' ? 'border-gold/60' : 'border-line'"
                     x-show="panes.{{ $side }} === '{{ $key }}'" x-cloak data-module="{{ $key }}">
                <x-ui.dark-card-header>{{ $module['label'] }}</x-ui.dark-card-header>
                <div class="flex min-h-0 flex-1 flex-col overflow-auto">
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
