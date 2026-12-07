@props(['options'])
<select {{ $attributes->class('w-full rounded-xl border border-line bg-white px-3 py-2 text-xs') }}>
    @foreach ($options as $value => $label)
        <option value="{{ array_is_list($options) ? $label : $value }}">{{ $label }}</option>
    @endforeach
</select>
