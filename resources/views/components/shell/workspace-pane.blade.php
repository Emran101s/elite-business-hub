@props(['side', 'letter'])
<section {{ $attributes->class('flex min-w-0 flex-col') }} aria-label="Pane {{ $letter }}" x-show="shows('{{ $side }}')">
    <div class="mb-2 flex items-center justify-between">
        <strong class="text-xs">{{ $letter }} · <span x-text="modules[panes.{{ $side }}].label"></span></strong>
        <button type="button" class="text-xs text-gold-muted" @click="active = '{{ $side }}'" :aria-pressed="active === '{{ $side }}'"
                x-text="active === '{{ $side }}' ? 'ACTIVE' : 'SET ACTIVE'"></button>
    </div>

    <div class="min-h-0 flex-1">
        @foreach (\App\Support\ModuleRegistry::all() as $key => $module)
            <article class="flex h-full flex-col overflow-hidden rounded-card border border-line bg-white shadow-sm"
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
