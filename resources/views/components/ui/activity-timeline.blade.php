@props(['id'])
@php($types = config('orbit.activity_types'))
{{-- Works with the dataTable component: history, activity, activityError, logActivity(). --}}
<section {{ $attributes }} aria-labelledby="{{ $id }}-heading">
    <h4 id="{{ $id }}-heading" class="mb-4 text-[10px] font-semibold tracking-[0.12em] text-slate-500 uppercase">Activity timeline</h4>

    <ol class="space-y-5 border-l-2 border-accent pl-4" x-show="history.length">
        <template x-for="entry in history" :key="entry.id">
            <li class="text-xs">
                <div class="flex items-center gap-2 font-bold">
                    <span class="text-accent-strong" aria-hidden="true">
                        @foreach ($types as $type => $icon)
                            {{ svg('lucide-'.$icon, 'size-3.5', ['x-show' => 'entry.type === \''.$type.'\'']) }}
                        @endforeach
                    </span>
                    <span x-text="entry.type"></span>
                </div>
                <p class="mt-1" dir="auto" x-text="entry.text"></p>
                <p class="mt-1 text-[10px] text-slate-500"><span x-text="entry.when"></span> · <span dir="auto" x-text="entry.author"></span></p>
            </li>
        </template>
    </ol>
    <p class="rounded-xl border border-dashed border-line p-4 text-center text-xs text-slate-500" x-show="!history.length">
        No recorded activity. Add the first entry.
    </p>

    <form class="mt-4 flex flex-wrap items-start gap-2" @submit.prevent="logActivity()" novalidate>
        <x-ui.field label="Activity type" :for="$id.'-type'" hide-label class="w-36">
            <x-ui.select :id="$id.'-type'" :options="array_keys($types)" x-model="activity.type" />
        </x-ui.field>
        <x-ui.field label="Activity description" :for="$id.'-text'" error="activityError" hide-label class="flex-1">
            <x-ui.input :id="$id.'-text'" placeholder="Description" x-model="activity.text" x-bind:aria-invalid="!!activityError" />
        </x-ui.field>
        <x-ui.button type="submit" variant="dark">Log</x-ui.button>
    </form>
</section>
