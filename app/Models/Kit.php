<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Kit extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'status',
        'created_by',
        'approved_by',
        'submitted_at',
        'approved_at',
        'rejected_at',
        'rejection_reason',
        'published_at',
        're_approved_at',
        're_approved_by',
        're_rejected_at',
        're_rejected_by',
        're_rejection_reason',
    ];

    protected $casts = [
        'submitted_at'  => 'datetime',
        'approved_at'   => 'datetime',
        'rejected_at'   => 'datetime',
        'published_at'  => 'datetime',
        're_approved_at' => 'datetime',
        're_rejected_at' => 'datetime',
        'deleted_at'    => 'datetime',
    ];

    // ─── Relations ────────────────────────────────────────────────────────────

    public function parts(): BelongsToMany
    {
        return $this->belongsToMany(Part::class, 'kit_parts')
                    ->withPivot('sort_order', 'quantity')
                    ->orderBy('kit_parts.sort_order');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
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

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Kit $kit) {
            if (empty($kit->slug)) {
                $kit->slug = static::generateUniqueSlug($kit->name);
            }
        });
    }

    public static function generateUniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i    = 1;
        while (static::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }
}
