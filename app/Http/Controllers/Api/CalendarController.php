<?php

namespace App\Http\Controllers\Api;

use App\Models\CalendarEntry;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class CalendarController extends EventScopedController
{
    protected string $model = CalendarEntry::class;

    protected function rules(?Model $record): array
    {
        return [
            'event_id' => $this->eventRule(),
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(CalendarEntry::CATEGORIES)],
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:1000-01-01'],
            'starts_at' => ['nullable', 'date_format:H:i'],
            'ends_at' => ['nullable', 'date_format:H:i', 'after:starts_at'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    protected function present(Model $record): array
    {
        return [
            ...$record->only(['id', 'event_id', 'title', 'category', 'starts_at', 'ends_at', 'notes']),
            'date' => $record->date?->format('Y-m-d'),
        ];
    }
}
