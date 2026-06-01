<div class="border border-[#E5E9F0] rounded-xl p-4 hover:shadow-sm transition bg-white">
    <div class="grid gap-4 md:grid-cols-4">
        <!-- Part Image -->
        <div class="md:col-span-1">
            <div class="bg-gray-50 rounded-lg border border-[#E5E9F0] p-3 h-32 flex items-center justify-center">
                @php
                    $part = $vendorPart->part;
                    $imagePath = null;
                    if ($part) {
                        if ($part->partImages && $part->partImages->count() > 0) {
                            $imagePath = resolve_part_image($part);
                        } elseif ($part->part_number) {
                            $oldImagePath = public_path('storage/parts/' . $part->part_number . '.jpg');
                            if (file_exists($oldImagePath)) {
                                $imagePath = asset('storage/parts/' . $part->part_number . '.jpg');
                            } else {
                                $extensions = ['jpeg', 'png', 'webp', 'gif'];
                                foreach ($extensions as $ext) {
                                    $oldImagePath = public_path('storage/parts/' . $part->part_number . '.' . $ext);
                                    if (file_exists($oldImagePath)) {
                                        $imagePath = asset('storage/parts/' . $part->part_number . '.' . $ext);
                                        break;
                                    }
                                }
                            }
                        }
                    }
                @endphp
                @if($imagePath)
                    <img src="{{ $imagePath }}" alt="{{ $part ? $part->name : 'Part' }}" class="max-w-full max-h-full object-contain part-image" onerror="this.parentElement.innerHTML='<div class=\'text-[#9AA6B6] text-xs\'>No image</div>'">
                @else
                    <div class="text-[#9AA6B6] text-xs">No image</div>
                @endif
            </div>
        </div>

        <!-- Vendor Listing Details -->
        <div class="md:col-span-3 space-y-2">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    @if($part)
                        <p class="text-xs uppercase tracking-wide text-[#6B7280] mb-1 font-bold">{{ $part->part_number ?? 'N/A' }}</p>
                        <h3 class="text-lg font-bold text-[#0A1A25] mb-2">{{ $part->name }}</h3>
                    @else
                        <p class="text-xs uppercase tracking-wide text-[#6B7280] mb-1 font-bold">N/A</p>
                        <h3 class="text-lg font-bold text-[#0A1A25] mb-2">Part Not Found</h3>
                    @endif
                    <div class="grid grid-cols-2 gap-x-4 gap-y-1 text-sm text-[#6B7280]">
                        @if($vendorPart->product_url)
                            <p><span class="font-medium">Link:</span> <a href="{{ $vendorPart->product_url }}" target="_blank" rel="noopener noreferrer" class="text-[#0B2B4A] hover:underline truncate">View product</a></p>
                        @endif
                        <p><span class="font-medium">Stock:</span> {{ $vendorPart->stock ?? 'N/A' }}</p>
                        @if($vendorPart->price)
                            <p class="font-bold text-[#0A1A25] mt-1">{{ $vendorPart->currency ?? 'USD' }} {{ number_format($vendorPart->price, 2) }}</p>
                        @endif
                    </div>
                </div>
                <div>
                    @if($vendorPart->status === 'approved')
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 text-[10px] font-bold text-green-700 bg-green-100 rounded-lg">✓ Approved</span>
                    @elseif($vendorPart->status === 'pending')
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 text-[10px] font-bold text-orange-700 bg-orange-100 rounded-lg">⏱ Pending</span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 text-[10px] font-bold text-red-700 bg-red-100 rounded-lg">✗ Rejected</span>
                    @endif
                </div>
            </div>

            <div class="flex flex-wrap gap-2 pt-2 border-t border-gray-50">
                @if($part)
                    <a href="{{ $part->full_url }}" class="px-3 py-1.5 bg-[#0B2B4A] text-white text-xs font-bold rounded-lg hover:bg-[#0a2340] transition">View</a>
                @endif
                <a href="{{ route('vendor-parts.edit', $vendorPart) }}" class="px-3 py-1.5 bg-blue-600 text-white text-xs font-bold rounded-lg hover:bg-blue-700 transition">Edit</a>
                <form method="POST" action="{{ route('vendor-parts.toggle-active', $vendorPart) }}" class="inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="px-3 py-1.5 text-xs font-bold rounded-lg border transition {{ $vendorPart->is_active ? 'bg-yellow-50 text-yellow-700 border-yellow-200' : 'bg-green-50 text-green-700 border-green-200' }}">
                        {{ $vendorPart->is_active ? 'Disable' : 'Enable' }}
                    </button>
                </form>
                <form method="POST" action="{{ route('vendor-parts.destroy', $vendorPart) }}" onsubmit="return confirm('Are you sure?');" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-1.5 bg-red-50 text-red-600 text-xs font-bold rounded-lg hover:bg-red-100 transition">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
