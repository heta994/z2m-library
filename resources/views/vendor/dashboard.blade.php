<x-app-layout title="Vendor Dashboard">
    <div class="space-y-6 {{ isset($approvalPending) && $approvalPending ? 'relative' : '' }}">
        @if(isset($approvalPending) && $approvalPending)
        <!-- Request under review: only on dashboard; browse library works normally -->
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50" id="vendorApprovalPendingPopup">
            <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-8 text-center">
                <div class="w-16 h-16 mx-auto rounded-full bg-[#0B2B4A]/10 flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-[#0B2B4A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h2 class="text-xl font-bold text-[#0A1A25] mb-2">Request under review</h2>
                <p class="text-[#6B7280] text-sm leading-relaxed mb-2">Your Vendor access request has been received. We will approve your request shortly after taking an authenticity check. Once done, you can access the dashboard.</p>
                <p class="text-[#6B7280] text-sm leading-relaxed mb-2">You will receive an email notification once your request is approved.</p>
                <p class="text-[#6B7280] text-sm leading-relaxed mb-0">Thank you for your patience.</p>
                <a href="{{ route('parts.index') }}" class="inline-block mt-5 text-sm font-medium text-[#0B2B4A] hover:text-[#0a2340] underline">Browse Library</a>
            </div>
        </div>
        <div class="pointer-events-none opacity-60">
        @endif

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 rounded-xl p-4">
                <div class="flex items-center gap-2">
                    <svg class="h-5 w-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                <div class="flex items-center gap-2">
                    <svg class="h-5 w-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <!-- Banner Header -->
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-100 rounded-2xl p-6 relative overflow-hidden">
            <div class="relative z-10 flex items-center gap-4">
                <div class="p-3 bg-blue-600 rounded-xl shadow-lg shadow-blue-200">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl sm:text-3xl font-bold text-[#0A1A25]">Welcome, {{ Auth::user()->name }}</h1>
                    <p class="text-sm text-[#6B7280] mt-1 font-medium">Vendor Dashboard • Manage your marketplace listings and inventory</p>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid gap-4 md:grid-cols-5">
            <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-5 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs uppercase text-[#9AA6B6] font-bold tracking-wider">Total Parts</p>
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <p class="text-3xl font-bold text-[#0A1A25]">{{ $stats['total'] }}</p>
                <p class="text-xs text-[#6B7280] mt-1">All your contributions</p>
            </div>
            <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-5 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs uppercase text-[#9AA6B6] font-bold tracking-wider">Available</p>
                    <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <p class="text-3xl font-bold text-purple-600">{{ $stats['available_to_list'] }}</p>
                <p class="text-xs text-[#6B7280] mt-1">Library parts to list</p>
            </div>
            <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-5 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs uppercase text-[#9AA6B6] font-bold tracking-wider">Pending</p>
                    <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <p class="text-3xl font-bold text-orange-600">{{ $stats['pending'] }}</p>
                <p class="text-xs text-[#6B7280] mt-1">Awaiting review</p>
            </div>
            <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-5 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs uppercase text-[#9AA6B6] font-bold tracking-wider">Approved</p>
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <p class="text-3xl font-bold text-green-600">{{ $stats['approved'] }}</p>
                <p class="text-xs text-[#6B7280] mt-1">Published in library</p>
            </div>
            <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-5 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs uppercase text-[#9AA6B6] font-bold tracking-wider">Rejected</p>
                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <p class="text-3xl font-bold text-red-600">{{ $stats['rejected'] }}</p>
                <p class="text-xs text-[#6B7280] mt-1">Needs revision</p>
            </div>
        </div>

        <!-- Action Bar & Filters -->
        <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-6">
            <div class="flex flex-wrap items-center gap-3">
                <a href="https://z2m.org/appnotes/" target="_blank" rel="noopener noreferrer" class="px-6 py-2.5 bg-white border border-[#E5E9F0] text-[#0A1A25] text-sm font-bold rounded-xl hover:bg-gray-50 transition">
                    Appnotes
                </a>
                <a href="{{ route('my-submissions.index') }}" class="px-6 py-2.5 bg-white border border-[#E5E9F0] text-[#0A1A25] text-sm font-bold rounded-xl hover:bg-gray-50 transition">
                    My Submissions
                </a>
            </div>
            
            <!-- Filters -->
            <div class="mt-6 flex flex-wrap gap-2">
                <a href="{{ route('vendor.dashboard', ['filter' => 'all']) }}" 
                   class="px-4 py-2 text-xs font-bold rounded-lg transition {{ ($filter ?? 'all') === 'all' ? 'bg-[#0B2B4A] text-white' : 'bg-gray-100 text-[#0A1A25] hover:bg-gray-200' }}">
                    All ({{ $stats['total'] }})
                </a>
                <a href="{{ route('vendor.dashboard', ['filter' => 'approved']) }}" 
                   class="px-4 py-2 text-xs font-bold rounded-lg transition {{ ($filter ?? 'all') === 'approved' ? 'bg-green-600 text-white' : 'bg-green-50 text-green-700 hover:bg-green-100' }}">
                    ✓ Approved ({{ $stats['approved'] }})
                </a>
                <a href="{{ route('vendor.dashboard', ['filter' => 'rejected']) }}" 
                   class="px-4 py-2 text-xs font-bold rounded-lg transition {{ ($filter ?? 'all') === 'rejected' ? 'bg-red-600 text-white' : 'bg-red-50 text-red-700 hover:bg-red-100' }}">
                    ✗ Rejected ({{ $stats['rejected'] }})
                </a>
                <a href="{{ route('vendor.dashboard', ['filter' => 'pending']) }}" 
                   class="px-4 py-2 text-xs font-bold rounded-lg transition {{ ($filter ?? 'all') === 'pending' ? 'bg-orange-600 text-white' : 'bg-orange-50 text-orange-700 hover:bg-orange-100' }}">
                    ⏱ Pending ({{ $stats['pending'] }})
                </a>
            </div>
        </div>



        <!-- Main Content Area -->
        <div class="grid gap-6 lg:grid-cols-3">
            <!-- Left Column: Discovery & Contributions -->
            <div class="lg:col-span-1 space-y-6">
                <!-- 1. Available Library Parts: High Priority for Vendors -->
                @if($availableParts->count() > 0)
                <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm overflow-hidden flex flex-col">
                    <div class="p-5 border-b border-[#E5E9F0] bg-indigo-50/30">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <h2 class="text-sm font-bold text-[#0A1A25] uppercase tracking-wider">Available in Library</h2>
                                <span class="bg-indigo-600 text-white text-[10px] px-2 py-0.5 rounded-full font-bold">New</span>
                            </div>
                        </div>
                        <p class="text-[11px] text-[#6B7280] mt-1 flex items-center justify-between">
                            <span>Found {{ $availableParts->count() }} parts ready for your listing</span>
                            <a href="{{ route('vendor.library') }}" class="text-[10px] font-bold text-indigo-600 hover:underline">VIEW ALL &rarr;</a>
                        </p>
                    </div>

                    <div class="p-4 space-y-3">
                        @foreach($availableParts->take(5) as $availPart)
                            <div class="group flex items-center gap-3 p-3 bg-white border border-[#E5E9F0] rounded-xl hover:border-indigo-400 hover:shadow-sm transition">
                                <div class="w-10 h-10 bg-gray-50 rounded-lg border border-[#E5E9F0] flex items-center justify-center flex-shrink-0 group-hover:bg-white transition">
                                    @php $imagePath = resolve_part_image($availPart); @endphp
                                    @if($imagePath)
                                        <img src="{{ $imagePath }}" class="max-w-full max-h-full object-contain p-1">
                                    @else
                                        <div class="text-[8px] text-gray-400">No image</div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-[9px] font-bold text-indigo-600 uppercase tracking-tighter truncate">{{ $availPart->part_number }}</p>
                                    <h4 class="text-xs font-bold text-[#0A1A25] line-clamp-4 leading-tight">{{ $availPart->name }}</h4>
                                </div>
                                <a href="{{ route('vendor-parts.create', ['part_id' => $availPart->id]) }}" 
                                   class="p-2 bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-600 hover:text-white transition shadow-sm border border-indigo-100"
                                   title="Add Listing">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                </a>
                            </div>
                        @endforeach
                        
                        @if($availableParts->count() > 5)
                            <a href="{{ route('vendor.library') }}" class="block text-center text-[10px] font-bold text-indigo-600 hover:underline pt-2">
                                VIEW ALL {{ $availableParts->count() }} PARTS &rarr;
                            </a>
                        @endif
                    </div>
                </div>
                @endif

                <!-- 2. Library Contributions -->
                <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm overflow-hidden flex flex-col">
                    <div class="p-5 border-b border-[#E5E9F0] bg-gray-50/50">
                        <div class="flex items-center justify-between">
                            <h2 class="text-sm font-bold text-[#0A1A25] uppercase tracking-wider">Library Contributions</h2>
                            <a href="{{ route('my-submissions.index') }}" class="text-[10px] text-[#0B2B4A] hover:underline font-bold">View all</a>
                        </div>
                        <p class="text-[11px] text-[#6B7280] mt-1">Parts you've added to the global library</p>
                    </div>

                    <div class="p-4 space-y-3">
                        @forelse($myParts->take(10) as $part)
                            @php
                                $statusMatch = true;
                                if (request('filter') === 'pending' && $part->status !== 'pending') $statusMatch = false;
                                if (request('filter') === 'approved' && $part->status !== 'published') $statusMatch = false;
                                if (request('filter') === 'rejected' && $part->status !== 'draft') $statusMatch = false;
                            @endphp
                            
                            @if($statusMatch)
                            <div class="group bg-white border border-[#E5E9F0] rounded-xl p-3 hover:border-[#0B2B4A] transition shadow-sm relative">
                                <div class="flex gap-3">
                                    <div class="w-10 h-10 bg-gray-50 rounded-lg border border-[#E5E9F0] flex items-center justify-center flex-shrink-0 group-hover:bg-white transition">
                                        @php $imagePath = resolve_part_image($part); @endphp
                                        @if($imagePath)
                                            <img src="{{ $imagePath }}" class="max-w-full max-h-full object-contain p-1">
                                        @else
                                            <div class="text-[8px] text-gray-400">No image</div>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-[9px] font-bold text-[#6B7280] uppercase tracking-tighter truncate">{{ $part->part_number }}</p>
                                        <h4 class="text-xs font-bold text-[#0A1A25] line-clamp-4 leading-tight mb-1">{{ $part->name }}</h4>
                                        <div class="flex items-center gap-2">
                                            @if($part->status === 'published')
                                                <span class="text-[9px] font-bold text-green-600 flex items-center gap-1">
                                                    <span class="w-1 h-1 rounded-full bg-green-600"></span> Approved
                                                </span>
                                            @elseif($part->status === 'pending')
                                                <span class="text-[9px] font-bold text-orange-500 flex items-center gap-1">
                                                    <span class="w-1 h-1 rounded-full bg-orange-500 animate-pulse"></span> Pending
                                                </span>
                                            @else
                                                <span class="text-[9px] font-bold text-red-500 flex items-center gap-1">
                                                    <span class="w-1 h-1 rounded-full bg-red-500"></span> Rejected
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex flex-col justify-between items-end gap-1">
                                        <a href="{{ $part->full_url }}" class="p-1.5 text-gray-400 hover:text-[#0B2B4A] hover:bg-gray-50 rounded-lg transition" title="View">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>
                                        @if($part->status === 'published')
                                            <a href="{{ route('vendor-parts.create', ['part_id' => $part->id]) }}" class="text-[9px] font-bold text-[#0B2B4A] hover:underline" title="Create Listing">+ Listing</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endif
                        @empty
                            <div class="text-center py-10">
                                <p class="text-xs text-[#6B7280]">No library submissions yet.</p>
                                <a href="{{ route('parts.index') }}" class="inline-block mt-2 text-[10px] font-bold text-[#0B2B4A] hover:underline">BROWSE LIBRARY &rarr;</a>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Right Column: Vendor Listings -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Search & Filters Container -->
                <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-4">
                    <form method="GET" action="{{ route('vendor.dashboard') }}">
                        @if(request('filter'))
                            <input type="hidden" name="filter" value="{{ request('filter') }}">
                        @endif
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-[#9AA6B6]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <input type="text" 
       name="q" 
       value="{{ request('q') }}" 
       placeholder="Search parts by name, SKU, or part number..."
       class="w-full pl-14 pr-24 py-3 bg-gray-50 border border-[#E5E9F0] rounded-xl text-sm focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] text-[#0A1A25]">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-2">
                                <button type="submit" class="px-4 py-1.5 bg-[#0B2B4A] text-white text-xs font-bold rounded-lg hover:bg-[#0a2340] transition">
                                    Search
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-[#E5E9F0] flex items-center justify-between">
                        <div>
                            <h2 class="text-lg font-bold text-[#0A1A25]">Vendor Listings (Price & Stock)</h2>
                            <p class="text-xs text-[#6B7280] mt-0.5">Your active marketplace offerings</p>
                        </div>
                        <a href="{{ route('vendor-parts.create') }}" class="px-4 py-2 bg-[#0B2B4A] text-white text-sm font-bold rounded-xl hover:bg-[#0a2340] transition shadow-sm">
                            + Add Listing
                        </a>
                    </div>
            
            <div class="p-6">
                @if($vendorParts->count() > 0)
                <div class="space-y-4">
                    @foreach($vendorParts as $vendorPart)
                        <div class="border border-[#E5E9F0] rounded-xl p-4 hover:shadow-sm transition">
                            <div class="grid gap-4 md:grid-cols-4">
                                <!-- Part Image -->
                                <div class="md:col-span-1">
                                    <div class="bg-gray-50 rounded-lg border border-[#E5E9F0] p-3 h-32 flex items-center justify-center">
                                        @php
                                            /**
                                             * Image Display Logic with If-Else Statement
                                             * 
                                             * Priority:
                                             * 1. NEW CRUD images (stored via partImages relationship)
                                             * 2. OLD legacy images (from public/storage/parts/ directory)
                                             * 3. No image placeholder
                                             */
                                            $part = $vendorPart->part;
                                            $imagePath = null;
                                            
                                            if ($part) {
                                                // IF: Check for NEW CRUD images first (from database via partImages)
                                                if ($part->partImages && $part->partImages->count() > 0) {
                                                    // New image uploaded through CRUD - use stored path
                                                    $imagePath = resolve_part_image($part);
                                                }
                                                // ELSE IF: Check for OLD legacy images in public/storage/parts/
                                                elseif ($part->part_number) {
                                                    // Old image path: public/storage/parts/{part_number}.{ext}
                                                    $oldImagePath = public_path('storage/parts/' . $part->part_number . '.jpg');
                                                    
                                                    if (file_exists($oldImagePath)) {
                                                        // Found old image - use it
                                                        $imagePath = asset('storage/parts/' . $part->part_number . '.jpg');
                                                    } else {
                                                        // Try other image extensions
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
                                                // ELSE: No image found - imagePath remains null (will show "No image")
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
                                                <p class="text-xs uppercase tracking-wide text-[#6B7280] mb-1">{{ $part->part_number ?? 'N/A' }}</p>
                                                <h3 class="text-lg font-bold text-[#0A1A25] mb-2">{{ $part->name }}</h3>
                                            @else
                                                <p class="text-xs uppercase tracking-wide text-[#6B7280] mb-1">N/A</p>
                                                <h3 class="text-lg font-bold text-[#0A1A25] mb-2">Part Not Found</h3>
                                            @endif
                                            <p class="text-sm text-[#6B7280] mb-1">
                                                <span class="font-medium">Vendor:</span> {{ $vendorPart->vendor->name ?? 'N/A' }}
                                            </p>
                                            @if($vendorPart->product_url)
                                            <p class="text-sm text-[#6B7280] mb-1">
                                                <span class="font-medium">Link:</span>
                                                <a href="{{ $vendorPart->product_url }}" target="_blank" rel="noopener noreferrer" class="text-[#0B2B4A] hover:underline">View product</a>
                                            </p>
                                            @endif
                                            <p class="text-sm text-[#6B7280] mb-1">
                                                <span class="font-medium">Stock:</span> {{ $vendorPart->stock ?? 'N/A' }}
                                            </p>
                                            @if($vendorPart->price)
                                                <p class="text-sm text-[#0A1A25] font-semibold">
                                                    {{ $vendorPart->currency ?? 'USD' }} {{ number_format($vendorPart->price, 2) }}
                                                </p>
                                            @endif
                                        </div>
                                        <div>
                                            @if($vendorPart->status === 'approved')
                                                <span class="inline-flex items-center gap-1 px-3 py-1 text-xs font-medium text-green-700 bg-green-100 rounded-full" title="Approved by Admin">
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                    </svg>
                                                    Approved by Admin
                                                </span>
                                            @elseif($vendorPart->status === 'pending' && $vendorPart->notes)
                                                <span class="inline-flex items-center gap-1 px-3 py-1 text-xs font-medium text-red-700 bg-red-100 rounded-full" title="Rejected by Admin">
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                                    </svg>
                                                    Rejected by Admin
                                                </span>
                                            @elseif($vendorPart->status === 'pending')
                                                <span class="inline-flex items-center gap-1 px-3 py-1 text-xs font-medium text-orange-700 bg-orange-100 rounded-full">
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                                    </svg>
                                                    Pending Approval
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-3 py-1 text-xs font-medium text-gray-700 bg-gray-100 rounded-full">
                                                    Draft
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    @if($part)
                                        <div class="grid grid-cols-2 gap-3 text-sm">
                                                <div>
                                                    <p class="text-xs uppercase tracking-wide text-[#9AA6B6] mb-1">Subtitle / Category</p>
                                                    <p class="font-medium text-[#0A1A25]">
                                                        @if($part->subtitle)
                                                            {{ $part->subtitle }}
                                                            @if($part->category) <span class="text-[#6B7280] font-normal">&bull;</span> @endif
                                                        @endif
                                                        @if($part->category)
                                                            <span class="text-[#6B7280] font-normal">{{ $part->category?->display_name }}</span>
                                                        @endif
                                                    </p>
                                                </div>
                                            <div>
                                                <p class="text-xs uppercase tracking-wide text-[#9AA6B6] mb-1">Manufacturer</p>
                                                <p class="font-medium text-[#0A1A25]">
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
                                    @endif

                                    <div class="flex items-center gap-2 text-xs text-[#6B7280]">
                                        <span>Submitted {{ $vendorPart->submitted_at ? $vendorPart->submitted_at->diffForHumans() : 'Not submitted' }}</span>
                                    </div>

                                    @php
                                        // Show rejection reason if:
                                        // 1. Notes exists (stored rejection reason from admin)
                                        // 2. Status is pending
                                        // 3. Never been approved (approved_at is null)
                                        // 4. Not already dismissed
                                        $showRejection = false;
                                        if($vendorPart->notes && 
                                           $vendorPart->status === 'pending' && 
                                           !$vendorPart->approved_at &&
                                           (!isset($dismissedVendorRejections[$vendorPart->id]) || !in_array('rejection_reason', $dismissedVendorRejections[$vendorPart->id] ?? []))) {
                                            $showRejection = true;
                                        }
                                    @endphp
                                    @if($showRejection)
                                        <div class="bg-red-50 border border-red-200 rounded-lg p-3 relative" id="rejection-{{ $vendorPart->id }}-rejection_reason">
                                            <div class="flex items-start justify-between gap-2">
                                                <div class="flex-1">
                                                    <p class="text-xs font-medium text-red-800 mb-1">Rejection Reason:</p>
                                                    <p class="text-xs text-red-700">{{ $vendorPart->notes }}</p>
                                                </div>
                                                <button type="button" 
                                                        onclick="dismissVendorPartRejection({{ $vendorPart->id }}, 'rejection_reason', 'rejection-{{ $vendorPart->id }}-rejection_reason')"
                                                        class="flex-shrink-0 text-red-600 hover:text-red-800 transition mt-0.5">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    @endif

                                    @if($vendorPart->re_rejection_reason && (!isset($dismissedVendorRejections[$vendorPart->id]) || !in_array('re_rejection_reason', $dismissedVendorRejections[$vendorPart->id] ?? [])))
                                        <div class="bg-red-50 border border-red-200 rounded-lg p-3 relative" id="rejection-{{ $vendorPart->id }}-re_rejection_reason">
                                            <div class="flex items-start justify-between gap-2">
                                                <div class="flex-1">
                                                    <p class="text-xs font-medium text-red-800 mb-1">Re-rejection Reason:</p>
                                                    <p class="text-xs text-red-700">{{ $vendorPart->re_rejection_reason }}</p>
                                                </div>
                                                <button type="button" 
                                                        onclick="dismissVendorPartRejection({{ $vendorPart->id }}, 're_rejection_reason', 'rejection-{{ $vendorPart->id }}-re_rejection_reason')"
                                                        class="flex-shrink-0 text-red-600 hover:text-red-800 transition mt-0.5">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    @endif

                                    @if($part && $part->re_rejection_reason && (!isset($dismissedRejections[$part->id]) || !in_array('re_rejection_reason', $dismissedRejections[$part->id] ?? [])))
                                        <div class="bg-red-50 border border-red-200 rounded-lg p-3 relative" id="rejection-{{ $part->id }}-re_rejection_reason">
                                            <div class="flex items-start justify-between gap-2">
                                                <div class="flex-1">
                                                    <p class="text-xs font-medium text-red-800 mb-1">Part Re-rejection Reason:</p>
                                                    <p class="text-xs text-red-700">{{ $part->re_rejection_reason }}</p>
                                                </div>
                                                <button type="button" 
                                                        onclick="dismissRejection({{ $part->id }}, 're_rejection_reason', 'rejection-{{ $part->id }}-re_rejection_reason')"
                                                        class="flex-shrink-0 text-red-600 hover:text-red-800 transition mt-0.5">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="flex flex-wrap gap-2 pt-2">
                                        @if($part)
                                            <a href="{{ $part->full_url }}" 
                                               class="px-4 py-2 bg-[#0B2B4A] text-white text-sm font-medium rounded-xl hover:bg-[#0a2340] transition">
                                                View
                                            </a>
                                        @endif
                                        <a href="{{ route('vendor-parts.edit', $vendorPart) }}" 
                                           class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-xl hover:bg-blue-700 transition">
                                            Edit
                                        </a>



                                        @if($vendorPart->product_url && filter_var($vendorPart->product_url, FILTER_VALIDATE_URL))
                                            <a href="{{ $vendorPart->product_url }}" 
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="px-4 py-2 bg-white border border-[#E5E9F0] text-[#0A1A25] text-sm font-medium rounded-xl hover:bg-gray-50 transition">
                                                View Product
                                            </a>
                                        @endif
                                        <form method="POST" action="{{ route('vendor-parts.destroy', $vendorPart) }}" 
                                              onsubmit="return confirm('Are you sure you want to delete this vendor listing? This action cannot be undone.');" 
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-xl hover:bg-red-700 transition">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-[#6B7280] text-center py-8">
                    No vendor listings created yet. <a href="{{ route('vendor-parts.create') }}" class="text-[#0B2B4A] hover:underline">Create your first listing</a>
                </p>
            @endif
        </div>
        @if(isset($approvalPending) && $approvalPending)
        </div>
        @endif
    </div>

    <script>
        function dismissRejection(partId, dismissalType, elementId) {
            fetch(`{{ route('vendor.parts.dismiss-rejection', ':partId') }}`.replace(':partId', partId), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    dismissal_type: dismissalType
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const element = document.getElementById(elementId);
                    if (element) {
                        element.style.transition = 'opacity 0.3s';
                        element.style.opacity = '0';
                        setTimeout(() => {
                            element.remove();
                        }, 300);
                    }
                }
            })
            .catch(error => {
                console.error('Error dismissing rejection:', error);
            });
        }

        function dismissVendorPartRejection(vendorPartId, dismissalType, elementId) {
            fetch(`{{ route('vendor.vendor-parts.dismiss-rejection', ':vendorPartId') }}`.replace(':vendorPartId', vendorPartId), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    dismissal_type: dismissalType
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const element = document.getElementById(elementId);
                    if (element) {
                        element.style.transition = 'opacity 0.3s';
                        element.style.opacity = '0';
                        setTimeout(() => {
                            element.remove();
                        }, 300);
                    }
                }
            })
            .catch(error => {
                console.error('Error dismissing vendor part rejection:', error);
            });
        }

        function dismissVendorRejection(vendorPartId, elementId) {
            const element = document.getElementById(elementId);
            if (element) {
                element.style.transition = 'opacity 0.3s';
                element.style.opacity = '0';
                setTimeout(() => {
                    element.remove();
                }, 300);
            }
        }

        // Live Search Implementation
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('input[name="q"]');
            const searchForm = searchInput ? searchInput.closest('form') : null;
            let searchTimeout;

            if (searchInput && searchForm) {
                searchInput.addEventListener('input', function() {
                    clearTimeout(searchTimeout);
                    const query = this.value.trim();
                    
                    if (query.length >= 2 || query.length === 0) {
                        searchTimeout = setTimeout(() => {
                            searchForm.submit();
                        }, 700);
                    }
                });

                if (searchInput.value.length > 0) {
                    searchInput.focus();
                    searchInput.setSelectionRange(searchInput.value.length, searchInput.value.length);
                }
            }
        });
    </script>
</x-app-layout>


