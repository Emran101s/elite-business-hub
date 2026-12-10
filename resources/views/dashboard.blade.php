@php($config = [
    'userId' => auth()->id(),
    'modules' => \App\Support\ModuleRegistry::all(),
    'widgets' => config('orbit.widgets'),
    'defaultPanes' => config('orbit.default_panes'),
    'savedLayout' => auth()->user()->layout,
])
<x-layouts.base title="Control room">
    <div class="min-h-screen p-1.5 sm:p-3" x-data="orbitShell({{ Js::from($config) }})"
         @resize.window="fitWidgets()" @fullscreenchange.document="fullscreen = !!document.fullscreenElement">
        <div x-ref="shell" class="relative mx-auto flex h-[calc(100vh-12px)] sm:h-[calc(100vh-24px)] min-h-[740px] max-w-[1920px] flex-col overflow-hidden rounded-shell bg-canvas shadow-float">
            <x-shell.header />

            <div class="flex min-h-0 flex-1">
                <x-shell.module-rail />

                <main class="flex min-w-0 flex-1 flex-col pt-1 pr-2 pb-24 pl-1 sm:px-5">
                    <div class="mb-4 flex justify-between gap-3">
                        <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">Landscape canvas<span class="text-accent">.</span></h1>
                        <div class="flex gap-2" x-show="!narrow">
                            <button type="button" class="grid size-10 place-items-center rounded-full bg-white shadow-soft transition-colors hover:text-accent-strong aria-pressed:bg-dark aria-pressed:text-white" @click="toggleSplit()" :aria-pressed="split" title="Toggle split" aria-label="Toggle split view">
                                {{ svg('lucide-columns-2', 'size-[18px]', ['aria-hidden' => 'true']) }}
                            </button>
                            <button type="button" class="grid size-10 place-items-center rounded-full bg-white shadow-soft transition-colors hover:text-accent-strong aria-pressed:bg-dark aria-pressed:text-white" @click="swap()" title="Swap" aria-label="Swap panes">
                                {{ svg('lucide-arrow-left-right', 'size-[18px]', ['aria-hidden' => 'true']) }}
                            </button>
                            <button type="button" class="rounded-full bg-white px-4 text-xs font-semibold shadow-soft transition-colors hover:text-accent-strong" @click="setRatio(50)">50:50</button>
                        </div>
                    </div>

                    <div x-ref="panes" class="flex min-h-0 flex-1 gap-3">
                        <x-shell.workspace-pane side="left" letter="A"
                            x-bind:style="{ width: splitView ? `calc((100% - 32px) * ${ratio / 100})` : '100%' }" />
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
