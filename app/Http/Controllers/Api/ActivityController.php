<?php

namespace App\Http\Controllers\Api;

use App\Models\ClientActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

/** Timeline entries are append-only: no update or delete routes exist. */
class ActivityController extends ResourceController
{
    protected string $model = ClientActivity::class;

    protected function query(): Builder
    {
        return ClientActivity::query()->with('author');
    }

    protected function rules(?Model $record): array
    {
        return [
            'client_id' => ['required', 'integer', Rule::exists('clients', 'id')->withoutTrashed()],
            'type' => ['required', Rule::in(array_keys(config('orbit.activity_types')))],
            'body' => ['required', 'string', 'max:2000'],
        ];
    }

    protected function present(Model $record): array
    {
        return [
            ...$record->only(['id', 'client_id', 'type', 'body']),
            'author' => $record->author?->name ?? '',
            'occurred_at' => $record->occurred_at?->toIso8601String(),
        ];
    }

    protected function persist(Model $record, array $data): void
    {
        parent::persist($record, [...$data, 'author_id' => auth()->id(), 'occurred_at' => now()]);
    }
}
