<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class PartImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'part_id',
        'uploaded_by',
        'disk',
        'path',
        'url', // Legacy, kept for backward compatibility if needed
        'external_url', // New field
        'type',
        'status',
        'alt_text',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'type' => 'string',
        'status' => 'string',
    ];

    public function part(): BelongsTo
    {
        return $this->belongsTo(Part::class);
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Get the image URL, generating it if not stored
     * This method ensures URLs work on both local and server environments
     * Handles malformed paths like :s/images/... and fixes them
     */
    public function getImageUrlAttribute(): string
    {
        // If type is external, prioritize external_url (or legacy url)
        if ($this->type === 'external' || (!empty($this->external_url)) || (!empty($this->url) && empty($this->path))) {
            $url = $this->external_url ?? $this->url;
            return $url ?? '';
        }

        if ($this->path) {
            // Clean the path - remove leading/trailing slashes
            $cleanPath = trim($this->path, '/');
            
            // Fix malformed paths that start with :s/ (common issue)
            if (strpos($cleanPath, ':s/') === 0) {
                $cleanPath = substr($cleanPath, 3); // Remove ':s/' prefix
            }
            
            // Fix paths that start with :s (without trailing slash)
            if (strpos($cleanPath, ':s') === 0 && strlen($cleanPath) > 2 && $cleanPath[2] !== '/') {
                $cleanPath = substr($cleanPath, 2);
            }
            
            // Fix paths that are missing "pa" from "parts" (rts/images/... -> parts/images/...)
            if (strpos($cleanPath, 'rts/images/') === 0) {
                $cleanPath = 'parts/images/' . substr($cleanPath, 11); // Fix rts/images/ to parts/images/
            } elseif (strpos($cleanPath, 'rts/files/') === 0) {
                $cleanPath = 'parts/files/' . substr($cleanPath, 10); // Fix rts/files/ to parts/files/
            }
            
            // Fix incomplete file extensions (.j -> try .jpg, .jpeg, .webp)
            if (preg_match('/\.j$/', $cleanPath)) {
                // Try to find the file with proper extension
                $basePath = preg_replace('/\.j$/', '', $cleanPath);
                $disk = $this->disk ?? 'public';
                $extensions = ['jpg', 'jpeg', 'webp'];
                $found = false;
                
                foreach ($extensions as $ext) {
                    $tryPath = $basePath . '.' . $ext;
                    if (Storage::disk($disk)->exists($tryPath)) {
                        $cleanPath = $tryPath;
                        $found = true;
                        break;
                    }
                }
                
                // If not found, default to .jpg
                if (!$found) {
                    $cleanPath = $basePath . '.jpg';
                }
            }
            
            // Ensure path doesn't start with 'storage/' to avoid double prefix
            if (strpos($cleanPath, 'storage/') === 0) {
                $cleanPath = substr($cleanPath, 8);
            }
            
            // Build direct storage link
            $url = asset('storage/' . $cleanPath);
            
            // Handle local vs 127.0.0.1 mismatch by replacing host if needed
            if (!app()->runningInConsole() && request()) {
                $currentHost = request()->getHttpHost();
                $urlParts = parse_url($url);
                if (isset($urlParts['host']) && $urlParts['host'] !== $currentHost) {
                    $url = request()->getScheme() . '://' . $currentHost . ($urlParts['path'] ?? '');
                }
            }

            return $url;
        }

        // Fallback to stored URL if path is not available (mostly for legacy external)
        if ($this->url) {
            // If stored URL is absolute (starts with http), return as is
            if (strpos($this->url, 'http') === 0) {
                return $this->url;
            }
            
            // Fix malformed URLs that start with :s/
            $cleanUrl = $this->url;
            if (strpos($cleanUrl, ':s/') === 0) {
                $cleanUrl = substr($cleanUrl, 3);
            }
            
            // If stored URL is relative, make it absolute using asset()
            if (strpos($cleanUrl, '/storage/') === 0) {
                return asset($cleanUrl);
            }
            
            // If it's just a path without /storage/, add it
            $cleanUrl = ltrim($cleanUrl, '/');
            if (strpos($cleanUrl, 'storage/') !== 0) {
                $cleanUrl = 'storage/' . $cleanUrl;
            }
            return asset($cleanUrl);
        }

        return '';
    }
}

