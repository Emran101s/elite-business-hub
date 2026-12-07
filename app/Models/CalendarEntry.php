<?php

namespace App\Models;

use App\Models\Concerns\Audited;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CalendarEntry extends Model
{
    use Audited, SoftDeletes;

    public const CATEGORIES = ['Production', 'Logistics', 'Approvals', 'Meetings'];

    protected $fillable = ['event_id', 'title', 'category', 'date', 'starts_at', 'ends_at', 'notes'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['event_id' => 'integer', 'date' => 'date:Y-m-d'];
    }
}
