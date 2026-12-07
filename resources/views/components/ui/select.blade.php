@props(['options'])
<select {{ $attributes->class('w-full rounded-xl border border-line bg-white px-3 py-2 text-xs') }}>
    @foreach ($options as $option)
        <option value="{{ $option }}">{{ $option }}</option>
    @endforeach
</select>
