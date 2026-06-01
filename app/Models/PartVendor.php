<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartVendor extends Model
{
    use HasFactory;

    protected $fillable = [
        'part_id',
        'vendor_id',
        'vendor_company_name',
        'submitted_by',
        'approved_by',
        'vendor_sku',
        'vendor_part_number',
        'product_url',
        'price',
        'currency',
        'status',
        'notes',
        'submitted_at',
        'approved_at',
        're_approved_at',
        're_approved_by',
        're_rejected_at',
        're_rejected_by',
        're_rejection_reason',
        'moq',
        'stock',
        'condition',
        'lead_time',
        'region',
        'warranty',
        'remarks',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
        're_approved_at' => 'datetime',
        're_rejected_at' => 'datetime',
    ];

    public function part(): BelongsTo
    {
        return $this->belongsTo(Part::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function submittedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function reApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 're_approved_by');
    }

    public function reRejector(): BelongsTo
    {
        return $this->belongsTo(User::class, 're_rejected_by');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }
}

