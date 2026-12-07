<?php

namespace App\Models;

use App\Models\Concerns\Audited;
use App\Support\DocumentTotals;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use Audited, SoftDeletes;

    /** @var array<string, array{label: string, prefix: string, done: string}> */
    public const TYPES = [
        'invoice' => ['label' => 'Invoice', 'prefix' => 'INV', 'done' => 'Paid'],
        'sales_order' => ['label' => 'Sales order', 'prefix' => 'SO', 'done' => 'Fulfilled'],
    ];

    protected $fillable = ['type', 'number', 'client_id', 'event_id', 'status', 'issued_on', 'due_on', 'terms', 'client_snapshot'];

    /** @return list<string> */
    public static function statuses(string $type): array
    {
        return ['Draft', 'Issued', self::TYPES[$type]['done'], 'Cancelled'];
    }

    /** @return list<string> Statuses this document may move to from where it is. */
    public static function nextStatuses(string $type, string $status): array
    {
        return match ($status) {
            'Draft' => ['Issued', 'Cancelled'],
            'Issued' => [self::TYPES[$type]['done'], 'Cancelled'],
            default => [],
        };
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'client_id' => 'integer',
            'event_id' => 'integer',
            'issued_on' => 'date:Y-m-d',
            'due_on' => 'date:Y-m-d',
            'client_snapshot' => 'array',
        ];
    }

    /** @return HasMany<DocumentLine, $this> */
    public function lines(): HasMany
    {
        return $this->hasMany(DocumentLine::class)->orderBy('position');
    }

    /** @return BelongsTo<Client, $this> */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class)->withTrashed();
    }

    /** @return array{name: string, industry: ?string, contact: ?string, email: ?string, phone: ?string} */
    public function currentClientDetails(): array
    {
        $contact = $this->client->contacts()->orderByDesc('is_primary')->orderBy('id')->first();

        return [
            'name' => $this->client->name,
            'industry' => $this->client->industry,
            'contact' => $contact?->name,
            'email' => $contact?->email,
            'phone' => $contact?->phone,
        ];
    }

    /** @return array{lines: list<array<string, mixed>>, subtotal_fils: int, tax_fils: int, total_fils: int} */
    public function totals(): array
    {
        $lines = $this->lines->map(fn (DocumentLine $line): array => [
            'description' => $line->description,
            'quantity' => $line->quantity,
            'rate_fils' => $line->rate_fils,
            'taxes' => $line->taxes,
            ...DocumentTotals::line($line->quantity, $line->rate_fils, $line->taxes),
        ])->all();

        return [
            'lines' => $lines,
            'subtotal_fils' => array_sum(array_column($lines, 'amount_fils')),
            'tax_fils' => array_sum(array_column($lines, 'tax_fils')),
            'total_fils' => array_sum(array_column($lines, 'total_fils')),
        ];
    }
}
