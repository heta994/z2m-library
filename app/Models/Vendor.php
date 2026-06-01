<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vendor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'brand_name',
        'website',
        'contact_email',
        'contact_phone',
        'city',
        'country',
        'metadata',
        'is_verified',
        'is_active',
    ];

    protected $casts = [
        'metadata' => 'array',
        'is_verified' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function partVendors(): HasMany
    {
        return $this->hasMany(PartVendor::class);
    }

    public function user()
    {
        return $this->hasOne(User::class);
    }
}

