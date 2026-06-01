<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'slug',
        'description',
        'series_counter',
        'is_active',
    ];

    protected $casts = [
        'series_counter' => 'integer',
        'is_active' => 'boolean',
    ];

    public function parts(): HasMany
    {
        return $this->hasMany(Part::class);
    }

    public function subcategories(): HasMany
    {
        return $this->hasMany(Subcategory::class);
    }

    /**
     * Display label in "CODE - Name" format (e.g. "EM - Electronic-Electrical Modules").
     * Avoids duplicate prefix when name already contains "CODE - ".
     */
    public function getDisplayNameAttribute(): string
    {
        $name = trim($this->name ?? '');
        if ($name === '') {
            return 'Uncategorized';
        }
        if (!$this->code) {
            return $name;
        }
        $prefix = $this->code . ' - ';
        while (str_starts_with($name, $prefix)) {
            $name = trim(substr($name, strlen($prefix)));
        }
        return $prefix . $name;
    }
}

