<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartApplicationResource extends Model
{
    use HasFactory;

    protected $fillable = [
        'part_id',
        'description',
        'url',
        'sort_order',
    ];

    public function part(): BelongsTo
    {
        return $this->belongsTo(Part::class);
    }
}
