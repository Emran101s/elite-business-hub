<?php

namespace App\Http\Controllers\Api;

use App\Models\Contact;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class ContactController extends ResourceController
{
    protected string $model = Contact::class;

    protected function rules(?Model $record): array
    {
        return [
            'client_id' => ['required', 'integer', Rule::exists('clients', 'id')->withoutTrashed()],
            'name' => ['required', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'is_primary' => ['boolean'],
        ];
    }

    protected function present(Model $record): array
    {
        return $record->only(['id', 'client_id', 'name', 'position', 'email', 'phone', 'is_primary']);
    }

    protected function persist(Model $record, array $data): void
    {
        parent::persist($record, $data);

        if ($record->is_primary) {
            Contact::where('client_id', $record->client_id)->whereKeyNot($record->id)->update(['is_primary' => false]);
        }
    }
}
