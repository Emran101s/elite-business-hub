<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Written only through its document, which is what gets audited. */
class DocumentLine extends Model
{
    public $timestamps = false;

    protected $fillable = ['position', 'description', 'quantity', 'rate_fils', 'taxes'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['quantity' => 'integer', 'rate_fils' => 'integer', 'taxes' => 'array'];
    }
}
