<?php

namespace App\Http\Controllers\Api;

use App\Models\Event;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class EventController extends ResourceController
{
    protected string $model = Event::class;

    protected function rules(?Model $record): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'client_id' => ['nullable', 'integer', Rule::exists('clients', 'id')->withoutTrashed()],
            'venue' => ['nullable', 'string', 'max:255'],
            'starts_on' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:1000-01-01'],
            'ends_on' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:1000-01-01', 'after_or_equal:starts_on'],
            'status' => ['required', Rule::in(Event::STATUSES)],
        ];
    }

    protected function attributeNames(): array
    {
        return ['starts_on' => 'start date', 'ends_on' => 'end date', 'client_id' => 'client'];
    }

    protected function present(Model $record): array
    {
        return [
            ...$record->only(['id', 'name', 'client_id', 'venue', 'status']),
            'starts_on' => $record->starts_on?->format('Y-m-d'),
            'ends_on' => $record->ends_on?->format('Y-m-d'),
        ];
    }
}
