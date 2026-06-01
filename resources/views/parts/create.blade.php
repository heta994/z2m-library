<x-app-layout title="Add New Part">
    <div class="max-w-7xl mx-auto px-4 py-6">
        <!-- Back Link & Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                @auth
                    @if(auth()->user()->hasRole('admin'))
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-sm text-[#0B2B4A] hover:text-[#0a2340] font-bold transition mb-4 group">
                            <svg class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                            Back to Admin Dashboard
                        </a>
                    @elseif(auth()->user()->hasRole('vendor'))
                        <a href="{{ route('vendor.dashboard') }}" class="inline-flex items-center gap-2 text-sm text-[#0B2B4A] hover:text-[#0a2340] font-bold transition mb-4 group">
                            <svg class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                            Back to Vendor Dashboard
                        </a>
                    @endif
                @endauth

                <h1 class="text-3xl sm:text-5xl md:text-7xl font-black text-[#0A1A25] tracking-tighter leading-none mb-2 uppercase">
                    Add New Part
                </h1>
                <div class="flex items-center gap-3">
                    <span class="text-xl md:text-2xl text-[#4E5A66] font-semibold tracking-tight">Global Database Entry</span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#EAF3FF] text-[#0B2B4A] uppercase tracking-wider">Standardized Mode</span>
                </div>
            </div>
            <span class="hidden md:inline-flex items-center gap-1.5 px-3 py-1 text-xs font-bold text-blue-700 bg-blue-50 rounded-lg border border-blue-200">
                <span class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse"></span> Draft Mode
            </span>
        </div>

        @if($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4 text-xs font-medium text-red-700">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-6">
            <form method="POST" action="{{ route('parts.store') }}" enctype="multipart/form-data" class="space-y-6" id="partForm">
                @csrf
                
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
                                <input type="text" id="part_number" name="part_number" value="{{ old('part_number') }}" required maxlength="20" placeholder="e.g. ESP32-WROOM" class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all font-medium">
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-[10px] font-bold text-[#4E5A66] uppercase tracking-tight ml-1" for="name">Name <span class="text-red-500">*</span></label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="e.g. WiFi Mini Module" class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all font-medium">
                            </div>
                            <div class="space-y-1.5 mt-4">
                                <label class="text-[10px] font-bold text-[#4E5A66] uppercase tracking-tight ml-1" for="subtitle">Subtitle <span class="text-red-500">*</span></label>
                                <input type="text" id="subtitle" name="subtitle" value="{{ old('subtitle') }}" required maxlength="40" placeholder="e.g. Subtitle text" class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all font-medium">
                            </div>
                        </div>

                        <!-- Description Card -->
                        <div class="bg-white rounded-2xl p-5 border border-[#E5E9F0] space-y-4 shadow-sm">
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-1.5 h-4 bg-[#10B981] rounded-full"></div>
                                <h2 class="text-[11px] font-bold text-[#0B2B4A] uppercase tracking-widest">Description <span class="text-[#9AA6B6] font-normal normal-case ml-1">(Optional)</span></h2>
                            </div>
                            <textarea id="description" name="description" rows="6" placeholder="Provide a detailed description..." class="w-full rounded-xl border border-[#E5E9F0] px-4 py-3 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all resize-none">{{ old('description') }}</textarea>
                        </div>

                        <!-- Application Note Card -->
                        <div class="bg-white rounded-2xl p-5 border border-[#E5E9F0] shadow-sm">
                            <div class="flex items-center gap-2 mb-3">
                                <div class="w-1.5 h-4 bg-[#F59E0B] rounded-full"></div>
                                <h2 class="text-[11px] font-bold text-[#0B2B4A] uppercase tracking-widest">Application Note <span class="text-[#9AA6B6] font-normal normal-case ml-1">(Optional)</span></h2>
                            </div>
                            <textarea id="application_note" name="application_note" rows="3" placeholder="e.g. Commonly used in IoT gateway designs..." class="w-full rounded-xl border border-[#E5E9F0] px-4 py-3 text-sm text-[#0A1A25] placeholder:text-[#9AA6B6] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all resize-none">{{ old('application_note') }}</textarea>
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
                                    <select id="category_id" name="category_id" required class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 bg-white font-medium">
                                        <option value="">Select category...</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->display_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            @if(auth()->user()->hasRole('admin'))
                            <div class="space-y-1.5">
                                <label class="text-[10px] font-bold text-[#4E5A66] uppercase tracking-tight ml-1" for="subcategory_id">Subcategory <span class="text-[#9AA6B6] font-normal normal-case">(Optional)</span></label>
                                <div class="relative">
                                    <select id="subcategory_id" name="subcategory_id" disabled class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 bg-white font-medium disabled:bg-gray-100 disabled:text-gray-400">
                                        <option value="">Select category first...</option>
                                    </select>
                                </div>
                            </div>
                            @endif
                            <div class="space-y-1.5">
                                <label class="text-[10px] font-bold text-[#4E5A66] uppercase tracking-tight ml-1" for="tags_input">Tags <span class="text-[#9AA6B6] font-normal normal-case">(Optional)</span></label>
                                <input type="text" id="tags_input" name="tags_input" value="{{ old('tags_input') }}" placeholder="e.g. sensor, i2c" class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all font-medium">
                            </div>
                        </div>

                        <!-- Manufacturers Card -->
                        <div class="bg-white rounded-2xl p-5 border border-[#E5E9F0] space-y-4 shadow-sm">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-2"><div class="w-1.5 h-4 bg-[#6366F1] rounded-full"></div><h2 class="text-[11px] font-bold text-[#0B2B4A] uppercase tracking-widest">Manufacturers</h2></div>
                                <button type="button" onclick="window.addManufacturerRow()" class="px-3 py-1 bg-white border border-[#E5E9F0] text-[10px] font-bold text-[#0B2B4A] rounded-lg hover:bg-gray-50 flex items-center gap-1.5 uppercase tracking-wider shadow-sm transition-all active:scale-95"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>Add</button>
                            </div>
                            <div id="manufacturers-container" class="space-y-2">
                                @php $manufacturersList = old('manufacturers', [['manufacturer_name' => '', 'manufacturer_part_number' => '']]); @endphp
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
                                @php $resourcesList = old('app_resources', [['description' => '', 'url' => '']]); @endphp
                                @foreach($resourcesList as $index => $res)
                                <div class="flex gap-2" id="resource-row-{{ $index }}">
                                    <input type="text" name="app_resources[{{ $index }}][description]" value="{{ $res['description'] ?? '' }}" placeholder="Label" class="w-1/3 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs">
                                    <input type="url" name="app_resources[{{ $index }}][url]" value="{{ $res['url'] ?? '' }}" placeholder="https://..." class="flex-1 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs">
                                    <button type="button" onclick="removeRow('resource-row-{{ $index }}')" class="text-red-300 hover:text-red-500 {{ $index===0?'opacity-50 cursor-not-allowed':'' }}" {{ $index===0?'disabled':'' }}><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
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
                                @php $vendorListingsList = old('vendor_listings', [['name' => '', 'url' => '']]); @endphp
                                @foreach($vendorListingsList as $index => $vl)
                                <div class="flex gap-2" id="vendor-listing-row-{{ $index }}">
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
                                @php $projectCodesList = old('project_codes', []); @endphp
                                @foreach($projectCodesList as $index => $pc)
                                <div class="flex gap-2" id="project-code-row-{{ $index }}">
                                    <input type="text" name="project_codes[{{ $index }}][text]" value="{{ $pc['text'] ?? '' }}" placeholder="Text" class="w-1/3 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs text-[#0A1A25]">
                                    <input type="url" name="project_codes[{{ $index }}][link]" value="{{ $pc['link'] ?? '' }}" placeholder="https://..." class="flex-1 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs text-[#0A1A25]">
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
                                @php $specRows = old('specifications', [['key' => '', 'value' => '']]); @endphp
                                @foreach($specRows as $index => $spec)
                                <div class="flex gap-2 items-center" id="spec-row-{{ $index }}">
                                    <input type="text" name="specifications[{{ $index }}][key]" value="{{ $spec['key'] ?? '' }}" placeholder="Key" class="w-1/2 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-[11px] font-semibold text-[#0B2B4A] bg-gray-50/50">
                                    <input type="text" name="specifications[{{ $index }}][value]" value="{{ $spec['value'] ?? '' }}" placeholder="Value" class="flex-1 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-[11px]">
                                    <button type="button" onclick="removeRow('spec-row-{{ $index }}')" class="text-red-300 hover:text-red-500 {{ $index===0?'opacity-50 cursor-not-allowed':'' }}" {{ $index===0?'disabled':'' }}><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                                </div>
                                @endforeach
                            </div>
                        </div>

                    </div>{{-- end right col --}}
                </div>{{-- end 2-col grid --}}

                <!-- Section 4: Media & Datasheet -->
                <div>
                    <div class="flex items-center gap-2 mb-6 pb-3 border-b border-[#E5E9F0]">
                        <div class="w-1.5 h-4 bg-[#0B2B4A] rounded-full"></div>
                        <h2 class="text-[11px] font-bold text-[#0B2B4A] uppercase tracking-widest">Part Media &amp; Documents</h2>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        
                        <!-- Images Section (AlpineJS) -->
                        <div x-data="imageUploader()" class="space-y-4">
                            <div class="flex items-center justify-between">
                                <label class="text-[13px] font-medium text-[#4E5A66] uppercase tracking-tight">Part Images <span class="text-red-500">*</span></label>
                                <span class="text-[10px] font-bold text-[#9AA6B6] uppercase tracking-widest" x-text="localImages.length + '/5 files'"></span>
                            </div>

                            <!-- Upload Area -->
                            <div class="relative group">
                                <div class="border-2 border-dashed border-[#E5E9F0] rounded-2xl p-8 text-center hover:border-[#0B2B4A] hover:bg-blue-50/30 transition-all bg-gray-50/50 cursor-pointer relative overflow-hidden"
                                     :class="{'border-red-300 bg-red-50': error}">
                                    
                                    <input type="file" name="images[]" multiple accept="image/png, image/jpeg, image/jpg, image/webp"
                                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                           @change="handleFileSelect">
                                    
                                    <div class="pointer-events-none space-y-2">
                                        <div class="h-12 w-12 bg-white rounded-xl shadow-sm border border-gray-100 flex items-center justify-center mx-auto text-[#0B2B4A] group-hover:scale-110 transition-transform">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-[#0A1A25]">Click or Drag Images</p>
                                            <p class="text-[10px] text-gray-500 mt-1 uppercase tracking-wide font-medium">PNG, JPG, WEBP • Max 5MB Each</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Local Previews Grid -->
                            <div class="grid grid-cols-3 sm:grid-cols-4 gap-3 min-h-[100px] border border-dashed border-[#E5E9F0] p-3 rounded-xl bg-[#F8FAFC]/50 mt-4" 
                                 x-show="localImages.length > 0 || externalUrls.some(u => u.value)">
                                
                                <!-- Local Files -->
                                <template x-for="(img, index) in localImages" :key="index">
                                    <div class="relative aspect-square rounded-xl border border-white overflow-hidden bg-white shadow-sm ring-1 ring-black/5 group">
                                        <img :src="img.url" class="w-full h-full object-contain p-2">
                                        <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                            <button type="button" @click="removeLocal(index)" class="bg-red-500 text-white p-2 rounded-lg hover:bg-red-600 shadow-lg">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            </button>
                                        </div>
                                    </div>
                                </template>

                                <!-- External URLs Preview -->
                                <template x-for="(urlObj, index) in externalUrls" :key="index">
                                    <div x-show="isValidUrl(urlObj.value)" class="relative aspect-square rounded-xl border border-white overflow-hidden bg-white shadow-sm ring-1 ring-black/5 group">
                                        <img :src="urlObj.value" class="w-full h-full object-contain p-2" onerror="this.onerror=null;this.src='{{ asset('storage/z2m-logo/fevicon.jpg') }}'">
                                        <div class="absolute top-1 right-1 px-1.5 py-0.5 bg-blue-500 text-white text-[8px] font-bold rounded uppercase">URL</div>
                                    </div>
                                </template>
                            </div>

                            <!-- URL Inputs -->
                            <div class="space-y-3 mt-4 pt-4 border-t border-gray-100">
                                <label class="text-[11px] font-bold text-[#4E5A66] uppercase tracking-wider block">Add External URLs</label>
                                <div class="space-y-2">
                                    <template x-for="(urlObj, index) in externalUrls" :key="index">
                                        <div class="flex gap-2">
                                            <input type="url" name="image_urls[]" x-model="urlObj.value" placeholder="https://..."
                                                   class="flex-1 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs font-medium">
                                            <button type="button" @click="removeExternal(index)" class="text-red-400 hover:text-red-600 transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            </button>
                                        </div>
                                    </template>
                                    <button type="button" @click="addExternal()" class="text-[10px] font-bold text-[#0B2B4A] hover:underline uppercase tracking-widest">+ Add URL</button>
                                </div>
                            </div>
                        </div>

                        <!-- Technical Docs Section -->
                        <div class="space-y-6">
                            <!-- Link-based Docs -->
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <label class="text-[13px] font-medium text-[#4E5A66] uppercase tracking-tight">Datasheets (URLs)</label>
                                    <button type="button" onclick="addDatasheetRow()" class="text-xs font-bold text-[#0B2B4A] hover:underline uppercase tracking-wider">Add Link</button>
                                </div>
                                <div id="datasheets-container" class="space-y-3">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 p-3 bg-gray-50 rounded-lg border border-gray-200 shadow-sm" id="datasheet-row-0">
                                        <input type="text" name="datasheets[0][source_name]" placeholder="e.g. Manufacturer PDF"
                                               class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-xs">
                                        <div class="flex gap-2">
                                            <input type="url" name="datasheets[0][url]" placeholder="https://..."
                                                   class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-xs">
                                            <button type="button" onclick="removeRow('datasheet-row-0')" class="text-red-500 hover:text-red-700 opacity-50 transition cursor-not-allowed disabled" disabled>
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Local File Uploads (PDF/Word) -->
                            <div class="space-y-4 pt-6 border-t border-gray-100">
                                <label class="text-[13px] font-medium text-[#4E5A66] uppercase tracking-tight block">Datasheets (PDF/Word)</label>
                                <div class="relative group">
                                    <div class="border-2 border-dashed border-[#E5E9F0] rounded-xl p-6 text-center hover:border-blue-400 hover:bg-blue-50/20 transition-all bg-gray-50/30 cursor-pointer overflow-hidden flex items-center justify-center gap-3">
                                        <input type="file" name="files[]" multiple accept=".pdf,.doc,.docx" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" onchange="previewUploadFiles(this)">
                                        <div class="pointer-events-none flex items-center justify-center gap-2">
                                            <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center text-blue-600">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                                            </div>
                                            <p class="text-[11px] font-bold text-[#0A1A25] uppercase tracking-wider">Select Files (PDF, DOC)</p>
                                        </div>
                                    </div>
                                </div>
                                <div id="file-upload-backlog" class="grid grid-cols-1 gap-2"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Footer -->
                <div class="flex flex-col sm:flex-row justify-end gap-3 pt-8 !mt-12 border-t border-[#E5E9F0]">
                    <button type="button" onclick="window.history.back()"
                            class="px-8 py-3 bg-white border border-[#E5E9F0] text-[#4E5A66] text-xs font-bold rounded-xl hover:bg-gray-50 transition shadow-sm uppercase tracking-widest">
                        Cancel
                    </button>
                    <button type="submit" id="submitBtn"
                            class="px-10 py-3 bg-[#0B2B4A] text-white text-xs font-bold rounded-xl hover:bg-[#081f35] transition shadow-lg shadow-blue-900/10 active:scale-95 uppercase tracking-widest">
                        Submit Entry
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        let mfgCount = 1;
        let resCount = 1;
        let vendorListingCount = {{ (auth()->user()->hasRole('admin') || auth()->user()->hasRole('reviewer')) ? count($vendorListingsList ?? [['name' => '', 'url' => '']]) : 0 }};
        let pcCount = {{ count($projectCodesList ?? []) }};
        let dsCount = 1;
        let specCount = 1;

        function createRow(type, index) {
            if(type === 'manufacturer') {
                return `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 p-3 bg-gray-50 rounded-lg border border-gray-200 shadow-sm" id="manufacturer-row-${index}">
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
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2 p-3 bg-gray-50 rounded-lg border border-gray-200" id="resource-row-${index}">
                    <input type="text" name="app_resources[${index}][description]" required placeholder="Label"
                           class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-xs">
                    <div class="flex gap-2">
                        <input type="url" name="app_resources[${index}][url]" required placeholder="https://..."
                               class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-xs">
                        <button type="button" onclick="removeRow('resource-row-${index}')" class="text-red-500 hover:text-red-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        </button>
                    </div>
                </div>`;
            } else if (type === 'project_code') {
                 return `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2 p-3 bg-gray-50 rounded-lg border border-gray-200" id="project-code-row-${index}">
                    <input type="text" name="project_codes[${index}][text]" required placeholder="Text"
                           class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-xs">
                    <div class="flex gap-2">
                        <input type="url" name="project_codes[${index}][link]" required placeholder="https://..."
                               class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-xs">
                        <button type="button" onclick="removeRow('project-code-row-${index}')" class="text-red-500 hover:text-red-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        </button>
                    </div>
                </div>`;
            } else if (type === 'datasheet') {
                return `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 p-3 bg-gray-50 rounded-lg border border-gray-200 shadow-sm" id="datasheet-row-${index}">
                    <input type="text" name="datasheets[${index}][source_name]" required placeholder="e.g. Manufacturer PDF"
                           class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm">
                    <div class="flex gap-2">
                        <input type="url" name="datasheets[${index}][url]" required placeholder="https://..."
                               class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm">
                        <button type="button" onclick="removeRow('datasheet-row-${index}')" class="text-red-500 hover:text-red-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        </button>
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
            } else if (type === 'specification') {
                return `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 p-3 bg-gray-50 rounded-lg border border-gray-200 shadow-sm" id="spec-row-${index}">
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
            }
        }

        window.addManufacturerRow = () => { document.getElementById('manufacturers-container').insertAdjacentHTML('beforeend', createRow('manufacturer', mfgCount++)); }
        window.addResourceRow = () => { document.getElementById('resources-container').insertAdjacentHTML('beforeend', createRow('resource', resCount++)); }
        window.addVendorListingRow = () => { const c = document.getElementById('vendor-listings-container'); if (c) c.insertAdjacentHTML('beforeend', createRow('vendor_listing', vendorListingCount++)); }
        window.addProjectCodeRow = () => { document.getElementById('project-codes-container').insertAdjacentHTML('beforeend', createRow('project_code', pcCount++)); }
        window.addDatasheetRow = () => { document.getElementById('datasheets-container').insertAdjacentHTML('beforeend', createRow('datasheet', dsCount++)); }
        window.addSpecRow = () => { document.getElementById('specifications-container').insertAdjacentHTML('beforeend', createRow('specification', specCount++)); }
        window.removeRow = (id) => { const el = document.getElementById(id); if (el) el.remove(); }

        window.previewUploadFiles = (input) => {
            const container = document.getElementById('file-upload-backlog');
            if(!container || !input.files) return;
            container.innerHTML = '';
            Array.from(input.files).forEach(file => {
                const div = document.createElement('div');
                div.className = 'flex items-center gap-3 p-3 bg-white border border-[#E5E9F0] rounded-xl shadow-sm text-xs font-semibold';
                div.innerHTML = `
                    <div class="w-8 h-8 rounded bg-gray-50 flex items-center justify-center text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" stroke-width="2"/></svg>
                    </div>
                    <span class="flex-1 truncate">${file.name}</span>
                    <span class="text-[10px] text-gray-400 font-mono">${(file.size/1024).toFixed(1)} KB</span>
                `;
                container.appendChild(div);
            });
        }

        function imageUploader() {
            return {
                localImages: [],
                externalUrls: [{ value: '' }],
                error: null,
                handleFileSelect(event) {
                    this.error = null;
                    const files = event.target.files;
                    if (this.localImages.length + files.length > 5) {
                        this.error = "Max 5 images allowed.";
                        return;
                    }
                    
                    const readFile = (file) => {
                        return new Promise((resolve) => {
                            if (file.size > 5 * 1024 * 1024) { 
                                this.error = "File too large (>5MB)"; 
                                resolve(null);
                                return;
                            }
                            const reader = new FileReader();
                            reader.onload = (e) => {
                                resolve({ url: e.target.result, name: file.name, file: file });
                            };
                            reader.readAsDataURL(file);
                        });
                    };

                    Promise.all(Array.from(files).map(file => readFile(file))).then(items => {
                        items.forEach(item => {
                            if (item) this.localImages.push(item);
                        });
                        this.updateFileInput(event.target);
                    });
                },
                removeLocal(index) {
                    this.localImages.splice(index, 1);
                    this.updateFileInput(document.querySelector('input[name="images[]"]'));
                },
                updateFileInput(input) {
                    const dt = new DataTransfer();
                    this.localImages.forEach(img => dt.items.add(img.file));
                    input.files = dt.files;
                },
                addExternal() { this.externalUrls.push({ value: '' }); },
                removeExternal(index) { this.externalUrls.splice(index, 1); },
                isValidUrl(string) {
                    try { return Boolean(new URL(string)) && string.match(/\.(jpeg|jpg|png|webp|gif)$/) != null; } catch(e) { return false; }
                }
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const categorySelect = document.getElementById('category_id');
            const subcategorySelect = document.getElementById('subcategory_id');
            
            async function loadSubcategories(categoryId) {
                if (!subcategorySelect) return;
                subcategorySelect.disabled = true;
                subcategorySelect.innerHTML = '<option value="">Loading...</option>';
                try {
                    const r = await fetch(`/admin/api/categories/${categoryId}/subcategories`);
                    const subs = await r.json();
                    subcategorySelect.innerHTML = subs.length ? '<option value="">Select subcategory...</option>' : '<option value="">No subcategories</option>';
                    subs.forEach(sub => {
                        let opt = document.createElement('option');
                        opt.value = sub.id;
                        opt.textContent = sub.name;
                        subcategorySelect.appendChild(opt);
                    });
                    subcategorySelect.disabled = !subs.length;
                } catch (e) { subcategorySelect.innerHTML = '<option value="">Error</option>'; }
            }

            if (categorySelect) categorySelect.addEventListener('change', function() { loadSubcategories(this.value); });
            
            const form = document.getElementById('partForm');
            if (form) form.addEventListener('submit', () => {
                const btn = document.getElementById('submitBtn');
                if (btn) { btn.disabled = true; btn.textContent = 'Submitting...'; }
            });
        });
    </script>
    @endpush
</x-app-layout>
