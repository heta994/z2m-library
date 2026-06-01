<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorPartDismissal extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'vendor_part_id',
        'dismissal_type',
        'dismissed_at',
    ];

    protected $casts = [
        'dismissed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vendorPart(): BelongsTo
    {
        return $this->belongsTo(PartVendor::class, 'vendor_part_id');
    }
}
