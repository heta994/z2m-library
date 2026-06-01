<x-app-layout title="Add New Part">
    <div class="max-w-7xl mx-auto px-4 py-6">
        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 rounded-xl p-3">
                <div class="flex items-center gap-2">
                    <svg class="h-4 w-4 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <p class="text-xs font-medium text-green-800">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if(session('error') || $errors->has('error'))
            <div class="mb-4 bg-red-50 border border-red-200 rounded-xl p-3">
                <div class="flex items-center gap-2">
                    <svg class="h-4 w-4 text-red-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                    <p class="text-xs font-medium text-red-800">{{ session('error') ?? $errors->first('error') }}</p>
                </div>
            </div>
        @endif

        <!-- Header -->
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-4xl md:text-5xl font-black text-[#0A1A25] tracking-tighter leading-none mb-1 uppercase">
                    Add New Part
                </h1>
                <div class="flex items-center gap-3">
                    <span class="text-lg text-[#4E5A66] font-semibold tracking-tight">Global Database Entry</span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#EAF3FF] text-[#0B2B4A] uppercase tracking-wider">Reviewer Mode</span>
                </div>
            </div>
        </div>

        <!-- Form Container -->
        <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-6">
            @if($errors->any() && !session('error') && !$errors->has('error'))
                <div class="mb-5 bg-red-50 border border-red-200 rounded-xl p-3">
                    <ul class="list-disc list-inside text-xs text-red-700 space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form method="POST" action="{{ route('reviewer.parts.store') }}" enctype="multipart/form-data" class="space-y-5" id="partCreateForm">
                @csrf
                @if(isset($suggestion) && $suggestion)
                    <input type="hidden" name="suggestion_id" value="{{ $suggestion->id }}">
                @endif

                <div class="grid gap-8 lg:grid-cols-2 lg:items-start transition-all">
                    <!-- Column 1: Identification & Description -->
                    <div class="space-y-6">
                        <!-- Reference Suggestion -->
                        @if(isset($suggestion) && $suggestion)
                            <div class="p-4 bg-blue-50 border border-blue-100 rounded-xl overflow-hidden relative shadow-sm">
                                <div class="absolute top-0 right-0 p-2">
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded-md text-[9px] font-bold bg-blue-100 text-blue-700 uppercase tracking-tighter">Reference</span>
                                </div>
                                <div class="flex items-center gap-2 text-[#0B2B4A] font-bold text-xs uppercase tracking-wider mb-2">
                                    <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Review Suggestion
                                </div>
                                <div class="space-y-2">
                                    @if($suggestion->subject)
                                        <p class="text-[11px] text-blue-800 font-bold leading-tight">{{ $suggestion->subject }}</p>
                                    @endif
                                    <div class="p-2 bg-white/60 rounded-lg border border-blue-100/50 italic text-[11px] text-blue-900/80 leading-relaxed shadow-sm">
                                        {{ $suggestion->message }}
                                    </div>
                                    <div class="flex items-center justify-between mt-2">
                                        <p class="text-[9px] text-blue-400 font-bold uppercase tracking-widest">From: {{ $suggestion->from_name }}</p>
                                        <p class="text-[9px] text-blue-300 font-medium">{{ $suggestion->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Identification -->
                        <div class="bg-[#F8FAFC] rounded-2xl p-5 border border-[#E5E9F0] space-y-4">
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-1.5 h-4 bg-[#0B2B4A] rounded-full"></div>
                                <h2 class="text-[11px] font-bold text-[#0B2B4A] uppercase tracking-widest">Identification</h2>
                            </div>
                            <div class="space-y-4">
                                <div class="space-y-1.5">
                                    <label class="text-[10px] font-bold text-[#4E5A66] uppercase tracking-tight ml-1" for="part_number">Part Number <span class="text-red-500">*</span></label>
                                    <input type="text" id="part_number" name="part_number" value="{{ old('part_number', '') }}" required placeholder="e.g. ESP32-WROOM-32"
                                           class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all font-medium">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="text-[10px] font-bold text-[#4E5A66] uppercase tracking-tight ml-1" for="name">Name <span class="text-red-500">*</span></label>
                                    <input type="text" id="name" name="name" value="{{ old('name', isset($suggestion) && $suggestion ? $suggestion->subject : '') }}" required placeholder="e.g. WiFi Mini Module"
                                           class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all font-medium">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="text-[10px] font-bold text-[#4E5A66] uppercase tracking-tight ml-1" for="subtitle">Subtitle <span class="text-red-500">*</span></label>
                                    <input type="text" id="subtitle" name="subtitle" value="{{ old('subtitle', '') }}" required maxlength="40" placeholder="e.g. Short label for this part"
                                           class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all font-medium">
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="bg-white rounded-2xl p-5 border border-[#E5E9F0] space-y-4 shadow-sm">
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-1.5 h-4 bg-[#10B981] rounded-full"></div>
                                <h2 class="text-[11px] font-bold text-[#0B2B4A] uppercase tracking-widest">Description <span class="text-[#9AA6B6] font-normal normal-case ml-1">(Optional)</span></h2>
                            </div>
                            <textarea id="description" name="description" rows="5"
                                      class="w-full rounded-xl border border-[#E5E9F0] px-4 py-3 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all resize-none">{{ old('description', '') }}</textarea>
                        </div>
                    </div>

                    <!-- Column 2: Classification, Manufacturers, Resources, Specs -->
                    <div class="space-y-6">
                        <!-- Classification -->
                        <div class="bg-[#F8FAFC] rounded-2xl p-5 border border-[#E5E9F0] space-y-4">
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-1.5 h-4 bg-[#3B82F6] rounded-full"></div>
                                <h2 class="text-[11px] font-bold text-[#0B2B4A] uppercase tracking-widest">Classification</h2>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="space-y-1.5">
                                    <label class="text-[10px] font-bold text-[#4E5A66] uppercase tracking-tight ml-1" for="category_id">Category <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <select id="category_id" name="category_id" required class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 bg-white font-medium appearance-none">
                                            <option value="">Select Category...</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->display_name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                        </div>
                                    </div>
                                </div>
                                <div class="space-y-1.5">
                                    <label class="text-[10px] font-bold text-[#4E5A66] uppercase tracking-tight ml-1" for="tags_input">Tags</label>
                                    <input type="text" id="tags_input" name="tags_input" value="{{ old('tags_input') }}" placeholder="e.g. sensor, i2c"
                                           class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all font-medium">
                                </div>
                            </div>
                        </div>

                        <!-- Manufacturers -->
                        <div class="bg-white rounded-2xl p-5 border border-[#E5E9F0] space-y-4 shadow-sm">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-2">
                                    <div class="w-1.5 h-4 bg-[#6366F1] rounded-full"></div>
                                    <h2 class="text-[11px] font-bold text-[#0B2B4A] uppercase tracking-widest">Manufacturers</h2>
                                </div>
                                <button type="button" onclick="window.addManufacturerRow()" class="px-3 py-1 bg-white border border-[#E5E9F0] text-[10px] font-bold text-[#0B2B4A] rounded-lg hover:bg-gray-50 flex items-center gap-1.5 uppercase tracking-wider shadow-sm transition-all active:scale-95">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    Add
                                </button>
                            </div>
                            <div id="manufacturers-container" class="space-y-3">
                                <div class="grid grid-cols-1 gap-2" id="manufacturer-row-0">
                                    <div class="flex gap-2">
                                        <input type="text" name="manufacturers[0][manufacturer_name]" placeholder="Manufacturer"
                                               class="w-1/2 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs text-[#0A1A25] font-medium">
                                        <div class="flex-1 flex gap-2">
                                            <input type="text" name="manufacturers[0][manufacturer_part_number]" placeholder="Part Number"
                                                   class="w-full rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs text-[#0A1A25] font-medium">
                                            <button type="button" onclick="removeRow('manufacturer-row-0')" class="text-red-300 hover:text-red-500 transition-colors opacity-50 cursor-not-allowed" disabled>
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Technical Specifications & Application Resources -->
                        <div class="space-y-6">
                            <!-- Resources -->
                            <div class="bg-white rounded-2xl p-5 border border-[#E5E9F0] space-y-4 shadow-sm">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center gap-2">
                                        <div class="w-1.5 h-4 bg-[#F59E0B] rounded-full"></div>
                                        <h2 class="text-[11px] font-bold text-[#0B2B4A] uppercase tracking-widest">Resources</h2>
                                    </div>
                                    <button type="button" onclick="window.addResourceRow()" class="p-1 hover:bg-gray-50 rounded text-[#0B2B4A] transition-all active:scale-90">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                                    </button>
                                </div>
                                <div id="resources-container" class="space-y-2">
                                    <div class="flex gap-2" id="resource-row-0">
                                        <input type="text" name="app_resources[0][description]" placeholder="Label"
                                               class="w-1/3 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs">
                                        <div class="flex-1 flex gap-2">
                                            <input type="url" name="app_resources[0][url]" placeholder="https://..."
                                                   class="w-full rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs">
                                            <button type="button" onclick="removeRow('resource-row-0')" class="text-red-300 opacity-50 cursor-not-allowed" disabled>
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Technical Specifications -->
                            <div class="bg-white rounded-2xl p-5 border border-[#E5E9F0] space-y-4 shadow-sm">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center gap-2">
                                        <div class="w-1.5 h-4 bg-[#EC4899] rounded-full"></div>
                                        <h2 class="text-[11px] font-bold text-[#0B2B4A] uppercase tracking-widest">Specs</h2>
                                    </div>
                                    <button type="button" onclick="window.addSpecRow()" class="p-1 hover:bg-gray-50 rounded text-[#0B2B4A] transition-all active:scale-90">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                                    </button>
                                </div>
                                <div id="specifications-container" class="space-y-2">
                                    <div class="flex gap-2 items-center" id="spec-row-0">
                                        <input type="text" name="specifications[0][key]" placeholder="Key" class="w-1/2 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-[11px] font-semibold text-[#0B2B4A] bg-gray-50/50">
                                        <div class="flex-1 flex gap-2">
                                            <input type="text" name="specifications[0][value]" placeholder="Value" class="w-full rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-[11px]">
                                            <button type="button" onclick="removeRow('spec-row-0')" class="text-red-300 opacity-50 cursor-not-allowed" disabled>
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section: Media & Documents -->
                <div class="pt-8 border-t border-[#E5E9F0] space-y-6 !mt-10">
                    <div class="flex items-center gap-3">
                        <div class="h-8 w-1 bg-[#0B2B4A] rounded-full"></div>
                        <h2 class="text-sm font-black text-[#0A1A25] uppercase tracking-widest">Part Media & Documents</h2>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2">
                        <!-- Left: Images (External & Local) -->
                        <div class="space-y-6">
                            <!-- External Image URLs -->
                            <div class="bg-white rounded-2xl p-6 border border-[#E5E9F0] shadow-sm space-y-5 transition-all hover:shadow-md">
                                <div class="flex items-center justify-between">
                                    <div class="space-y-0.5">
                                        <h3 class="text-xs font-bold text-[#0B2B4A] uppercase tracking-wider">External Image URLs</h3>
                                        <p class="text-[10px] text-gray-400">Preview images via web link</p>
                                    </div>
                                    <button type="button" onclick="window.addImageUrlRow()" class="p-1.5 hover:bg-gray-50 rounded-lg text-[#0B2B4A] border border-[#E5E9F0] transition-all active:scale-95 shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    </button>
                                </div>
                                <div id="image-urls-container" class="space-y-2.5">
                                    <div class="flex gap-2 items-center" id="image-url-row-0">
                                        <input type="url" name="image_urls[]" placeholder="https://..." oninput="previewUrl(this, 'url-preview-0')"
                                               class="flex-1 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs text-[#0A1A25] font-medium transition-all focus:border-[#0B2B4A] focus:ring-1 focus:ring-[#0B2B4A]/10">
                                        <div id="url-preview-0" class="w-8 h-8 rounded border border-gray-200 overflow-hidden flex-shrink-0 bg-white shadow-sm flex items-center justify-center">
                                            <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                        </div>
                                        <button type="button" onclick="removeRow('image-url-row-0')" class="text-red-300 hover:text-red-500 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Local Images -->
                            <div class="bg-white rounded-2xl p-6 border border-[#E5E9F0] shadow-sm space-y-5">
                                <div class="flex items-center justify-between">
                                    <div class="space-y-0.5">
                                        <h3 class="text-xs font-bold text-[#0B2B4A] uppercase tracking-wider">Local Images <span class="text-red-500">*</span></h3>
                                        <p class="text-[10px] text-gray-400">High quality images (Max 5 files)</p>
                                    </div>
                                    <span class="bg-[#F1F5F9] text-[#475569] text-[10px] font-bold px-2 py-1 rounded-md" id="upload-count">0/5 files</span>
                                </div>
                                <div class="relative group">
                                    <div class="border-2 border-dashed border-[#E5E9F0] rounded-2xl p-8 text-center hover:border-[#0B2B4A] hover:bg-blue-50/40 transition-all bg-gray-50/50 cursor-pointer overflow-hidden group-hover:shadow-inner">
                                        <input type="file" name="images[]" id="imagesInput" multiple accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" onchange="previewImages(this)">
                                        <div class="pointer-events-none space-y-3">
                                            <div class="w-12 h-12 bg-white rounded-2xl shadow-sm border border-[#E5E9F0] flex items-center justify-center mx-auto text-[#0B2B4A]/60 group-hover:scale-110 group-hover:text-[#0B2B4A] transition-all duration-300">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                            </div>
                                            <p class="text-[11px] font-bold text-[#0A1A25] uppercase tracking-wide">Drop images here or click to browse</p>
                                        </div>
                                    </div>
                                </div>
                                <div id="image-preview-container" class="flex flex-wrap gap-2.5 min-h-[70px] rounded-xl border border-dashed border-[#E5E9F0] p-2.5 bg-[#F8FAFC]">
                                    <p class="w-full text-[10px] text-gray-400 text-center py-5 font-medium uppercase tracking-widest">No images selected</p>
                                </div>
                            </div>
                        </div>

                        <!-- Right: Documents (Datasheets & Upload) -->
                        <div class="space-y-6">
                            <!-- Datasheets (URLs) -->
                            <div class="bg-white rounded-2xl p-6 border border-[#E5E9F0] shadow-sm space-y-5 flex flex-col">
                                <div class="flex items-center justify-between">
                                    <div class="space-y-0.5">
                                        <h3 class="text-xs font-bold text-[#0B2B4A] uppercase tracking-wider">Datasheets (URLs)</h3>
                                        <p class="text-[10px] text-gray-400">Direct links to manufacturer PDFs</p>
                                    </div>
                                    <button type="button" onclick="window.addDatasheetRow()" class="text-[10px] font-bold text-[#0B2B4A] bg-blue-50 px-2.5 py-1 rounded-md hover:bg-blue-100 transition-colors uppercase tracking-widest">
                                        Add Link
                                    </button>
                                </div>
                                <div id="datasheets-container" class="space-y-3 flex-1">
                                    <div class="flex gap-2" id="datasheet-row-0">
                                        <input type="text" name="datasheets[0][source_name]" placeholder="Label"
                                               class="w-1/3 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs">
                                        <div class="flex-1 flex gap-2">
                                            <input type="url" name="datasheets[0][url]" placeholder="https://..."
                                                   class="w-full rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs">
                                            <button type="button" onclick="removeRow('datasheet-row-0')" class="text-red-300 opacity-50 cursor-not-allowed" disabled>
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Document Upload -->
                            <div class="bg-white rounded-2xl p-6 border border-[#E5E9F0] shadow-sm space-y-5">
                                <div class="space-y-0.5">
                                    <h3 class="text-xs font-bold text-[#0B2B4A] uppercase tracking-wider">Document Upload</h3>
                                    <p class="text-[10px] text-gray-400">PDF, Word, or Guides (Max 10MB)</p>
                                </div>
                                <div class="relative group">
                                    <div class="border border-[#E5E9F0] rounded-xl p-4 text-center hover:border-blue-300 hover:bg-blue-50/20 transition-all bg-[#F8FAFC] cursor-pointer flex items-center justify-center gap-3">
                                        <input type="file" name="files[]" multiple accept=".pdf,.doc,.docx" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" onchange="previewFiles(this)">
                                        <div class="pointer-events-none flex items-center justify-center gap-2">
                                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                                            <p class="text-[11px] font-bold text-[#0A1A25]">PDF/Word (Max 10MB)</p>
                                        </div>
                                    </div>
                                </div>
                                <div id="file-preview-container" class="mt-2 grid gap-2"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="flex flex-col sm:flex-row justify-end gap-3 pt-6 !mt-8 border-t border-[#E5E9F0]">
                    <a href="{{ route('reviewer.dashboard') }}"
                            class="px-8 py-2.5 bg-white border border-[#E5E9F0] text-[#4E5A66] text-xs font-bold rounded-xl hover:bg-gray-50 transition-all text-center uppercase tracking-widest">
                        Cancel
                    </a>
                    <button type="submit" id="submitBtn"
                            class="px-10 py-2.5 bg-[#0B2B4A] text-white text-xs font-bold rounded-xl hover:bg-[#081f35] transition-all shadow-md shadow-[#0B2B4A]/10 active:scale-95 uppercase tracking-widest">
                        Submit Part
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.2/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        let counter = { mfg: 1, res: 1, ds: 1, spec: 1, url: 1 };

        function createRow(type, index) {
            if(type === 'manufacturer') {
                return `
                <div class="grid grid-cols-1 gap-2" id="manufacturer-row-${index}">
                    <div class="flex gap-2">
                        <input type="text" name="manufacturers[${index}][manufacturer_name]" placeholder="Manufacturer"
                               class="w-1/2 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs text-[#0A1A25]">
                        <div class="flex-1 flex gap-2">
                            <input type="text" name="manufacturers[${index}][manufacturer_part_number]" placeholder="Part Number"
                                   class="w-full rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs text-[#0A1A25]">
                            <button type="button" onclick="removeRow('manufacturer-row-${index}')" class="text-red-400 hover:text-red-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                    </div>
                </div>`;
            } else if (type === 'resource') {
                 return `
                <div class="flex gap-2" id="resource-row-${index}">
                    <input type="text" name="app_resources[${index}][description]" required placeholder="Label"
                           class="w-1/3 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs">
                    <div class="flex-1 flex gap-2">
                        <input type="url" name="app_resources[${index}][url]" required placeholder="https://..."
                               class="w-full rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs">
                        <button type="button" onclick="removeRow('resource-row-${index}')" class="text-red-400 hover:text-red-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        </button>
                    </div>
                </div>`;
            } else if (type === 'datasheet') {
                return `
                <div class="flex gap-2" id="datasheet-row-${index}">
                    <input type="text" name="datasheets[${index}][source_name]" required placeholder="Label"
                           class="w-1/3 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs">
                    <div class="flex-1 flex gap-2">
                        <input type="url" name="datasheets[${index}][url]" required placeholder="https://..."
                               class="w-full rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs">
                        <button type="button" onclick="removeRow('datasheet-row-${index}')" class="text-red-400 hover:text-red-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        </button>
                    </div>
                </div>`;
            } else if (type === 'specification') {
                return `
                <div class="flex gap-2 items-center" id="spec-row-${index}">
                    <input type="text" name="specifications[${index}][key]" placeholder="Key"
                           class="w-1/2 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs">
                    <div class="flex-1 flex gap-2">
                        <input type="text" name="specifications[${index}][value]" placeholder="Value"
                               class="w-full rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs">
                        <button type="button" onclick="removeRow('spec-row-${index}')" class="text-red-400 hover:text-red-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        </button>
                    </div>
                </div>`;
            } else if (type === 'image_url') {
                return `
                <div class="flex gap-2 items-center" id="image-url-row-${index}">
                    <input type="url" name="image_urls[]" placeholder="https://..." oninput="previewUrl(this, 'url-preview-${index}')"
                           class="flex-1 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs">
                    <div id="url-preview-${index}" class="w-8 h-8 rounded border border-gray-200 overflow-hidden flex-shrink-0 bg-white shadow-sm flex items-center justify-center">
                        <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    </div>
                    <button type="button" onclick="removeRow('image-url-row-${index}')" class="text-red-400 hover:text-red-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                    </button>
                </div>`;
            }
        }

        window.addManufacturerRow = () => { document.getElementById('manufacturers-container').insertAdjacentHTML('beforeend', createRow('manufacturer', counter.mfg++)); }
        window.addResourceRow = () => { document.getElementById('resources-container').insertAdjacentHTML('beforeend', createRow('resource', counter.res++)); }
        window.addDatasheetRow = () => { document.getElementById('datasheets-container').insertAdjacentHTML('beforeend', createRow('datasheet', counter.ds++)); }
        window.addImageUrlRow = () => { document.getElementById('image-urls-container').insertAdjacentHTML('beforeend', createRow('image_url', counter.url++)); }
        window.addSpecRow = () => { document.getElementById('specifications-container').insertAdjacentHTML('beforeend', createRow('specification', counter.spec++)); }
        window.removeRow = (id) => { const el = document.getElementById(id); if (el) el.remove(); }

        window.previewUrl = (input, previewId) => {
            const preview = document.getElementById(previewId);
            const url = input.value.trim();
            if (url && (url.startsWith('http://') || url.startsWith('https://'))) {
                preview.innerHTML = `<img src="${url}" class="w-full h-full object-cover" onerror="this.parentElement.innerHTML='<span class=\'text-[8px] text-red-500\'>ERR</span>'">`;
            } else {
                preview.innerHTML = `<svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>`;
            }
        };

        let reviewerPreviewUrls = [];
        window.previewImages = (input) => {
            const container = document.getElementById('image-preview-container');
            const countLabel = document.getElementById('upload-count');
            if (!container) return;
            reviewerPreviewUrls.forEach(url => URL.revokeObjectURL(url));
            reviewerPreviewUrls = [];
            container.innerHTML = '';
            
            if (!input.files || !input.files.length) {
                container.innerHTML = '<p class="w-full text-[10px] text-gray-400 text-center py-5 font-medium uppercase tracking-widest">No images selected</p>';
                if (countLabel) countLabel.textContent = '0/5 files';
                return;
            }

            const files = Array.from(input.files).slice(0, 5);
            files.forEach(file => {
                const url = URL.createObjectURL(file);
                reviewerPreviewUrls.push(url);
                const div = document.createElement('div');
                div.className = 'w-16 h-16 rounded-lg overflow-hidden border border-[#E5E9F0] bg-white shadow-sm ring-1 ring-black/5';
                div.innerHTML = `<img src="${url}" class="w-full h-full object-cover">`;
                container.appendChild(div);
            });
            if (countLabel) countLabel.textContent = `${files.length}/5 files`;
        };

        window.previewFiles = (input) => {
            const container = document.getElementById('file-preview-container');
            if (!container || !input.files) return;
            container.innerHTML = '';
            Array.from(input.files).forEach(file => {
                const div = document.createElement('div');
                div.className = 'flex items-center gap-2 p-2 bg-blue-50/50 rounded-lg border border-blue-100/50 text-[10px] font-medium text-blue-700';
                div.innerHTML = `
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span class="truncate">${file.name}</span>
                    <span class="text-[9px] text-blue-400 ml-auto">${(file.size/1024).toFixed(1)}KB</span>
                `;
                container.appendChild(div);
            });
        };

        document.addEventListener('DOMContentLoaded', () => {
            if (typeof tinymce !== 'undefined') {
                tinymce.init({
                    height: 220,
                    menubar: false,
                    plugins: 'advlist autolink lists link charmap preview searchreplace visualblocks code fullscreen insertdatetime media table help wordcount',
                    toolbar: 'undo redo | bold italic | bullist numlist | removeformat | help',
                    content_style: 'body { font-family: Inter, sans-serif; font-size: 13px; }',
                    branding: false,
                    promotion: false,
                    selector: '#description'
                });
            }
            const form = document.getElementById('partCreateForm');
            if (form) form.addEventListener('submit', () => { const btn = document.getElementById('submitBtn'); btn.disabled = true; btn.textContent = 'Submitting...'; });
        });
    </script>
    @endpush
</x-app-layout>
