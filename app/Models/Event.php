<?php

namespace App\Models;

use App\Models\Concerns\Audited;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use Audited, SoftDeletes;

    public const STATUSES = ['Planned', 'Confirmed', 'Completed', 'Cancelled'];

    protected $fillable = ['client_id', 'name', 'venue', 'starts_on', 'ends_on', 'status'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['starts_on' => 'date:Y-m-d', 'ends_on' => 'date:Y-m-d', 'client_id' => 'integer'];
    }
}
