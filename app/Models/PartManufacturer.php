<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartManufacturer extends Model
{
    use HasFactory;

    protected $fillable = [
        'part_id',
        'manufacturer_id',
        'manufacturer_name',
        'manufacturer_part_number',
        'is_primary',
    ];

    public function part(): BelongsTo
    {
        return $this->belongsTo(Part::class);
    }

    public function manufacturer(): BelongsTo
    {
        return $this->belongsTo(Manufacturer::class);
    }
}
