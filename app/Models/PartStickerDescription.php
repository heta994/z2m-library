<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartStickerDescription extends Model
{
    protected $fillable = ['part_id', 'description'];

    public function part(): BelongsTo
    {
        return $this->belongsTo(Part::class);
    }
}
