@props(['label', 'for', 'error' => null, 'hideLabel' => false])
<div {{ $attributes->class('min-w-0') }}>
    <label for="{{ $for }}" @class(['mb-1 block text-xs font-semibold', 'sr-only' => $hideLabel])>{{ $label }}</label>
    {{ $slot }}
    @if ($error)
        {{-- $error names the Alpine property that holds the message. --}}
        <p id="{{ $for }}-error" class="mt-1 text-xs text-rose-700" role="alert" x-show="{{ $error }}" x-text="{{ $error }}"></p>
    @endif
</div>
