<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class Part extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'part_number',
        'sku',
        'name',
        'subtitle',
        'slug',
        'description',
        'category_id',
        'manufacturer_id',
        'status',
        'image_path',
        'source_link',
        'application_note_source',
        'datasheet_source',
        'application_note',
        'specification',
        'keywords',
        'submitted_at',
        'approved_at',
        'approved_by',
        'rejected_at',
        'rejection_reason',
        'published_at',
        'created_by',
        're_approved_at',
        're_approved_by',
        're_rejected_at',
        're_rejected_by',
        're_rejection_reason',
        'serial_id',
        'subcategory_id',
        'suggestion_id',
        'source_feedback_id',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'published_at' => 'datetime',
        'deleted_at' => 'datetime',
        're_approved_at' => 'datetime',
        're_rejected_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function manufacturer(): BelongsTo
    {
        return $this->belongsTo(Manufacturer::class);
    }

    public function partVendors(): HasMany
    {
        return $this->hasMany(PartVendor::class);
    }

    public function partImages(): HasMany
    {
        return $this->hasMany(PartImage::class)->orderBy('sort_order');
    }

    public function partFiles(): HasMany
    {
        return $this->hasMany(PartFile::class);
    }

    public function partManufacturers(): HasMany
    {
        return $this->hasMany(PartManufacturer::class);
    }

    public function partApplicationResources(): HasMany
    {
        return $this->hasMany(PartApplicationResource::class)->orderBy('sort_order');
    }

    public function partProjectCodes(): HasMany
    {
        return $this->hasMany(PartProjectCode::class)->orderBy('sort_order');
    }

    public function partDatasheets(): HasMany
    {
        return $this->hasMany(PartDatasheet::class)->orderBy('sort_order');
    }

    public function partFeedback(): HasMany
    {
        return $this->hasMany(PartFeedback::class)->latest();
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'part_tag');
    }

    public function kits(): BelongsToMany
    {
        return $this->belongsToMany(Kit::class, 'kit_parts')
            ->withPivot('sort_order', 'quantity')
            ->orderBy('kit_parts.sort_order');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function suggestion(): BelongsTo
    {
        return $this->belongsTo(Suggestion::class);
    }

    public function sourceFeedback(): BelongsTo
    {
        return $this->belongsTo(PartFeedback::class, 'source_feedback_id');
    }

    public function reApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 're_approved_by');
    }

    public function reRejector(): BelongsTo
    {
        return $this->belongsTo(User::class, 're_rejected_by');
    }

    public function dismissals(): HasMany
    {
        return $this->hasMany(PartDismissal::class);
    }

    public function stickerDescription(): HasOne
    {
        return $this->hasOne(PartStickerDescription::class);
    }

    public function scopePublished($query)
    {
        return $query->where($this->getTable() . '.status', 'published');
    }

    /**
     * Top reviewers = users with the most approved (published) parts.
     * Returns user IDs in order (rank 1 first). Used for UI rank/colors, not role/permission.
     *
     * @param int $limit Top N (default 5)
     * @return \Illuminate\Support\Collection<int, int> User IDs ordered by rank
     */
    public static function topContributorCounts(int $limit = 5)
    {
        // 1. Get user IDs from approved suggestions
        $suggestionUserIds = static::query()
            ->published()
            ->whereNotNull('suggestion_id')
            ->join('suggestions', 'parts.suggestion_id', '=', 'suggestions.id')
            ->whereNotNull('suggestions.user_id')
            ->pluck('suggestions.user_id');

        // 2. Get user IDs from approved feedback
        $feedbackUserIds = static::query()
            ->published()
            ->whereNotNull('source_feedback_id')
            ->join('part_feedback', 'parts.source_feedback_id', '=', 'part_feedback.id')
            ->whereNotNull('part_feedback.user_id')
            ->pluck('part_feedback.user_id');

        // 3. Combine and count
        $combined = $suggestionUserIds->concat($feedbackUserIds);
        
        // 4. Return Top N user IDs with counts
        return $combined->countBy()->sortDesc()->take($limit);
    }

    public static function topContributorUserIds(int $limit = 5)
    {
        return static::topContributorCounts($limit)->keys();
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'part_number';
    }
    
    /**
     * Retrieve the model for route model binding.
     * Include soft deleted models so we can show a proper deleted message.
     */
    public function resolveRouteBinding($value, $field = null)
    {
        // Try to find by ID first if value is numeric (including soft deleted)
        if (is_numeric($value)) {
            $part = $this->withTrashed()->where('id', $value)->first();
            if ($part) {
                return $part;
            }
        }

        // Try exact part_number (including soft deleted)
        $part = $this->withTrashed()->where('part_number', $value)->first();
        if ($part) {
            return $part;
        }

        // Try part_number with trailing single-letter suffix stripped (e.g. EMX-001-A -> EMX-001)
        if (preg_match('/^(.+)-[A-Za-z]$/', $value, $m)) {
            $part = $this->withTrashed()->where('part_number', $m[1])->first();
            if ($part) {
                return $part;
            }
        }

        // Try by serial_id if value looks like "123A" (id + letter)
        if (preg_match('/^(\d+)[A-Za-z]?$/i', $value)) {
            $part = $this->withTrashed()->where('serial_id', $value)->first();
            if ($part) {
                return $part;
            }
        }

        return null;
    }
    
    /**
     * Unified image resolver - single source of truth for all image sources
     * Priority: partImages > source_link > filesystem match by part_number
     * 
     * @return string|null Image URL or null if no image found
     */
    public function resolveImageUrl(): ?string
    {
        // Priority 1: Check partImages (uploaded images from frontend)
        if ($this->partImages && $this->partImages->count() > 0) {
            $firstImage = $this->partImages->first();
            $url = $firstImage->image_url ?? null;
            if ($url && $this->isValidImageUrl($url)) {
                return $url;
            }
        }
        
        // Priority 2: Check image_path (Mapped legacy images - Database Source of Truth)
        if ($this->image_path && trim($this->image_path) !== '') {
            $url = $this->resolvePathToUrl($this->image_path);
            if ($url) {
                return $url;
            }
        }
        
        // Priority 3: Check source_link (legacy entries / external URLs)
        if ($this->source_link && trim($this->source_link) !== '') {
            $url = $this->resolveSourceLinkImage();
            if ($url && $this->isValidImageUrl($url)) {
                return $url;
            }
        }

        // Priority 4: Filesystem Scan (parts/{part_number}.jpg or parts/images/{part_number}.jpg)
        // This handles legacy images stored by part# that are not explicitly linked in DB
        $filesystemUrl = $this->resolveFilesystemImage();
        if ($filesystemUrl) {
             return $filesystemUrl;
        }
        
        return null;
    }

    /**
     * First image path relative to the public disk, or null (skips external-only assets).
     */
    protected function resolveLocalPublicImageRelativePathForPdf(): ?string
    {
        $disk = Storage::disk('public');

        if ($this->partImages && $this->partImages->count() > 0) {
            foreach ($this->partImages as $img) {
                if (empty($img->path)) {
                    continue;
                }
                $cleanPath = trim($img->path, '/');
                if (str_starts_with($cleanPath, 'storage/')) {
                    $cleanPath = substr($cleanPath, 8);
                }
                if ($disk->exists($cleanPath)) {
                    return $cleanPath;
                }
            }
        }

        if ($this->image_path && trim($this->image_path) !== '') {
            $cleanPath = ltrim($this->image_path, '/');
            if (str_starts_with($cleanPath, 'storage/')) {
                $cleanPath = substr($cleanPath, 8);
            }
            if ($disk->exists($cleanPath)) {
                return $cleanPath;
            }
        }

        if ($this->source_link && trim($this->source_link) !== '') {
            $sl = trim($this->source_link);
            if (! filter_var($sl, FILTER_VALIDATE_URL)) {
                $cleanPath = ltrim($sl, '/');
                if (str_starts_with($cleanPath, 'storage/')) {
                    $cleanPath = substr($cleanPath, 8);
                }
                if ($disk->exists($cleanPath)) {
                    return $cleanPath;
                }
            }
        }

        if ($this->part_number) {
            $partNumber = $this->part_number;
            $extensions = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'JPG', 'JPEG', 'PNG', 'WEBP', 'GIF'];
            foreach ($extensions as $ext) {
                foreach ([
                    $partNumber . '.' . $ext,
                    'parts/' . $partNumber . '.' . $ext,
                    'parts/images/' . $partNumber . '.' . $ext,
                ] as $rel) {
                    if ($disk->exists($rel)) {
                        return $rel;
                    }
                }
                if (preg_match('/^(.+?)-(\d+)$/', $partNumber, $matches)) {
                    $paddedPartNumber = $matches[1] . '-' . str_pad($matches[2], 5, '0', STR_PAD_LEFT);
                    foreach ([
                        $paddedPartNumber . '.' . $ext,
                        'parts/' . $paddedPartNumber . '.' . $ext,
                    ] as $rel) {
                        if ($disk->exists($rel)) {
                            return $rel;
                        }
                    }
                }
            }
            $lowerPartNumber = strtolower($partNumber);
            if ($lowerPartNumber !== $partNumber) {
                foreach ($extensions as $ext) {
                    $rel = 'parts/' . $lowerPartNumber . '.' . $ext;
                    if ($disk->exists($rel)) {
                        return $rel;
                    }
                }
            }
        }

        return null;
    }

    /**
     * Data URI for PDF export so Dompdf does not fetch remote URLs.
     */
    public function resolvePdfExportImageDataUri(): ?string
    {
        $relative = $this->resolveLocalPublicImageRelativePathForPdf();
        if (! $relative) {
            return null;
        }

        $disk = Storage::disk('public');
        if (! $disk->exists($relative)) {
            return null;
        }

        $fullPath = $disk->path($relative);
        if (! is_readable($fullPath)) {
            return null;
        }

        $size = filesize($fullPath);
        if ($size === false || $size > 1_500_000) {
            return null;
        }

        $mime = mime_content_type($fullPath);
        if (! $mime || strpos($mime, 'image/') !== 0) {
            return null;
        }

        $data = @file_get_contents($fullPath);
        if ($data === false) {
            return null;
        }

        return 'data:' . $mime . ';base64,' . base64_encode($data);
    }
    
    /**
     * Validate if an image URL is usable
     */
    protected function isValidImageUrl($url): bool
    {
        return $url && trim($url) !== '' && !in_array(strtolower(trim($url)), ['null', 'undefined']);
    }

    /**
     * Convert a relative storage path (e.g. 'parts/image.jpg') to a full asset URL
     */
    protected function resolvePathToUrl(string $path): ?string
    {
        $path = ltrim($path, '/');
        
        // Ensure it has storage/ prefix for public access if it doesn't have it
        $publicPath = (strpos($path, 'storage/') === 0) ? $path : 'storage/' . $path;
        
        if (!app()->runningInConsole() && request()) {
            return request()->getScheme() . '://' . request()->getHttpHost() . '/' . $publicPath;
        }
        
        return asset($publicPath);
    }
    
    /**
     * Resolve image from source_link (legacy DB images)
     * 
     * @return string|null
     */
    protected function resolveSourceLinkImage(): ?string
    {
        $sourceLink = trim($this->source_link);
        
        // If it's a full URL (external), use it as-is
        if (filter_var($sourceLink, FILTER_VALIDATE_URL)) {
            // Check if it's a localhost URL - convert to proper asset URL using current request host
            // This fixes the issue where URL is stored as localhost but accessed via 127.0.0.1
            if (strpos($sourceLink, 'localhost') !== false || strpos($sourceLink, '127.0.0.1') !== false) {
                // Extract the path from the URL
                $path = parse_url($sourceLink, PHP_URL_PATH);
                // Remove leading slash
                $path = ltrim($path, '/');
                
                // Always use current request host to match the actual access URL
                if (!app()->runningInConsole() && request()) {
                    $scheme = request()->getScheme();
                    $host = request()->getHttpHost();
                    return $scheme . '://' . $host . '/' . $path;
                }
                return asset($path);
            }
            // External URL - use as-is
            return $sourceLink;
        }
        
        // If it's a relative path, convert to asset URL
        if (strpos($sourceLink, 'storage/') === 0 || strpos($sourceLink, '/storage/') === 0) {
            $path = ltrim($sourceLink, '/');
            $url = '';
            if (!app()->runningInConsole() && request()) {
                $scheme = request()->getScheme();
                $host = request()->getHttpHost();
                $url = $scheme . '://' . $host . '/' . $path;
            } else {
                $url = asset($path);
            }
            // Add cache busting for local storage files
            return $this->addCacheBusterToUrl($url, $path);
        }
        
        // If it starts with parts/, assume it's a storage path
        if (strpos($sourceLink, 'parts/') === 0) {
            $path = 'storage/' . $sourceLink;
            $url = '';
            if (!app()->runningInConsole() && request()) {
                $scheme = request()->getScheme();
                $host = request()->getHttpHost();
                $url = $scheme . '://' . $host . '/' . $path;
            } else {
                $url = asset($path);
            }
            // Add cache busting for local storage files
            return $this->addCacheBusterToUrl($url, $path);
        }
        
        return null;
    }
    
    /**
     * Resolve image from filesystem by matching part_number
     * Checks storage/parts/{part_number}.{ext} using the public disk
     * Handles case-sensitive extensions (jpg vs JPG)
     * 
     * @return string|null
     */
    protected function resolveFilesystemImage(): ?string
    {
        if (!$this->part_number) {
            return null;
        }
        
        $partNumber = $this->part_number;
        $disk = Storage::disk('public');
        
        // Define common image extensions - include uppercase for Linux compatibility
        $extensions = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'JPG', 'JPEG', 'PNG', 'WEBP', 'GIF'];
        
        // Helper to check path and return URL with cache buster
        $checkPath = function($relativePath) use ($disk) {
            if ($disk->exists($relativePath)) {
                $url = $disk->url($relativePath);
                
                // Add cache busting using file modification time if possible
                try {
                    $fullPath = $disk->path($relativePath);
                    if (file_exists($fullPath)) {
                        $cacheBuster = filemtime($fullPath);
                        $separator = (strpos($url, '?') !== false) ? '&' : '?';
                        return $url . $separator . 'v=' . $cacheBuster;
                    }
                } catch (\Exception $e) {
                    // Fallback to plain URL if path/mtime fails
                }
                
                return $url;
            }
            return null;
        };
        
        // Check for exact match in various locations
        foreach ($extensions as $ext) {
            // Priority 1: Check in storage root (Legacy location)
            if ($url = $checkPath($partNumber . '.' . $ext)) {
                return $url;
            }
            // Priority 2: Check in parts/ root
            if ($url = $checkPath('parts/' . $partNumber . '.' . $ext)) {
                return $url;
            }
            // Priority 3: Check in parts/images/ subdirectory
            if ($url = $checkPath('parts/images/' . $partNumber . '.' . $ext)) {
                return $url;
            }
            
            // Priority 4: Smart Legacy Match (e.g. EMX-001 -> EMX-00001)
            // If part number has a dash followed by a number, try padding that number with zeros to 5 digits
            if (preg_match('/^(.+?)-(\d+)$/', $partNumber, $matches)) {
                $prefix = $matches[1];
                $num = $matches[2];
                $paddedNum = str_pad($num, 5, '0', STR_PAD_LEFT);
                $paddedPartNumber = $prefix . '-' . $paddedNum;
                
                if ($url = $checkPath($paddedPartNumber . '.' . $ext)) {
                    return $url;
                }
                if ($url = $checkPath('parts/' . $paddedPartNumber . '.' . $ext)) {
                    return $url;
                }
            }
        }
        
        // Fallback: Check for lowercase part number filename (case-insensitive fallback)
        $lowerPartNumber = strtolower($partNumber);
        if ($lowerPartNumber !== $partNumber) {
            foreach ($extensions as $ext) {
                $filename = $lowerPartNumber . '.' . $ext;
                $relativePath = 'parts/' . $filename;
                
                if ($disk->exists($relativePath)) {
                    return $disk->url($relativePath);
                }
            }
        }
        
        return null;
    }
    
    /**
     * Get the primary image URL for this part
     * Uses unified resolver for all image sources
     * 
     * @return string|null
     */
    public function getPrimaryImageUrlAttribute()
    {
        return $this->resolveImageUrl();
    }
    
    /**
     * Add cache buster parameter to local storage URLs
     * Uses file modification time if file exists, otherwise uses model updated_at timestamp
     * 
     * @param string $url The URL to add cache busting to
     * @param string $path The storage path (relative to storage/app/public)
     * @return string URL with cache buster parameter
     */
    protected function addCacheBusterToUrl(string $url, string $path): string
    {
        // Remove 'storage/' prefix from path if present
        $storagePath = ltrim($path, '/');
        if (strpos($storagePath, 'storage/') === 0) {
            $storagePath = substr($storagePath, 8);
        }
        
        // Check if file exists and get modification time
        $fullPath = storage_path('app/public/' . $storagePath);
        $cacheBuster = time(); // Default fallback
        
        if (file_exists($fullPath) && is_file($fullPath)) {
            // Use file modification time - changes when file is replaced
            $cacheBuster = filemtime($fullPath);
        } elseif ($this->updated_at) {
            // Fallback to model updated_at timestamp
            $cacheBuster = $this->updated_at->timestamp;
        }
        
        // Add cache buster parameter
        $separator = (strpos($url, '?') !== false) ? '&' : '?';
        return $url . $separator . 'v=' . $cacheBuster;
    }

    /**
     * Get the full SEO-friendly URL for the part
     */
    public function getFullUrlAttribute(): string
    {
        $categoryName = $this->category ? $this->category->name : 'General';
        // Clean category name: remove prefixes like "EM - ", "MM - ", etc.
        $categoryName = preg_replace('/^[A-Z]+\s*-\s*/', '', $categoryName);
        
        // Use str()->slug() and explicitly lowercase for maximum reliability
        $categorySlug = str($categoryName)->slug()->toString() ?: 'general';
        $nameSlug = str($this->name)->slug()->toString() ?: 'part';
        
        return route('parts.show', [
            'category' => $categorySlug,
            'name' => $nameSlug,
            'part' => $this->part_number
        ]);
    }

    protected static function boot()
    {
        parent::boot();

        static::created(function ($part) {
            if (!$part->serial_id) {
                $part->serial_id = self::generateSerialId($part->id, $part->part_number);
                $part->saveQuietly();
            }
        });
    }

    protected static function generateSerialId(int $id, ?string $partNumber): string
    {
        $suffix = 'A';
        if (!empty($partNumber)) {
            if (preg_match('/([A-Za-z])\s*$/', $partNumber, $matches)) {
                $suffix = strtoupper($matches[1]);
            }
        }

        return $id . $suffix;
    }
}

