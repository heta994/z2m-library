@php
    /**
     * Optimized image-loading component for parts
     * Uses the centralized resolve_part_image helper which prioritizes 
     * database-linked images for maximum performance.
     */
    $imagePath = resolve_part_image($part);
@endphp

@if($imagePath)
    <img src="{{ $imagePath }}" 
         alt="{{ $alt ?? $part->name }}" 
         class="{{ $class ?? 'part-image' }}"
         onerror="this.parentElement.innerHTML='<div class=\'{{ $noImageClass ?? 'text-[#9AA6B6] text-sm' }}\'>{{ $noImageText ?? 'No image available' }}</div>'">
@else
    <div class="{{ $noImageClass ?? 'text-[#9AA6B6] text-sm' }}">{{ $noImageText ?? 'No image available' }}</div>
@endif

