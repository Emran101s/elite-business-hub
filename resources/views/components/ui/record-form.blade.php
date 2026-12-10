@props(['id', 'fields', 'canWrite' => true, 'submitLabel' => 'Save'])
{{--
    Edits `draft` and shows `errors`. Field: name, label, type (text, email, password, number, date,
    time, select, lookup, textarea, checkbox). select takes options; lookup takes source and labelKey;
    date takes min, an Alpine expression for the earliest date allowed (such as another field).
--}}
@php
    // Fields that show their own error message; a checkbox has no place for one.
    $withInlineError = collect($fields)->reject(fn ($field) => ($field['type'] ?? 'text') === 'checkbox')->pluck('name')->values()->all();
@endphp
<form {{ $attributes->class('space-y-4') }} @submit.prevent="save()" novalidate>
    <fieldset class="grid grid-cols-2 gap-4" @disabled(! $canWrite)>
        @foreach ($fields as $field)
            @php
                $name = $field['name'];
                $inputId = "$id-$name";
                $type = $field['type'] ?? 'text';
                $span = ($field['half'] ?? false) ? 'col-span-1' : 'col-span-2';
            @endphp
            @if ($type === 'checkbox')
                <label class="{{ $span }} flex items-center gap-2.5 rounded-xl border border-line bg-white px-3.5 py-2.5 text-xs font-semibold">
                    <input id="{{ $inputId }}" type="checkbox" class="size-4 rounded accent-accent" x-model="draft.{{ $name }}">
                    {{ $field['label'] }}
                </label>
            @else
                <x-ui.field :label="$field['label']" :for="$inputId" :error="'errors.'.$name" :class="$span">
                    @if ($type === 'select')
                        <x-ui.select :id="$inputId" :options="$field['options']" x-model="draft.{{ $name }}" />
                    @elseif ($type === 'lookup')
                        <select id="{{ $inputId }}" class="control"
                                @change="draft.{{ $name }} = Number($event.target.value) || null">
                            <option value="" :selected="!draft.{{ $name }}">None</option>
                            <template x-for="option in $store.data.rows('{{ $field['source'] }}')" :key="option.id">
                                <option :value="option.id" :selected="option.id === draft.{{ $name }}" x-text="option.{{ $field['labelKey'] ?? 'name' }}"></option>
                            </template>
                        </select>
                    @elseif ($type === 'textarea')
                        <x-ui.textarea :id="$inputId" x-model="draft.{{ $name }}" />
                    @else
                        <x-ui.input :id="$inputId" :type="$type" x-model="draft.{{ $name }}" x-bind:aria-invalid="!!errors.{{ $name }}"
                                    :x-bind:min="$field['min'] ?? null" :autocomplete="$type === 'password' ? 'new-password' : 'off'" />
                    @endif
                </x-ui.field>
            @endif
        @endforeach
    </fieldset>

    {{-- A field's own message shows under that field, so the banner is only for what shows nowhere else: errors about no field, or one this form does not show. --}}
    <p class="rounded-2xl bg-rose-50 px-4 py-3 text-xs font-medium text-rose-700" role="alert"
       x-show="notice && !{{ Js::from($withInlineError) }}.some((name) => errors[name] === notice)" x-text="notice"></p>
    <p class="flex items-center gap-1.5 rounded-2xl bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700" role="status" x-show="saved" x-cloak>{{ svg('lucide-check', 'size-3.5', ['aria-hidden' => 'true']) }} Saved.</p>

    @if ($canWrite)
        <div class="flex flex-wrap items-center gap-2 border-t border-line pt-4">
            <x-ui.button type="submit" variant="primary" x-bind:disabled="busy">{{ $submitLabel }}</x-ui.button>
            {{-- Extra actions, such as delete, sit apart from Save. --}}
            @if (trim((string) $slot) !== '')
                <div class="ml-auto flex flex-wrap gap-2">{{ $slot }}</div>
            @endif
        </div>
    @else
        <p class="text-xs text-slate-500">Your role can view this record but not change it.</p>
    @endif
</form>
