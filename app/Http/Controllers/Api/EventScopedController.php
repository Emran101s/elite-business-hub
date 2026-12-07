<?php

namespace App\Http\Controllers\Api;

use App\Models\Event;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;

/** Records that belong to an event disappear from view when the event is deleted. */
abstract class EventScopedController extends ResourceController
{
    protected function query(): Builder
    {
        return $this->model::query()->whereIn('event_id', Event::query()->select('id'));
    }

    /** @return array<int, mixed> */
    protected function eventRule(): array
    {
        return ['required', 'integer', Rule::exists('events', 'id')->withoutTrashed()];
    }
}
