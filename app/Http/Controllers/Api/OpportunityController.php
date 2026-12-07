<?php

namespace App\Http\Controllers\Api;

use App\Models\Client;
use App\Models\Opportunity;
use App\Support\Money;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class OpportunityController extends ResourceController
{
    protected string $model = Opportunity::class;

    protected array $bulkFields = ['stage'];

    protected function query(): Builder
    {
        return Opportunity::query()->whereIn('client_id', Client::query()->select('id'));
    }

    protected function rules(?Model $record): array
    {
        return [
            'client_id' => ['required', 'integer', Rule::exists('clients', 'id')->withoutTrashed()],
            'title' => ['required', 'string', 'max:255'],
            'stage' => ['required', Rule::in(Opportunity::STAGES)],
            'amount' => ['required', 'regex:'.Money::PATTERN],
            'confidence' => ['required', 'integer', 'between:0,100'],
            'owner_id' => ['nullable', 'integer', Rule::exists('users', 'id')->withoutTrashed()],
            'next_action' => ['nullable', 'string', 'max:255'],
        ];
    }

    protected function present(Model $record): array
    {
        return [
            ...$record->only(['id', 'client_id', 'title', 'stage', 'confidence', 'owner_id', 'next_action', 'amount_fils']),
            'amount' => Money::toDecimal($record->amount_fils ?? 0),
        ];
    }

    protected function persist(Model $record, array $data): void
    {
        $data['amount_fils'] = Money::toMinor($data['amount']);
        unset($data['amount']);

        parent::persist($record, $data);
    }
}
