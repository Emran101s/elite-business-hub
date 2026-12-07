<?php

namespace App\Http\Controllers\Api;

use App\Models\Client;
use App\Models\ClientActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class ClientController extends ResourceController
{
    protected string $model = Client::class;

    protected array $bulkFields = ['status'];

    protected function query(): Builder
    {
        return Client::query()->with('contacts')->withCount('events');
    }

    protected function rules(?Model $record): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'industry' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(Client::STATUSES)],
        ];
    }

    protected function present(Model $record): array
    {
        $primary = $record->contacts->firstWhere('is_primary', true) ?? $record->contacts->first();

        return [
            ...$record->only(['id', 'name', 'industry', 'status']),
            'contact' => $primary?->name ?? '',
            'projects' => (int) ($record->events_count ?? 0),
        ];
    }

    protected function persist(Model $record, array $data): void
    {
        $previous = $record->exists ? $record->status : null;

        parent::persist($record, $data);

        if ($previous !== null && $previous !== $record->status) {
            ClientActivity::create([
                'client_id' => $record->id,
                'author_id' => auth()->id(),
                'type' => 'Status change',
                'body' => "Status changed from {$previous} to {$record->status}.",
                'occurred_at' => now(),
            ]);
        }
    }
}
