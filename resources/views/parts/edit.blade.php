<x-app-layout title="Edit Part">
    <div class="max-w-7xl mx-auto px-4 py-6">
        <!-- Back Link & Header -->
        <div class="mb-6 flex items-center justify-between">
            <div>
                @auth
                    @if(auth()->user()->hasRole('admin'))
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-sm text-[#0B2B4A] hover:underline font-bold transition mb-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                            Back to Admin Dashboard
                        </a>
                    @elseif(auth()->user()->hasRole('vendor'))
                        <a href="{{ route('vendor.dashboard') }}" class="inline-flex items-center gap-2 text-sm text-[#0B2B4A] hover:underline font-bold transition mb-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                            Back to Vendor Dashboard
                        </a>
                    @else
                        <a href="{{ $part->full_url }}" class="inline-flex items-center gap-2 text-sm text-[#0B2B4A] hover:underline font-bold transition mb-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                            Back to Part Details
                        </a>
                    @endif
                @endauth

                <!-- Big & Bold Part Number Header -->
                <div class="mt-4">
                    <h1 class="text-3xl sm:text-5xl md:text-7xl font-black text-[#0A1A25] tracking-tighter leading-none mb-2">
                        {{ $part->part_number }}
                    </h1>
                    <div class="flex items-center gap-3">
                        <span class="text-xl md:text-2xl text-[#4E5A66] font-semibold tracking-tight">Admin Editor</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-800 uppercase tracking-wider">Source of Truth</span>
                    </div>
                </div>
            </div>
            @auth
                @if(auth()->user()->hasRole('admin'))
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-bold text-green-700 bg-green-50 rounded-lg border border-green-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Active Entry
                    </span>
                @endif
            @endauth
        </div>

        @if($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4">
                <ul class="list-disc list-inside text-xs text-red-700 font-medium">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-6">
            <form method="POST" action="{{ route('parts.update', $part) }}" enctype="multipart/form-data" class="space-y-6" id="partUpdateForm">
                @csrf
                @method('PUT')
                <input type="hidden" name="source" value="{{ request('source') }}">
                
                <!-- 2-Column Card Layout -->
                <div class="grid gap-8 md:grid-cols-2">

                    <!-- LEFT COLUMN -->
                    <div class="space-y-6">

                        <!-- Identification Card -->
                        <div class="bg-[#F8FAFC] rounded-2xl p-5 border border-[#E5E9F0] space-y-4">
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-1.5 h-4 bg-[#0B2B4A] rounded-full"></div>
                                <h2 class="text-[11px] font-bold text-[#0B2B4A] uppercase tracking-widest">Identification</h2>
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-[10px] font-bold text-[#4E5A66] uppercase tracking-tight ml-1" for="part_number">Part Number <span class="text-red-500">*</span></label>
                                <input type="text" id="part_number" name="part_number" value="{{ old('part_number', $part->part_number) }}" required maxlength="20" placeholder="e.g. ESP32-WROOM" class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all font-medium">
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-[10px] font-bold text-[#4E5A66] uppercase tracking-tight ml-1" for="name">Name <span class="text-red-500">*</span></label>
                                <input type="text" id="name" name="name" value="{{ old('name', $part->name) }}" required placeholder="e.g. WiFi Mini Module" class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all font-medium">
                            </div>
                            <div class="space-y-1.5 mt-4">
                                <label class="text-[10px] font-bold text-[#4E5A66] uppercase tracking-tight ml-1" for="subtitle">Subtitle <span class="text-red-500">*</span></label>
                                <input type="text" id="subtitle" name="subtitle" value="{{ old('subtitle', $part->subtitle) }}" required maxlength="40" placeholder="e.g. Subtitle text" class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all font-medium">
                            </div>
                        </div>

                        <!-- Description Card -->
                        <div class="bg-white rounded-2xl p-5 border border-[#E5E9F0] space-y-4 shadow-sm">
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-1.5 h-4 bg-[#10B981] rounded-full"></div>
                                <h2 class="text-[11px] font-bold text-[#0B2B4A] uppercase tracking-widest">Description <span class="text-[#9AA6B6] font-normal normal-case ml-1">(Optional)</span></h2>
                            </div>
                            <textarea id="description" name="description" rows="6" placeholder="Short description add..." class="w-full rounded-xl border border-[#E5E9F0] px-4 py-3 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all resize-none">{{ old('description', strip_tags($part->description ?? '')) }}</textarea>
                        </div>

                        <!-- Application Note Card -->
                        <div class="bg-white rounded-2xl p-5 border border-[#E5E9F0] shadow-sm">
                            <div class="flex items-center gap-2 mb-3">
                                <div class="w-1.5 h-4 bg-[#F59E0B] rounded-full"></div>
                                <h2 class="text-[11px] font-bold text-[#0B2B4A] uppercase tracking-widest">Application Note <span class="text-[#9AA6B6] font-normal normal-case ml-1">(Optional)</span></h2>
                            </div>
                            <textarea id="application_note" name="application_note" rows="3" placeholder="e.g. Commonly used in IoT gateway designs..." class="w-full rounded-xl border border-[#E5E9F0] px-4 py-3 text-sm text-[#0A1A25] placeholder:text-[#9AA6B6] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all resize-none">{{ old('application_note', $part->application_note ?? '') }}</textarea>
                        </div>

                    </div>{{-- end left col --}}

                    <!-- RIGHT COLUMN -->
                    <div class="space-y-6">

                        <!-- Classification Card -->
                        <div class="bg-[#F8FAFC] rounded-2xl p-5 border border-[#E5E9F0] space-y-4">
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-1.5 h-4 bg-[#3B82F6] rounded-full"></div>
                                <h2 class="text-[11px] font-bold text-[#0B2B4A] uppercase tracking-widest">Classification</h2>
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-[10px] font-bold text-[#4E5A66] uppercase tracking-tight ml-1" for="category_id">Category <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <select id="category_id" name="category_id" required class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 bg-white font-medium appearance-none">
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" @selected(old('category_id', $part->category_id) == $category->id)>{{ $category->display_name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg></div>
                                </div>
                            </div>
                            @if(auth()->user()->hasRole('admin'))
                            <div class="space-y-1.5">
                                <label class="text-[10px] font-bold text-[#4E5A66] uppercase tracking-tight ml-1" for="subcategory_id">Subcategory <span class="text-[#9AA6B6] font-normal normal-case">(Optional)</span></label>
                                <div class="relative">
                                    <select id="subcategory_id" name="subcategory_id" disabled class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 bg-white font-medium appearance-none disabled:bg-gray-100 disabled:text-gray-400">
                                        <option value="">Select category first...</option>
                                    </select>
                                    <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg></div>
                                </div>
                            </div>
                            @endif
                            <div class="space-y-1.5">
                                <label class="text-[10px] font-bold text-[#4E5A66] uppercase tracking-tight ml-1" for="tags_input">Tags</label>
                                <input type="text" id="tags_input" name="tags_input" value="{{ old('tags_input', implode(', ', $part->tags->pluck('name')->toArray())) }}" placeholder="e.g. sensor, i2c" class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all font-medium">
                            </div>
                        </div>

                        <!-- Manufacturers Card -->
                        <div class="bg-white rounded-2xl p-5 border border-[#E5E9F0] space-y-4 shadow-sm">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-2"><div class="w-1.5 h-4 bg-[#6366F1] rounded-full"></div><h2 class="text-[11px] font-bold text-[#0B2B4A] uppercase tracking-widest">Manufacturers</h2></div>
                                <button type="button" onclick="window.addManufacturerRow()" class="px-3 py-1 bg-white border border-[#E5E9F0] text-[10px] font-bold text-[#0B2B4A] rounded-lg hover:bg-gray-50 flex items-center gap-1.5 uppercase tracking-wider shadow-sm transition-all active:scale-95"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>Add</button>
                            </div>
                            <div id="manufacturers-container" class="space-y-2">
                                @php $manufacturersList = old('manufacturers', $part->partManufacturers->count() > 0 ? $part->partManufacturers->toArray() : [['manufacturer_name' => '', 'manufacturer_part_number' => '']]); @endphp
                                @foreach($manufacturersList as $index => $mfg)
                                <div class="flex gap-2" id="manufacturer-row-{{ $index }}">
                                    <input type="text" name="manufacturers[{{ $index }}][manufacturer_name]" value="{{ $mfg['manufacturer_name'] ?? '' }}" placeholder="Manufacturer" class="w-1/2 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs text-[#0A1A25] font-medium">
                                    <input type="text" name="manufacturers[{{ $index }}][manufacturer_part_number]" value="{{ $mfg['manufacturer_part_number'] ?? '' }}" placeholder="Part Number" class="flex-1 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs text-[#0A1A25] font-medium">
                                    <button type="button" onclick="removeRow('manufacturer-row-{{ $index }}')" class="text-red-300 hover:text-red-500 {{ $index===0?'opacity-50 cursor-not-allowed':'' }}" {{ $index===0?'disabled':'' }}><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Resources Card -->
                        <div class="bg-white rounded-2xl p-5 border border-[#E5E9F0] space-y-4 shadow-sm">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-2"><div class="w-1.5 h-4 bg-[#F59E0B] rounded-full"></div><h2 class="text-[11px] font-bold text-[#0B2B4A] uppercase tracking-widest">Resources</h2></div>
                                <button type="button" onclick="window.addResourceRow()" class="p-1 hover:bg-gray-50 rounded text-[#0B2B4A] transition-all active:scale-90"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg></button>
                            </div>
                            <div id="resources-container" class="space-y-2">
                                @php $resourcesList = old('app_resources', $part->partApplicationResources ? $part->partApplicationResources->toArray() : []); @endphp
                                @foreach($resourcesList as $index => $res)
                                <div class="flex gap-2" id="resource-row-{{ $index }}">
                                    <input type="text" name="app_resources[{{ $index }}][description]" value="{{ $res['description'] ?? '' }}" placeholder="Label" class="w-1/3 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs">
                                    <input type="url" name="app_resources[{{ $index }}][url]" value="{{ $res['url'] ?? '' }}" placeholder="https://..." class="flex-1 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs">
                                    <button type="button" onclick="removeRow('resource-row-{{ $index }}')" class="text-red-300 hover:text-red-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('reviewer'))
                        <!-- Vendors Card -->
                        <div class="bg-white rounded-2xl p-5 border border-[#E5E9F0] space-y-4 shadow-sm">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-2"><div class="w-1.5 h-4 bg-[#10B981] rounded-full"></div><h2 class="text-[11px] font-bold text-[#0B2B4A] uppercase tracking-widest">Vendors</h2></div>
                                <button type="button" onclick="window.addVendorListingRow()" class="p-1 hover:bg-gray-50 rounded text-[#0B2B4A] transition-all active:scale-90"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg></button>
                            </div>
                            <div id="vendor-listings-container" class="space-y-2">
                                @php
                                    $vendorListingsList = old('vendor_listings', $part->partVendors->map(fn ($pv) => [
                                        'id' => $pv->id,
                                        'name' => $pv->vendor_company_name ?: ($pv->vendor->name ?? ''),
                                        'url' => $pv->product_url ?? '',
                                    ])->values()->all());
                                    if (empty($vendorListingsList)) {
                                        $vendorListingsList = [['name' => '', 'url' => '']];
                                    }
                                @endphp
                                @foreach($vendorListingsList as $index => $vl)
                                <div class="flex gap-2" id="vendor-listing-row-{{ $index }}">
                                    @if(!empty($vl['id']))
                                        <input type="hidden" name="vendor_listings[{{ $index }}][id]" value="{{ $vl['id'] }}">
                                    @endif
                                    <input type="text" name="vendor_listings[{{ $index }}][name]" value="{{ $vl['name'] ?? '' }}" placeholder="Vendor name" class="w-1/3 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs">
                                    <input type="url" name="vendor_listings[{{ $index }}][url]" value="{{ $vl['url'] ?? '' }}" placeholder="https://..." class="flex-1 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs">
                                    <button type="button" onclick="removeRow('vendor-listing-row-{{ $index }}')" class="text-red-300 hover:text-red-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        @if(false) {{-- Project Codes hidden from admin CRUD --}}
                        <div class="bg-white rounded-2xl p-5 border border-[#E5E9F0] space-y-4 shadow-sm">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-2"><div class="w-1.5 h-4 bg-[#8B5CF6] rounded-full"></div><h2 class="text-[11px] font-bold text-[#0B2B4A] uppercase tracking-widest">Project Codes</h2></div>
                                <button type="button" onclick="window.addProjectCodeRow()" class="p-1 hover:bg-gray-50 rounded text-[#0B2B4A] transition-all active:scale-90"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg></button>
                            </div>
                            <div id="project-codes-container" class="space-y-2">
                                @php $projectCodesList = old('project_codes', $part->partProjectCodes ? $part->partProjectCodes->toArray() : []); @endphp
                                @foreach($projectCodesList as $index => $pc)
                                <div class="flex gap-2" id="project-code-row-{{ $index }}">
                                    <input type="text" name="project_codes[{{ $index }}][text]" value="{{ $pc['text'] ?? '' }}" placeholder="Text" class="w-1/3 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs">
                                    <input type="url" name="project_codes[{{ $index }}][link]" value="{{ $pc['link'] ?? '' }}" placeholder="https://..." class="flex-1 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs">
                                    <button type="button" onclick="removeRow('project-code-row-{{ $index }}')" class="text-red-300 hover:text-red-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Specs Card -->
                        <div class="bg-white rounded-2xl p-5 border border-[#E5E9F0] space-y-4 shadow-sm">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-2"><div class="w-1.5 h-4 bg-[#EC4899] rounded-full"></div><h2 class="text-[11px] font-bold text-[#0B2B4A] uppercase tracking-widest">Specs</h2></div>
                                <button type="button" onclick="window.addSpecRow()" class="p-1 hover:bg-gray-50 rounded text-[#0B2B4A] transition-all active:scale-90"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg></button>
                            </div>
                            <div id="specifications-container" class="space-y-2">
                                @php
                                    $specRows = old('specifications', []);
                                    if (!is_array($specRows) || empty($specRows)) {
                                        $specRows = [];
                                        $specText = old('specification', $part->specification);
                                        if (!empty($specText)) {
                                            $lines = preg_split('/[\n;]+/', strip_tags($specText));
                                            foreach ($lines as $line) {
                                                $line = trim($line);
                                                if ($line === '') continue;
                                                if (preg_match('/^(.+?)[:\-]\s*(.+)$/', $line, $m)) {
                                                    $specRows[] = ['key' => trim($m[1]), 'value' => trim($m[2])];
                                                }
                                            }
                                        }
                                    }
                                @endphp
                                @forelse($specRows as $index => $spec)
                                <div class="flex gap-2 items-center" id="spec-row-{{ $index }}">
                                    <input type="text" name="specifications[{{ $index }}][key]" value="{{ $spec['key'] ?? '' }}" placeholder="Key" class="w-1/2 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-[11px] font-semibold text-[#0B2B4A] bg-gray-50/50">
                                    <input type="text" name="specifications[{{ $index }}][value]" value="{{ $spec['value'] ?? '' }}" placeholder="Value" class="flex-1 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-[11px]">
                                    <button type="button" onclick="removeRow('spec-row-{{ $index }}')" class="text-red-300 hover:text-red-500 {{ $index===0?'opacity-50 cursor-not-allowed':'' }}" {{ $index===0?'disabled':'' }}><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                                </div>
                                @empty
                                <div class="flex gap-2 items-center" id="spec-row-0">
                                    <input type="text" name="specifications[0][key]" placeholder="Key" class="w-1/2 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-[11px] font-semibold text-[#0B2B4A] bg-gray-50/50">
                                    <input type="text" name="specifications[0][value]" placeholder="Value" class="flex-1 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-[11px]">
                                    <button type="button" onclick="removeRow('spec-row-0')" class="text-red-300 opacity-50 cursor-not-allowed" disabled><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                                </div>
                                @endforelse
                            </div>
                        </div>

                    </div>{{-- end right col --}}
                </div>{{-- end 2-col grid --}}

                <div>
                    <div class="flex items-center gap-2 mb-6 pb-3 border-b border-[#E5E9F0]">
                        <div class="w-1.5 h-4 bg-[#0B2B4A] rounded-full"></div>
                        <h2 class="text-[11px] font-bold text-[#0B2B4A] uppercase tracking-widest">Part Media &amp; Documents</h2>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Images with AlpineJS -->
                        <div x-data="imageUploader()" class="space-y-4">
                            <label class="text-[13px] font-medium text-[#4E5A66] uppercase tracking-tight block">Part Images <span class="text-red-500">*</span></label>
                            
                            <!-- Existing Images Grid -->
                            @if($part->partImages->count() > 0)
                                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Current Images</p>
                                <div class="grid grid-cols-3 sm:grid-cols-4 gap-3 mb-6">
                                    @foreach($part->partImages as $img)
                                        <div class="relative group aspect-square rounded-xl border border-[#E5E9F0] overflow-hidden bg-white shadow-sm ring-1 ring-black/5">
                                            <img src="{{ $img->image_url }}" loading="lazy" class="w-full h-full object-contain p-2">
                                            
                                            <!-- Status Badge -->
                                            @if($img->status === 'pending')
                                                <span class="absolute top-2 left-2 px-2 py-0.5 rounded-full bg-amber-100 text-amber-700 text-[10px] font-bold border border-amber-200">New</span>
                                            @endif

                                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                                                <button type="button" 
                                                        onclick="if(confirm('Delete this image permanently?')) { document.getElementById('delete-image-{{ $img->id }}').submit(); }"
                                                        class="bg-red-500 text-white p-2 rounded-lg shadow-lg hover:bg-red-600 transition-transform hover:scale-110 active:scale-95">
                                                     <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </div>
                                         </div>
                                    @endforeach
                                </div>
                            @endif
 
                            <!-- New Upload Section -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-gray-100">
                                
                                <!-- Local File Upload -->
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between">
                                        <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Upload Local Files</p>
                                        <span class="text-[10px] text-gray-400" x-text="localImages.length + '/5 files'"></span>
                                    </div>

                                    <!-- Drag & Drop Area -->
                                    <div class="relative group">
                                        <div class="border-2 border-dashed border-[#E5E9F0] rounded-2xl p-8 text-center hover:border-[#0B2B4A] hover:bg-blue-50/30 transition-all bg-gray-50/50 cursor-pointer relative overflow-hidden"
                                             :class="{'border-red-300 bg-red-50': error}">
                                            
                                            <input type="file" name="images[]" multiple accept="image/png, image/jpeg, image/jpg, image/webp"
                                                   class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                                   @change="handleFileSelect">
                                            
                                            <div class="pointer-events-none space-y-2">
                                                <div class="h-12 w-12 bg-white rounded-xl shadow-sm border border-gray-100 flex items-center justify-center mx-auto text-[#0B2B4A]">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                </div>
                                                <div>
                                                    <p class="text-sm font-bold text-[#0A1A25]">Click or Drag Images</p>
                                                    <p class="text-[10px] text-gray-500 mt-1">PNG, JPG, WEBP (Max 5MB)</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Error Message -->
                                    <div x-show="error" x-transition class="text-xs text-red-500 font-medium flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span x-text="error"></span>
                                    </div>

                                    <!-- Local Previews -->
                                    <div class="grid grid-cols-3 gap-3" x-show="localImages.length > 0">
                                        <template x-for="(img, index) in localImages" :key="index">
                                            <div class="relative aspect-square rounded-lg border border-gray-200 bg-white shadow-sm group">
                                                <img :src="img.url" class="w-full h-full object-contain p-1">
                                                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                                    <button type="button" @click="removeLocal(index)" class="text-white hover:text-red-400">
                                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                    </button>
                                                </div>
                                                <div class="absolute bottom-0 left-0 right-0 bg-white/90 text-[9px] truncate px-1 py-0.5 text-center text-gray-600 font-mono border-t border-gray-100" x-text="img.name"></div>
                                            </div>
                                        </template>
                                    </div>
                                </div>

                                <!-- External URLs -->
                                <div class="space-y-3">
                                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Add External Images</p>
                                    
                                    <div class="space-y-3">
                                        <template x-for="(urlObj, index) in externalUrls" :key="index">
                                            <div class="flex gap-3 items-start">
                                                <!-- Preview -->
                                                <div class="w-10 h-10 flex-shrink-0 bg-gray-50 border border-gray-200 rounded-lg overflow-hidden flex items-center justify-center">
                                                    <template x-if="isValidUrl(urlObj.value)">
                                                        <img :src="urlObj.value" class="w-full h-full object-cover" onerror="this.src='/images/placeholder-broken.png'; this.classList.add('opacity-50')">
                                                    </template>
                                                    <template x-if="!isValidUrl(urlObj.value)">
                                                        <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                                                    </template>
                                                </div>
                                                
                                                <!-- Input -->
                                                <div class="flex-1">
                                                    <div class="flex gap-2">
                                                        <input type="url" name="image_urls[]" x-model="urlObj.value" placeholder="https://example.com/image.jpg"
                                                               class="w-full rounded-lg border border-[#E5E9F0] px-3 py-2 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all font-medium h-10">
                                                        <button type="button" @click="removeExternal(index)" class="w-10 h-10 flex items-center justify-center rounded-lg border border-red-100 text-red-500 hover:bg-red-50 hover:border-red-200 transition">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                        
                                        <button type="button" @click="addExternal()" class="w-full py-2 border border-dashed border-gray-300 rounded-lg text-xs font-bold text-gray-500 hover:text-[#0B2B4A] hover:border-[#0B2B4A] hover:bg-gray-50 transition flex items-center justify-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                            Add Another URL
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- AlpineJS Script for Image Logic -->
                        <script>
                            function imageUploader() {
                                return {
                                    localImages: [],
                                    externalUrls: [{ value: '' }],
                                    error: null,

                                    handleFileSelect(event) {
                                        this.error = null;
                                        const files = Array.from(event.target.files);
                                        const maxFiles = 5;
                                        const maxSize = 5 * 1024 * 1024; // 5MB

                                        if (this.localImages.length + files.length > maxFiles) {
                                            this.error = `Maximum ${maxFiles} images allowed.`;
                                            event.target.value = '';
                                            return;
                                        }

                                        const readFile = (file) => {
                                            return new Promise((resolve) => {
                                                if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                                                    this.error = 'Only JPG, PNG, and WEBP files allowed.';
                                                    resolve(null); return;
                                                }
                                                if (file.size > maxSize) {
                                                    this.error = 'File size must be less than 5MB.';
                                                    resolve(null); return;
                                                }
                                                const reader = new FileReader();
                                                reader.onload = (e) => resolve({
                                                    url: e.target.result,
                                                    name: file.name,
                                                    file: file
                                                });
                                                reader.readAsDataURL(file);
                                            });
                                        };

                                        Promise.all(files.map(file => readFile(file))).then(items => {
                                            items.forEach(item => { if (item) this.localImages.push(item); });
                                            this.updateFileInput(event.target);
                                        });
                                    },

                                    removeLocal(index) {
                                        this.localImages.splice(index, 1);
                                        const input = document.querySelector('input[name="images[]"]');
                                        if (input) this.updateFileInput(input);
                                    },

                                    updateFileInput(input) {
                                        const dt = new DataTransfer();
                                        this.localImages.forEach(imgObj => {
                                            if (imgObj.file) dt.items.add(imgObj.file);
                                        });
                                        input.files = dt.files;
                                    },

                                    addExternal() {
                                        this.externalUrls.push({ value: '' });
                                    },

                                    removeExternal(index) {
                                        this.externalUrls.splice(index, 1);
                                    },

                                    isValidUrl(string) {
                                        try {
                                            new URL(string);
                                            return string.match(/\.(jpeg|jpg|gif|png|webp)$/) != null;
                                        } catch (_) {
                                            return false;
                                        }
                                    }
                                }
                            }
                        </script>

                        <!-- Datasheets & Technical Documents (name + link, multiple) -->
                        <div class="space-y-3">
                            <label class="text-[13px] font-medium text-[#4E5A66] uppercase tracking-tight block">Datasheets & Technical Documents <span class="text-[#9AA6B6] font-normal">(multiple allowed)</span></label>
                            <!-- Existing link entries -->
                            <div id="datasheets-container" class="space-y-3">
                                @php
                                    $datasheetsList = old('datasheets', $part->partDatasheets->count() > 0 ? $part->partDatasheets->toArray() : []);
                                @endphp
                                @foreach($datasheetsList as $index => $ds)
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 p-3 bg-gray-50 rounded-lg border border-gray-200" id="datasheet-row-{{ $index }}">
                                        <div class="space-y-1">
                                            <label class="text-[11px] font-semibold text-gray-500 uppercase">Name</label>
                                            <input type="text" name="datasheets[{{ $index }}][source_name]" value="{{ $ds['source_name'] ?? '' }}" required placeholder="e.g. Manufacturer PDF"
                                                   class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm">
                                        </div>
                                        <div class="space-y-1 relative">
                                            <label class="text-[11px] font-semibold text-gray-500 uppercase">URL / Link</label>
                                            <div class="flex gap-2">
                                                <input type="url" name="datasheets[{{ $index }}][url]" value="{{ $ds['url'] ?? '' }}" required placeholder="https://..."
                                                       class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm">
                                                <button type="button" onclick="removeRow('datasheet-row-{{ $index }}')" class="text-red-500 hover:text-red-700">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" onclick="addDatasheetRow()" class="mt-2 text-xs font-bold text-[#0B2B4A] hover:underline flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                Add Document Link
                            </button>

                            <!-- Legacy File Uploads -->
                            @if($part->partFiles->where('type', 'datasheet')->count() > 0)
                                <div class="mt-6 pt-6 border-t border-gray-100">
                                    <label class="text-[11px] font-bold text-gray-400 uppercase mb-2 block">Legacy Uploaded Files</label>
                                    <div class="space-y-2">
                                        @foreach($part->partFiles->where('type', 'datasheet') as $file)
                                            <div class="flex items-center justify-between p-2 bg-white border border-[#E5E9F0] rounded-lg">
                                                <div class="flex items-center gap-2 truncate">
                                                    <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"/><path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd"/></svg>
                                                    <span class="text-xs font-medium text-[#0A1A25] truncate">{{ $file->original_name }}</span>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <button type="button" 
                                                            onclick="if(confirm('Delete permanent?')) { document.getElementById('delete-file-{{ $file->id }}').submit(); }"
                                                            class="text-red-500 hover:text-red-600 p-1">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row justify-end gap-3 pt-8 !mt-12 border-t border-[#E5E9F0]">
                    <a href="{{ $part->full_url }}"
                            class="px-8 py-3 bg-white border border-[#E5E9F0] text-[#4E5A66] text-xs font-bold rounded-xl hover:bg-gray-50 transition shadow-sm text-center uppercase tracking-widest">
                        Cancel
                    </a>
                    <button type="submit" id="updateBtn"
                            class="px-10 py-3 bg-[#0B2B4A] text-white text-xs font-bold rounded-xl hover:bg-[#081f35] transition shadow-lg shadow-blue-900/10 active:scale-95 uppercase tracking-widest">
                        Update Part Entry
                    </button>
                </div>
            </form>
        </div>

        <!-- Success Toast -->
        @if(session('success'))
            <div id="successToast" class="fixed top-4 right-4 z-50 flex items-center gap-3 bg-green-600 text-white px-5 py-3 rounded-xl shadow-lg text-sm font-medium transition-all" style="animation: slideIn 0.3s ease-out;">
                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                {{ session('success') }}
            </div>
            <style>@keyframes slideIn { from { opacity: 0; transform: translateX(40px); } to { opacity: 1; transform: translateX(0); } }</style>
            <script>setTimeout(function(){ var t=document.getElementById('successToast'); if(t) { t.style.transition='opacity 0.5s'; t.style.opacity='0'; setTimeout(function(){ t.remove(); }, 500); } }, 4000);</script>
        @endif
    </div>
    @foreach($part->partImages as $img)
        <form id="delete-image-{{ $img->id }}" action="{{ route('parts.images.delete', ['partId' => $part->id, 'imageId' => $img->id]) }}" method="POST" style="display: none;">
            @csrf @method('DELETE')
        </form>
    @endforeach

    @foreach($part->partFiles->where('type', 'datasheet') as $file)
        <form id="delete-file-{{ $file->id }}" method="POST" action="{{ route('parts.files.delete', ['part' => $part, 'file' => $file]) }}" style="display: none;">
            @csrf @method('DELETE')
        </form>
    @endforeach

    @push('scripts')
    <script>
        // Global row counters
        let mfgCount = {{ count($manufacturersList) }};
        let resCount = {{ count($resourcesList) }};
        let vendorListingCount = {{ (auth()->user()->hasRole('admin') || auth()->user()->hasRole('reviewer')) ? count($vendorListingsList ?? [['name' => '', 'url' => '']]) : 0 }};
        let pcCount = {{ count($projectCodesList ?? []) }};
        let dsCount = {{ count($datasheetsList) }};
        let urlImgCount = 1;
        let specCount = {{ count($specRows ?? []) }};
        if (specCount < 1) specCount = 1;

        // Helper to generic repeatable rows
        function createRow(type, index) {
            if(type === 'manufacturer') {
                return `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 p-3 bg-gray-50 rounded-lg border border-gray-200" id="manufacturer-row-${index}">
                    <div class="space-y-1">
                        <label class="text-[11px] font-semibold text-gray-500 uppercase">Manufacturer</label>
                        <input type="text" name="manufacturers[${index}][manufacturer_name]" placeholder="e.g. Texas Instruments"
                               class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm">
                    </div>
                    <div class="space-y-1 relative">
                        <label class="text-[11px] font-semibold text-gray-500 uppercase">Part Number</label>
                        <div class="flex gap-2">
                            <input type="text" name="manufacturers[${index}][manufacturer_part_number]" placeholder="e.g. SN74HC00N"
                                   class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm">
                            <button type="button" onclick="removeRow('manufacturer-row-${index}')" class="text-red-500 hover:text-red-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                    </div>
                </div>`;
            } else if (type === 'resource') {
                 return `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 p-3 bg-gray-50 rounded-lg border border-gray-200" id="resource-row-${index}">
                    <div class="space-y-1">
                        <label class="text-[11px] font-semibold text-gray-500 uppercase">Name</label>
                        <input type="text" name="app_resources[${index}][description]" required placeholder="e.g. Guide"
                               class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm">
                    </div>
                    <div class="space-y-1 relative">
                        <label class="text-[11px] font-semibold text-gray-500 uppercase">URL / Link</label>
                        <div class="flex gap-2">
                            <input type="url" name="app_resources[${index}][url]" required placeholder="https://..."
                                   class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm">
                            <button type="button" onclick="removeRow('resource-row-${index}')" class="text-red-500 hover:text-red-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                    </div>
                </div>`;
            } else if (type === 'vendor_listing') {
                return `
                <div class="flex gap-2" id="vendor-listing-row-${index}">
                    <input type="text" name="vendor_listings[${index}][name]" placeholder="Vendor name"
                           class="w-1/3 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs">
                    <input type="url" name="vendor_listings[${index}][url]" placeholder="https://..."
                           class="flex-1 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs">
                    <button type="button" onclick="removeRow('vendor-listing-row-${index}')" class="text-red-300 hover:text-red-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </div>`;
            } else if (type === 'project_code') {
                 return `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 p-3 bg-gray-50 rounded-lg border border-gray-200" id="project-code-row-${index}">
                    <div class="space-y-1">
                        <label class="text-[11px] font-semibold text-gray-500 uppercase">Text</label>
                        <input type="text" name="project_codes[${index}][text]" required placeholder="e.g. GitHub Repository"
                               class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm">
                    </div>
                    <div class="space-y-1 relative">
                        <label class="text-[11px] font-semibold text-gray-500 uppercase">URL / Link</label>
                        <div class="flex gap-2">
                            <input type="url" name="project_codes[${index}][link]" required placeholder="https://..."
                                   class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm">
                            <button type="button" onclick="removeRow('project-code-row-${index}')" class="text-red-500 hover:text-red-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                    </div>
                </div>`;
            } else if (type === 'datasheet') {
                return `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 p-3 bg-gray-50 rounded-lg border border-gray-200" id="datasheet-row-${index}">
                    <div class="space-y-1">
                        <label class="text-[11px] font-semibold text-gray-500 uppercase">Name</label>
                        <input type="text" name="datasheets[${index}][source_name]" required placeholder="e.g. Manufacturer PDF"
                               class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm">
                    </div>
                    <div class="space-y-1 relative">
                        <label class="text-[11px] font-semibold text-gray-500 uppercase">URL / Link</label>
                        <div class="flex gap-2">
                            <input type="url" name="datasheets[${index}][url]" required placeholder="https://..."
                                   class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm">
                            <button type="button" onclick="removeRow('datasheet-row-${index}')" class="text-red-500 hover:text-red-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                    </div>
                </div>`;
            } else if (type === 'specification') {
                return `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 p-3 bg-gray-50 rounded-lg border border-gray-200" id="spec-row-${index}">
                    <div class="space-y-1">
                        <label class="text-[11px] font-semibold text-gray-500 uppercase">Key</label>
                        <input type="text" name="specifications[${index}][key]" placeholder="e.g. Board Type"
                               class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm">
                    </div>
                    <div class="space-y-1 relative">
                        <label class="text-[11px] font-semibold text-gray-500 uppercase">Value</label>
                        <div class="flex gap-2">
                            <input type="text" name="specifications[${index}][value]" placeholder="e.g. Uno With Cable"
                                   class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm">
                            <button type="button" onclick="removeRow('spec-row-${index}')" class="text-red-500 hover:text-red-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                    </div>
                </div>`;
            } else if (type === 'image_url') {
                return `
                <div class="flex gap-2" id="image-url-row-${index}">
                    <input type="url" name="image_urls[]" placeholder="https://example.com/image.jpg"
                           class="w-full rounded-lg border border-[#E5E9F0] px-3 py-2 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all font-medium">
                    <button type="button" onclick="removeRow('image-url-row-${index}')" class="text-red-500 hover:text-red-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                    </button>
                </div>`;
            }
        }

        // Row management functions
        window.addManufacturerRow = function() {
            const container = document.getElementById('manufacturers-container');
            if (container) container.insertAdjacentHTML('beforeend', createRow('manufacturer', mfgCount++));
        }

        window.addResourceRow = function() {
            const container = document.getElementById('resources-container');
            if (container) container.insertAdjacentHTML('beforeend', createRow('resource', resCount++));
        }

        window.addVendorListingRow = function() {
            const container = document.getElementById('vendor-listings-container');
            if (container) container.insertAdjacentHTML('beforeend', createRow('vendor_listing', vendorListingCount++));
        }

        window.addProjectCodeRow = function() {
            const container = document.getElementById('project-codes-container');
            if (container) container.insertAdjacentHTML('beforeend', createRow('project_code', pcCount++));
        }

        window.addDatasheetRow = function() {
            const container = document.getElementById('datasheets-container');
            if (container) container.insertAdjacentHTML('beforeend', createRow('datasheet', dsCount++));
        }

        window.addImageUrlRow = function() {
            const container = document.getElementById('image-urls-container');
            if (container) container.insertAdjacentHTML('beforeend', createRow('image_url', urlImgCount++));
        }

        window.addSpecRow = function() {
            const container = document.getElementById('specifications-container');
            if (container) container.insertAdjacentHTML('beforeend', createRow('specification', specCount++));
        }

        window.removeRow = function(id) {
            const el = document.getElementById(id);
            if (el) el.remove();
        }

        window.previewImages = function(input) {
             const container = document.getElementById('image-preview');
             if (!container) return;
             container.innerHTML = '';
             if (input.files && input.files.length > 0) {
                 container.classList.remove('hidden');
                 Array.from(input.files).forEach(file => {
                     const reader = new FileReader();
                     reader.onload = (e) => {
                         const div = document.createElement('div');
                         div.className = 'relative aspect-square rounded-xl border border-[#E5E9F0] overflow-hidden bg-white shadow-sm group hover:border-[#0B2B4A] transition-all';
                         const img = document.createElement('img');
                         img.src = e.target.result;
                         img.className = 'w-full h-full object-contain p-2';
                         div.appendChild(img);
                         container.appendChild(div);
                     }
                     reader.readAsDataURL(file);
                 });
             } else {
                 container.classList.add('hidden');
             }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('partUpdateForm');
            if (form) {
                form.addEventListener('submit', (e) => {
                    if (!form.checkValidity()) {
                        return;
                    }
                    const btn = document.getElementById('updateBtn');
                    if (btn) {
                        btn.disabled = true;
                        btn.innerHTML = '<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Updating...';
                    }
                });
            }

            // Dynamic Subcategory Loading
            const categorySelect = document.getElementById('category_id');
            const subcategorySelect = document.getElementById('subcategory_id');
            const oldSubcategoryId = "{{ old('subcategory_id', $part->subcategory_id) }}";

            async function loadSubcategories(categoryId, selectedId = null) {
                if (!subcategorySelect) return;
                
                if (!categoryId) {
                    subcategorySelect.innerHTML = '<option value="">Select category first...</option>';
                    subcategorySelect.disabled = true;
                    return;
                }

                subcategorySelect.disabled = true;
                subcategorySelect.innerHTML = '<option value="">Loading...</option>';

                try {
                    const response = await fetch(`/admin/api/categories/${categoryId}/subcategories`);
                    if (!response.ok) throw new Error('Failed to load subcategories');
                    
                    const subcategories = await response.json();
                    
                    if (subcategories.length === 0) {
                        subcategorySelect.innerHTML = '<option value="">No subcategories found</option>';
                    } else {
                        subcategorySelect.innerHTML = '<option value="">Select subcategory...</option>';
                        subcategories.forEach(sub => {
                            const option = document.createElement('option');
                            option.value = sub.id;
                            // Show Code - Name if long_name exists, else just Name
                            const label = sub.long_name ? `${sub.name} - ${sub.long_name}` : sub.name;
                            option.textContent = label;
                            if (selectedId && String(sub.id) === String(selectedId)) {
                                option.selected = true;
                            }
                            subcategorySelect.appendChild(option);
                        });
                        subcategorySelect.disabled = false;
                    }
                } catch (error) {
                    console.error(error);
                    subcategorySelect.innerHTML = '<option value="">Error loading subcategories</option>';
                    subcategorySelect.disabled = false; // Re-enable on error to allow manual fix if needed or just clear
                }
            }

            if (categorySelect && subcategorySelect) {
                categorySelect.addEventListener('change', function() {
                    loadSubcategories(this.value);
                });

                // Initial load
                if (categorySelect.value) {
                    loadSubcategories(categorySelect.value, oldSubcategoryId);
                }
            }

            if (categorySelect && subcategorySelect) {
                categorySelect.addEventListener('change', function() {
                    loadSubcategories(this.value);
                });

                // Initial load if value exists
                if (categorySelect.value) {
                    loadSubcategories(categorySelect.value, oldSubcategoryId);
                }
            }
        });
    </script>
    @endpush
</x-app-layout>
