@props(['label', 'for', 'error' => null, 'hideLabel' => false])
<div {{ $attributes->class('min-w-0') }}>
    <label for="{{ $for }}" @class(['mb-1.5 block text-[11px] font-semibold tracking-wide text-slate-600', 'sr-only' => $hideLabel])>{{ $label }}</label>
    {{ $slot }}
    @if ($error)
        {{-- $error names the Alpine property that holds the message. --}}
        <p id="{{ $for }}-error" class="mt-1.5 text-[11px] font-medium text-rose-700" role="alert" x-show="{{ $error }}" x-text="{{ $error }}"></p>
    @endif
</div>
