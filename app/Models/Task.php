<?php

namespace App\Models;

use App\Models\Concerns\Audited;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use Audited, SoftDeletes;

    public const STATUSES = ['To do', 'In progress', 'Review', 'Done'];

    public const PRIORITIES = ['Low', 'Medium', 'High'];

    protected $fillable = ['event_id', 'owner_id', 'depends_on_id', 'title', 'workstream', 'tags', 'status', 'priority', 'start_on', 'due_on', 'is_milestone'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'event_id' => 'integer', 'owner_id' => 'integer', 'depends_on_id' => 'integer',
            'start_on' => 'date:Y-m-d', 'due_on' => 'date:Y-m-d', 'is_milestone' => 'boolean',
        ];
    }
}
