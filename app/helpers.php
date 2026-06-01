<?php

if (!function_exists('asset_with_cache_bust')) {
    /**
     * Generate asset URL with cache busting parameter
     * Uses file modification time if file exists, otherwise uses current timestamp
     * 
     * @param string $path Asset path (e.g., 'storage/parts/image.jpg')
     * @return string URL with cache buster parameter
     */
    function asset_with_cache_bust(string $path): string
    {
        $url = asset($path);
        
        // Get file path relative to public directory
        $publicPath = public_path($path);
        
        // Add cache buster if file exists
        if (file_exists($publicPath) && is_file($publicPath)) {
            $cacheBuster = filemtime($publicPath);
            $separator = (strpos($url, '?') !== false) ? '&' : '?';
            $url .= $separator . 'v=' . $cacheBuster;
        } else {
            // Fallback to current timestamp if file doesn't exist
            $cacheBuster = time();
            $separator = (strpos($url, '?') !== false) ? '&' : '?';
            $url .= $separator . 'v=' . $cacheBuster;
        }
        
        return $url;
    }
}

if (!function_exists('email_logo_data_uri')) {
    /**
     * Return Z2M logo as base64 data URI for use in email templates.
     * Embeds the image so it displays even when external images are blocked.
     *
     * @return string Data URI or empty string if file not found
     */
    function email_logo_data_uri(): string
    {
        $path = public_path('storage/z2m-logo/z2m-logo-white.webp');
        if (!is_file($path)) {
            return '';
        }
        $data = base64_encode(file_get_contents($path));
        return 'data:image/webp;base64,' . $data;
    }
}

if (!function_exists('resolve_part_image')) {
    /**
     * Resolve the primary image URL for a part
     * 
     * @param \App\Models\Part $part
     * @param string|null $fallback Fallback image if none found
     * @return string
     */
    function resolve_part_image($part, $fallback = null)
    {
        if (!$part) return $fallback ?? asset('images/placeholder.png');
        
        $imageUrl = $part->primary_image_url;
        
        if ($imageUrl) {
            return $imageUrl;
        }
        
        return $fallback ?? asset('images/placeholder.png');
    }
}
