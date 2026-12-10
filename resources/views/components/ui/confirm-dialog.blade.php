{{--
    The one confirmation dialog, mounted once in the base layout. Modules never render their own:
    they call $store.confirm.ask({ title, message, confirmLabel, cancelLabel, tone, icon }) and await
    the answer. A native modal dialog traps focus, closes on Escape and sits above widgets and dock.
--}}
<dialog x-data="confirmHost" x-backdrop-close @close="dismissed()"
        aria-labelledby="confirm-title" aria-describedby="confirm-message"
        class="m-auto w-[calc(100%-2rem)] max-w-sm overflow-hidden rounded-card bg-white p-0 text-ink shadow-float backdrop:bg-dark/30 backdrop:backdrop-blur-sm open:motion-safe:animate-pop-in backdrop:motion-safe:animate-fade-in">
    <div class="flex flex-col items-center px-7 pt-8 text-center">
        <span class="grid size-12 place-items-center rounded-full"
              :class="question.tone === 'danger' ? 'bg-rose-50 text-rose-700' : 'bg-accent-soft text-accent-strong'" aria-hidden="true">
            {{ svg('lucide-trash-2', 'size-5', ['x-show' => "question.icon === 'trash'"]) }}
            {{ svg('lucide-lock', 'size-5', ['x-show' => "question.icon === 'lock'"]) }}
            {{ svg('lucide-triangle-alert', 'size-5', ['x-show' => "question.icon === 'alert'"]) }}
        </span>
        <h3 id="confirm-title" class="mt-4 text-base font-bold tracking-tight text-balance" x-text="question.title"></h3>
        <p id="confirm-message" class="mt-1.5 text-sm text-balance text-slate-600" x-show="question.message" x-text="question.message"></p>
    </div>
    <div class="flex gap-2 p-6 pt-6">
        {{-- Cancel holds focus, so a stray Enter never deletes anything. --}}
        <x-ui.button variant="soft" class="flex-1 !py-2.5" autofocus @click="question.cancel()" x-text="question.cancelLabel"></x-ui.button>
        <x-ui.button variant="danger" class="flex-1 !py-2.5" x-show="question.tone === 'danger'" @click="question.accept()" x-text="question.confirmLabel"></x-ui.button>
        <x-ui.button variant="primary" class="flex-1 !py-2.5" x-show="question.tone !== 'danger'" @click="question.accept()" x-text="question.confirmLabel"></x-ui.button>
    </div>
</dialog>
