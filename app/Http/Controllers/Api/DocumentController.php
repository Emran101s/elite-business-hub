<?php

namespace App\Http\Controllers\Api;

use App\Models\Document;
use App\Models\Event;
use App\Support\Money;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DocumentController extends ResourceController
{
    protected string $model = Document::class;

    protected array $bulkFields = ['status'];

    private const QUANTITY_PATTERN = '/^\d{1,6}(\.\d{1,3})?$/';

    private const TAX_RATE_PATTERN = '/^(100(\.0{1,3})?|\d{1,2}(\.\d{1,3})?)$/';

    protected function query(): Builder
    {
        return Document::query()->with(['lines', 'client']);
    }

    protected function rules(?Model $record): array
    {
        $type = $record?->type ?? request()->input('type');
        $type = is_string($type) && isset(Document::TYPES[$type]) ? $type : 'invoice';

        // A document that has left Draft keeps its client and event even if they are later removed.
        $locked = $record !== null && $record->status !== 'Draft';

        return [
            'type' => ['required', Rule::in($record ? [$record->type] : array_keys(Document::TYPES))],
            'client_id' => ['required', 'integer', ...($locked ? [] : [Rule::exists('clients', 'id')->withoutTrashed()])],
            'event_id' => ['nullable', 'integer', ...($locked ? [] : [Rule::exists('events', 'id')->withoutTrashed()])],
            'status' => ['required', Rule::in(Document::statuses($type))],
            'issued_on' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:1000-01-01'],
            'due_on' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:1000-01-01'],
            'terms' => ['nullable', 'string', 'max:2000'],
            'lines' => ['present', 'array', 'max:100'],
            'lines.*.description' => ['required', 'string', 'max:255'],
            'lines.*.quantity' => ['required', 'regex:'.self::QUANTITY_PATTERN],
            'lines.*.rate' => ['required', 'regex:'.Money::PATTERN],
            'lines.*.taxes' => ['nullable', 'array', 'max:3'],
            'lines.*.taxes.*.name' => ['required', 'string', 'max:40'],
            'lines.*.taxes.*.rate' => ['required', 'regex:'.self::TAX_RATE_PATTERN],
            'lines.*.taxes.*.compound' => ['boolean'],
        ];
    }

    protected function attributeNames(): array
    {
        return [
            'client_id' => 'client',
            'event_id' => 'event',
            'lines.*.description' => 'description',
            'lines.*.quantity' => 'quantity',
            'lines.*.rate' => 'rate',
            'lines.*.taxes.*.name' => 'tax name',
            'lines.*.taxes.*.rate' => 'tax rate',
        ];
    }

    protected function present(Model $record): array
    {
        /** @var Document $record */
        $totals = $record->totals();

        return [
            ...$record->only(['id', 'type', 'number', 'client_id', 'event_id', 'status', 'terms']),
            'issued_on' => $record->issued_on?->format('Y-m-d'),
            'due_on' => $record->due_on?->format('Y-m-d'),
            'client_name' => $record->client_snapshot['name'] ?? $record->client?->name,
            'lines' => array_map(fn (array $line): array => [
                'description' => $line['description'],
                'quantity' => Money::toDecimal($line['quantity']),
                'rate' => Money::toDecimal($line['rate_fils']),
                'taxes' => array_map(fn (array $tax): array => [
                    'name' => $tax['name'],
                    'rate' => Money::toDecimal($tax['rate']),
                    'compound' => $tax['compound'],
                ], $line['taxes']),
            ], $totals['lines']),
            'subtotal_fils' => $totals['subtotal_fils'],
            'tax_fils' => $totals['tax_fils'],
            'total_fils' => $totals['total_fils'],
        ];
    }

    protected function persist(Model $record, array $data): void
    {
        /** @var Document $record */
        $lines = $this->normalise($data['lines']);
        unset($data['lines']);

        if (! $record->exists) {
            $this->requireStatus($data['status'], ['Draft'], 'A new document starts as a draft.');
            $data['number'] = $this->nextNumber($data['type']);
        } elseif ($data['status'] !== $record->status) {
            $this->requireStatus($data['status'], Document::nextStatuses($record->type, $record->status), "A {$record->status} document cannot become {$data['status']}.");
        }

        if ($record->exists && $record->status !== 'Draft') {
            $this->refuseContentChanges($record, $data, $lines);
            $record->update(['status' => $data['status']]);

            return;
        }

        $this->checkContent($data, $lines);

        if ($data['status'] === 'Issued') {
            $data['issued_on'] ??= now()->toDateString();
        }

        $record->fill($data)->save();

        if ($record->status !== 'Draft') {
            $record->update(['client_snapshot' => $record->currentClientDetails()]);
        }

        $record->lines()->delete();
        $record->lines()->createMany($lines);
        $record->unsetRelation('lines');
    }

    protected function guardDelete(Collection $records): void
    {
        abort_if($records->contains(fn (Model $record): bool => $record->status !== 'Draft'), 422, 'Only drafts can be deleted. Cancel an issued document instead.');
    }

    /**
     * @param  list<array<string, mixed>>  $lines
     * @return list<array<string, mixed>>
     */
    private function normalise(array $lines): array
    {
        return collect($lines)->values()->map(fn (array $line, int $position): array => [
            'position' => $position,
            'description' => $line['description'],
            'quantity' => Money::toMinor($line['quantity']),
            'rate_fils' => Money::toMinor($line['rate']),
            'taxes' => collect($line['taxes'] ?? [])->values()->map(fn (array $tax): array => [
                'name' => $tax['name'],
                'rate' => Money::toMinor($tax['rate']),
                'compound' => (bool) ($tax['compound'] ?? false),
            ])->all(),
        ])->all();
    }

    /** @param list<string> $allowed */
    private function requireStatus(string $status, array $allowed, string $message): void
    {
        if (! in_array($status, $allowed, true)) {
            throw ValidationException::withMessages(['status' => $message]);
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  list<array<string, mixed>>  $lines
     */
    private function checkContent(array $data, array $lines): void
    {
        $errors = [];
        $issued = $data['issued_on'] ?? ($data['status'] === 'Issued' ? now()->toDateString() : null);

        if ($issued !== null && ($data['due_on'] ?? null) !== null && $data['due_on'] < $issued) {
            $errors['due_on'] = 'The due date cannot be before the issue date.';
        }

        if ($data['status'] === 'Issued' && $lines === []) {
            $errors['lines'] = 'Add at least one line before issuing.';
        }

        $eventClient = isset($data['event_id']) ? Event::query()->whereKey($data['event_id'])->value('client_id') : null;

        if ($eventClient !== null && (int) $eventClient !== (int) $data['client_id']) {
            $errors['event_id'] = 'That event belongs to a different client.';
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  list<array<string, mixed>>  $lines
     */
    private function refuseContentChanges(Document $record, array $data, array $lines): void
    {
        $before = $this->present($record);
        $changed = $this->normalise($before['lines']) != $lines;

        foreach (['client_id', 'event_id', 'issued_on', 'due_on', 'terms'] as $field) {
            $changed = $changed || (string) ($data[$field] ?? $before[$field]) !== (string) $before[$field];
        }

        if ($changed) {
            throw ValidationException::withMessages(['status' => 'Only drafts can be edited. Cancel this document and create a new one.']);
        }
    }

    private function nextNumber(string $type): string
    {
        $prefix = Document::TYPES[$type]['prefix'].'-'.now()->year.'-';
        $last = Document::withTrashed()->where('number', 'like', $prefix.'%')->pluck('number')
            ->map(fn (string $number): int => (int) substr($number, strlen($prefix)))
            ->max();

        return $prefix.str_pad((string) ($last + 1), 4, '0', STR_PAD_LEFT);
    }
}
