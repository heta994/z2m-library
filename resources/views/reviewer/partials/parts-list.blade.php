                    @if($parts->count() > 0)
                        <div class="space-y-4">
                            @foreach($parts as $part)
                                <div class="border border-[#E5E9F0] rounded-xl p-4 hover:shadow-md transition-all group bg-white">
                                    <div class="flex gap-4">
                                        <!-- Part Image -->
                                        <div class="w-24 h-24 flex-shrink-0 bg-gray-50 rounded-xl border border-[#E5E9F0] p-2 flex items-center justify-center transition-colors group-hover:bg-white">
                                            @php
                                                $imagePath = null;
                                                if ($part->partImages && $part->partImages->count() > 0) {
                                                    $imagePath = resolve_part_image($part);
                                                }
                                                elseif ($part->part_number) {
                                                    $extensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
                                                    foreach ($extensions as $ext) {
                                                        $oldImagePath = public_path('storage/parts/' . $part->part_number . '.' . $ext);
                                                        if (file_exists($oldImagePath)) {
                                                            $imagePath = asset('storage/parts/' . $part->part_number . '.' . $ext);
                                                            break;
                                                        }
                                                    }
                                                }
                                            @endphp
                                            @if($imagePath)
                                                <img src="{{ $imagePath }}" alt="{{ $part->name }}" class="max-w-full max-h-full object-contain part-image">
                                            @else
                                                <div class="text-[#9AA6B6] text-[10px] font-bold uppercase tracking-tight">No Image</div>
                                            @endif
                                        </div>

                                        <!-- Part Details -->
                                        <div class="flex-grow min-w-0">
                                            <div class="flex items-start justify-between gap-2 mb-1">
                                                <div class="min-w-0">
                                                    <div class="flex items-center gap-2 mb-0.5">
                                                        <span class="text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded tracking-wider uppercase border border-blue-100">{{ $part->part_number }}</span>
                                                        @if($part->sku)
                                                            <span class="text-[10px] font-bold text-gray-500 bg-gray-50 px-2 py-0.5 rounded tracking-wider uppercase border border-gray-100">{{ $part->sku }}</span>
                                                        @endif
                                                    </div>
                                                    <h3 class="text-base font-bold text-[#0A1A25] truncate group-hover:text-[#0B2B4A] transition-colors">{{ $part->name }}</h3>
                                                </div>
                                                <div class="flex-shrink-0">
                                                    @if($part->status === 'published' && $part->approved_at)
                                                        <span class="inline-flex items-center px-2 py-1 text-[10px] font-bold text-green-700 bg-green-50 rounded-lg border border-green-200">
                                                            APPROVED
                                                        </span>
                                                    @elseif($part->status === 'pending')
                                                        <span class="inline-flex items-center px-2 py-1 text-[10px] font-bold text-orange-700 bg-orange-50 rounded-lg border border-orange-200">
                                                            PENDING
                                                        </span>
                                                    @elseif($part->status === 'draft' && ($part->rejected_at || $part->re_rejected_at))
                                                        <span class="inline-flex items-center px-2 py-1 text-[10px] font-bold text-red-700 bg-red-50 rounded-lg border border-red-200">
                                                            REJECTED
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center px-2 py-1 text-[10px] font-bold text-gray-600 bg-gray-50 rounded-lg border border-gray-200">
                                                            DRAFT
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="flex gap-6 mt-3 text-xs">
                                                <div>
                                                    <p class="text-[10px] font-bold text-[#9AA6B6] uppercase tracking-[0.05em] mb-0.5">Category</p>
                                                    <p class="text-[#0A1A25] font-medium">{{ $part->category?->display_name ?? 'N/A' }}</p>
                                                </div>
                                                <div>
                                                    <p class="text-[10px] font-bold text-[#9AA6B6] uppercase tracking-[0.05em] mb-0.5">Manufacturer</p>
                                                    <p class="text-[#0A1A25] font-medium">
                                                        @php
                                                            $displayMfr = 'N/A';
                                                            if ($part->partManufacturers->count() > 0) {
                                                                $primary = $part->partManufacturers->where('is_primary', true)->first() ?? $part->partManufacturers->first();
                                                                $displayMfr = $primary->manufacturer_name;
                                                            } elseif ($part->manufacturer) {
                                                                $displayMfr = $part->manufacturer->name;
                                                            }
                                                        @endphp
                                                        {{ $displayMfr }}
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="flex items-center justify-between mt-4 pt-3 border-t border-gray-50">
                                                <p class="text-[10px] text-[#6B7280] font-medium italic">
                                                    {{ $part->submitted_at ? 'Submitted ' . $part->submitted_at->diffForHumans() : 'Created ' . $part->created_at->diffForHumans() }}
                                                </p>
                                                <div class="flex gap-2">
                                                    <a href="{{ $part->full_url }}" class="p-1.5 text-gray-400 hover:text-[#0B2B4A] transition-colors" title="View details">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                    </a>
                                                    <a href="{{ route('reviewer.parts.edit', $part) }}" class="p-1.5 text-gray-400 hover:text-blue-600 transition-colors" title="Edit part">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                    </a>
                                                    @if($part->status === 'draft' && ($part->rejected_at || $part->re_rejected_at))
                                                    <form method="POST" action="{{ route('reviewer.parts.resubmit', $part) }}" 
                                                          onsubmit="return confirm('Re-submit this part for approval?');" class="inline">
                                                        @csrf
                                                        <button type="submit" class="p-1.5 text-gray-400 hover:text-green-500 transition-colors" title="Re-submit">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                                                        </button>
                                                    </form>
                                                    @endif
                                                    @if(Auth::user()->hasRole('admin'))
                                                    <form method="POST" action="{{ route('reviewer.parts.destroy', $part) }}" 
                                                          onsubmit="return confirm('Delete this part?');" class="inline">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="p-1.5 text-gray-400 hover:text-red-500 transition-colors" title="Delete">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        </button>
                                                    </form>
                                                    @endif
                                                </div>
                                            </div>

                                            @php
                                                // Determine latest rejection based on timestamps
                                                $rejectedAt = $part->rejected_at;
                                                $reRejectedAt = $part->re_rejected_at;
                                                $isReRejection = $reRejectedAt && (!$rejectedAt || $reRejectedAt > $rejectedAt);
                                                
                                                $rejectionReason = $isReRejection ? $part->re_rejection_reason : $part->rejection_reason;
                                                $dismissalKey = $isReRejection ? 're_rejection_reason' : 'rejection_reason';
                                                
                                                $isRejected = $part->status === 'draft' && ($rejectedAt || $reRejectedAt);
                                            @endphp
                                            @if($isRejected && $rejectionReason && (!isset($dismissedRejections[$part->id]) || !in_array($dismissalKey, $dismissedRejections[$part->id] ?? [])))
                                                <div class="mt-3 bg-red-50 border border-red-100 rounded-lg p-3 relative group/err" id="rejection-{{ $part->id }}-{{ $dismissalKey }}">
                                                    <button type="button" onclick="dismissRejection({{ $part->id }}, '{{ $dismissalKey }}', 'rejection-{{ $part->id }}-{{ $dismissalKey }}')"
                                                            class="absolute top-2 right-2 text-red-400 hover:text-red-600 opacity-0 group-hover/err:opacity-100 transition-opacity">
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                    </button>
                                                    <p class="text-[10px] font-bold text-red-800 uppercase mb-1">Feedback:</p>
                                                    <p class="text-[11px] text-red-700 leading-relaxed">{{ $rejectionReason }}</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-20 bg-gray-50/50 rounded-2xl border border-dashed border-gray-220">
                            <div class="mx-auto w-12 h-12 bg-white rounded-xl shadow-sm border border-gray-100 flex items-center justify-center mb-4 text-gray-300">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            </div>
                            <h3 class="text-sm font-bold text-[#0A1A25]">No Submissions Found</h3>
                            <p class="text-xs text-[#6B7280] mt-1 mb-6">Create parts from contributor suggestions; after you submit, admin approval is required before they appear on the public site.</p>
                            <a href="{{ route('reviewer.suggestions') }}" class="inline-flex items-center gap-2 px-6 py-2.5 bg-[#0B2B4A] text-white text-xs font-bold rounded-xl hover:bg-[#0a2340] transition shadow-md mb-8">
                                Create part from suggestion
                            </a>
                        </div>
                    @endif
