<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'part_id',
        'uploaded_by',
        'type',
        'disk',
        'path',
        'original_name',
        'mime_type',
        'size',
        'source_url',
    ];

    public function part(): BelongsTo
    {
        return $this->belongsTo(Part::class);
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}

