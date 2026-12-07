<?php

namespace App\Models;

use App\Models\Concerns\Audited;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Opportunity extends Model
{
    use Audited, SoftDeletes;

    public const STAGES = ['Qualified', 'Proposal', 'Negotiation', 'Won'];

    protected $fillable = ['client_id', 'owner_id', 'title', 'stage', 'amount_fils', 'confidence', 'next_action'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['client_id' => 'integer', 'owner_id' => 'integer', 'amount_fils' => 'integer', 'confidence' => 'integer'];
    }
}
