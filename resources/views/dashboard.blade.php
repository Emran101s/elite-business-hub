@php($config = [
    'userId' => auth()->id(),
    'modules' => \App\Support\ModuleRegistry::all(),
    'widgets' => config('orbit.widgets'),
    'defaultPanes' => config('orbit.default_panes'),
    'savedLayout' => auth()->user()->layout,
])
<x-layouts.base title="Control room">
    <div class="min-h-screen p-3" x-data="orbitShell({{ Js::from($config) }})"
         @resize.window="fitWidgets()" @fullscreenchange.document="fullscreen = !!document.fullscreenElement">
        <div x-ref="shell" class="relative mx-auto flex h-[calc(100vh-24px)] min-h-[740px] max-w-[1920px] flex-col overflow-hidden rounded-shell bg-canvas shadow-2xl">
            <x-shell.header />

            <div class="flex min-h-0 flex-1">
                <x-shell.module-rail />

                <main class="flex min-w-0 flex-1 flex-col p-5 pb-24">
                    <div class="mb-4 flex justify-between gap-3">
                        <h1 class="text-3xl font-semibold">Landscape canvas<span class="text-gold">.</span></h1>
                        <div class="flex gap-2">
                            <button type="button" class="rounded-xl border border-line p-2 hover:bg-gold-pale" @click="toggleSplit()" :aria-pressed="split" title="Toggle split" aria-label="Toggle split view">
                                {{ svg('lucide-columns-2', 'size-[18px]', ['aria-hidden' => 'true']) }}
                            </button>
                            <button type="button" class="rounded-xl border border-line p-2 hover:bg-gold-pale" @click="swap()" title="Swap" aria-label="Swap panes">
                                {{ svg('lucide-arrow-left-right', 'size-[18px]', ['aria-hidden' => 'true']) }}
                            </button>
                            <button type="button" class="rounded-xl border border-line px-3 text-xs hover:bg-gold-pale" @click="setRatio(50)">50:50</button>
                        </div>
                    </div>

                    <div x-ref="panes" class="flex min-h-0 flex-1 gap-3">
                        <x-shell.workspace-pane side="left" letter="A"
                            x-bind:style="{ width: split ? `calc((100% - 32px) * ${ratio / 100})` : '100%' }" />
                        <x-shell.split-handle />
                        <x-shell.workspace-pane side="right" letter="B" class="flex-1" />
                    </div>
                </main>
            </div>

            <x-shell.floating-dock />
            <x-shell.widget-layer />
            <x-shell.widget-launcher />
        </div>
    </div>
</x-layouts.base>
