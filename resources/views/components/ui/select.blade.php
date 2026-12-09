@props(['options'])
<select {{ $attributes->class('control') }}>
    @foreach ($options as $value => $label)
        <option value="{{ array_is_list($options) ? $label : $value }}">{{ $label }}</option>
    @endforeach
</select>
