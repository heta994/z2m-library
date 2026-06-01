@props(['images'])

@if($images->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach($images->sortBy('sort_order') as $image)
            <div class="relative">
                <img src="{{ $image->image_url }}" 
                     alt="{{ $image->alt_text ?? 'Part image' }}"
                     class="w-full h-48 object-cover rounded-lg">
            </div>
        @endforeach
    </div>
@else
    <p class="text-gray-500">No images available</p>
@endif


