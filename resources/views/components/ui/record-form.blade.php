@props(['id', 'fields', 'canWrite' => true, 'submitLabel' => 'Save'])
{{--
    Edits `draft` and shows `errors`. Field: name, label, type (text, email, password, number, date,
    time, select, lookup, textarea, checkbox). select takes options; lookup takes source and labelKey.
--}}
<form {{ $attributes->class('space-y-3') }} @submit.prevent="save()" novalidate>
    <fieldset class="grid grid-cols-2 gap-3" @disabled(! $canWrite)>
        @foreach ($fields as $field)
            @php
                $name = $field['name'];
                $inputId = "$id-$name";
                $type = $field['type'] ?? 'text';
                $span = ($field['half'] ?? false) ? 'col-span-1' : 'col-span-2';
            @endphp
            @if ($type === 'checkbox')
                <label class="{{ $span }} flex items-center gap-2 text-xs font-semibold">
                    <input id="{{ $inputId }}" type="checkbox" class="accent-accent" x-model="draft.{{ $name }}">
                    {{ $field['label'] }}
                </label>
            @else
                <x-ui.field :label="$field['label']" :for="$inputId" :error="'errors.'.$name" :class="$span">
                    @if ($type === 'select')
                        <x-ui.select :id="$inputId" :options="$field['options']" x-model="draft.{{ $name }}" />
                    @elseif ($type === 'lookup')
                        <select id="{{ $inputId }}" class="w-full rounded-xl border border-line bg-white px-3 py-2 text-xs"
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
                                    :autocomplete="$type === 'password' ? 'new-password' : 'off'" />
                    @endif
                </x-ui.field>
            @endif
        @endforeach
    </fieldset>

    <p class="text-xs text-rose-700" role="alert" x-show="notice" x-text="notice"></p>
    <p class="text-xs text-emerald-800" role="status" x-show="saved">Saved.</p>

    @if ($canWrite)
        <div class="flex flex-wrap gap-2">
            <x-ui.button type="submit" variant="primary" x-bind:disabled="busy">{{ $submitLabel }}</x-ui.button>
            {{ $slot }}
        </div>
    @else
        <p class="text-xs text-slate-500">Your role can view this record but not change it.</p>
    @endif
</form>
