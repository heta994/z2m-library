<x-app-layout title="Edit Part">
    <div class="space-y-6">
        <!-- Success/Error Messages -->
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

        @if(session('error') || $errors->has('error'))
            <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                <div class="flex items-center gap-2">
                    <svg class="h-5 w-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-sm font-medium text-red-800">{{ session('error') ?? $errors->first('error') }}</p>
                </div>
            </div>
        @endif

        <!-- Big & Bold Page Header -->
        <div class="mb-8">
            <h1 class="text-5xl md:text-7xl font-black text-[#0A1A25] tracking-tighter leading-none mb-2 uppercase break-all">
                {{ $part->part_number }}
            </h1>
            <div class="flex items-center gap-3">
                <span class="text-xl md:text-2xl text-[#4E5A66] font-semibold tracking-tight">Editing Part Details</span>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#EAF3FF] text-[#0B2B4A] uppercase tracking-wider">Reviewer Mode</span>
            </div>
        </div>

        <!-- Form Container -->
        <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-8">
            @if($errors->any() && !session('error') && !$errors->has('error'))
                <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <svg class="h-5 w-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <p class="text-sm font-medium text-red-800">Please fix the following errors:</p>
                    </div>
                    <ul class="list-disc list-inside text-sm text-red-700 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form method="POST" action="{{ route('reviewer.parts.update', $part) }}" enctype="multipart/form-data" class="space-y-8" id="partUpdateForm">
                @csrf
                @method('PUT')
                @if(request('feedback_id'))
                    <input type="hidden" name="feedback_id" value="{{ request('feedback_id') }}">
                @endif
                {{-- Inline script: define add-row functions here so they exist before @stack('scripts') and work even if deferred scripts fail --}}
                <script>
                (function() {
                    function nextSpecIndex() {
                        var c = document.getElementById('specifications-container');
                        return c ? c.querySelectorAll('[id^="spec-row-"]').length : 0;
                    }
                    function nextMfgIndex() {
                        var c = document.getElementById('manufacturers-container');
                        return c ? c.querySelectorAll('[id^="manufacturer-row-"]').length : 0;
                    }
                    function nextResIndex() {
                        var c = document.getElementById('resources-container');
                        return c ? c.querySelectorAll('[id^="resource-row-"]').length : 0;
                    }
                    window.addSpecRow = function() {
                        var c = document.getElementById('specifications-container');
                        if (!c) return;
                        var i = nextSpecIndex();
                        var row = document.createElement('div');
                        row.className = 'grid grid-cols-1 md:grid-cols-2 gap-3 p-3 bg-gray-50 rounded-lg border border-gray-200';
                        row.id = 'spec-row-' + i;
                        row.innerHTML = '<div class="space-y-1"><label class="text-[11px] font-semibold text-gray-500 uppercase">Key</label><input type="text" name="specifications[' + i + '][key]" placeholder="e.g. Board Type" class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm"></div><div class="space-y-1 relative"><label class="text-[11px] font-semibold text-gray-500 uppercase">Value</label><div class="flex gap-2"><input type="text" name="specifications[' + i + '][value]" placeholder="e.g. Uno With Cable" class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm"><button type="button" onclick="removeSpecRow(\'spec-row-' + i + '\')" class="text-red-500 hover:text-red-700"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></div></div>';
                        c.appendChild(row);
                    };
                    window.removeSpecRow = function(id) {
                        var el = document.getElementById(id);
                        if (el) el.remove();
                    };
                    window.addManufacturerRow = function() {
                        var c = document.getElementById('manufacturers-container');
                        if (!c) return;
                        var i = nextMfgIndex();
                        var row = document.createElement('div');
                        row.className = 'grid grid-cols-1 md:grid-cols-2 gap-3 p-3 bg-gray-50 rounded-lg border border-gray-200';
                        row.id = 'manufacturer-row-' + i;
                        row.innerHTML = '<div class="space-y-1"><label class="text-[11px] font-semibold text-gray-500 uppercase">Manufacturer</label><input type="text" name="manufacturers[' + i + '][manufacturer_name]" placeholder="e.g. Texas Instruments" class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm"></div><div class="space-y-1 relative"><label class="text-[11px] font-semibold text-gray-500 uppercase">Part Number</label><div class="flex gap-2"><input type="text" name="manufacturers[' + i + '][manufacturer_part_number]" placeholder="e.g. SN74HC00N" class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm"><button type="button" onclick="removeRow(\'manufacturer-row-' + i + '\')" class="text-red-500 hover:text-red-700"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></div></div>';
                        c.appendChild(row);
                    };
                    window.addResourceRow = function() {
                        var c = document.getElementById('resources-container');
                        if (!c) return;
                        var i = nextResIndex();
                        var row = document.createElement('div');
                        row.className = 'grid grid-cols-1 md:grid-cols-2 gap-3 p-3 bg-gray-50 rounded-lg border border-gray-200';
                        row.id = 'resource-row-' + i;
                        row.innerHTML = '<div class="space-y-1"><label class="text-[11px] font-semibold text-gray-500 uppercase">Name</label><input type="text" name="app_resources[' + i + '][description]" placeholder="e.g. Arduino Guide" class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm"></div><div class="space-y-1 relative"><label class="text-[11px] font-semibold text-gray-500 uppercase">URL / Link</label><div class="flex gap-2"><input type="url" name="app_resources[' + i + '][url]" placeholder="https://..." class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm"><button type="button" onclick="removeRow(\'resource-row-' + i + '\')" class="text-red-500 hover:text-red-700"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></div></div>';
                        c.appendChild(row);
                    };
                    window.removeRow = function(id) {
                        var el = document.getElementById(id);
                        if (el) { el.style.opacity = '0'; setTimeout(function() { el.remove(); }, 300); }
                    };
                    window.addImageUrlRow = function() {
                        var c = document.getElementById('image-urls-container');
                        if (!c) return;
                        var row = document.createElement('div');
                        row.className = 'flex gap-2 group';
                        row.innerHTML = '<div class="relative flex-1"><span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.172 13.828a4 4 0 015.656 0l4 4a4 4 0 01-5.656 5.656l-1.102-1.101"/></svg></span><input type="url" name="image_urls[]" placeholder="https://..." class="w-full rounded-xl border border-[#E5E9F0] pl-10 pr-4 py-2.5 text-sm text-[#0A1A25] font-medium focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10"></div><button type="button" onclick="this.parentElement.remove()" class="p-2.5 text-gray-400 hover:text-red-500"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>';
                        c.appendChild(row);
                    };
                    var _csrf = '{{ csrf_token() }}';
                    window.deleteFile = function(deleteUrl, fileId) {
                        if (!confirm('Delete this datasheet?')) return;
                        var container = document.getElementById('file-container-' + fileId);
                        if (container) { container.style.opacity = '0.5'; container.style.pointerEvents = 'none'; }
                        fetch(deleteUrl, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': _csrf, 'Accept': 'application/json' } })
                            .then(function(r) {
                                if (r.status === 404) {
                                    if (container) container.remove();
                                    return;
                                }
                                return r.json().then(function(data) {
                                    if (data && data.success && container) container.remove();
                                    else if (container) { container.style.opacity = '1'; container.style.pointerEvents = 'auto'; if (data && data.message) alert('Error: ' + data.message); }
                                });
                            })
                            .catch(function() { if (container) { container.style.opacity = '1'; container.style.pointerEvents = 'auto'; } });
                    };
                    window.deleteImage = function(partId, imageId) {
                        if (!confirm('Permanently delete this image?')) return;
                        var container = document.getElementById('image-container-' + imageId);
                        if (container) { container.style.opacity = '0.5'; container.style.pointerEvents = 'none'; }
                        fetch('/reviewer/parts/' + partId + '/images/' + imageId, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': _csrf, 'Accept': 'application/json' } })
                            .then(function(r) { return r.json(); })
                            .then(function(data) {
                                if (data.success && container) {
                                    container.remove();
                                    window.dispatchEvent(new CustomEvent('image-deleted'));
                                }
                                else if (container) { container.style.opacity = '1'; container.style.pointerEvents = 'auto'; if (data.message) alert('Error: ' + data.message); }
                            })
                            .catch(function() { if (container) { container.style.opacity = '1'; container.style.pointerEvents = 'auto'; } });
                    };
                })();
                </script>

                <div class="grid gap-8 md:grid-cols-2">
                    <!-- Left Column: Identification, Description, App Note -->
                    <div class="space-y-6">

                        <!-- Identification Card -->
                        <div class="bg-[#F8FAFC] rounded-2xl p-5 border border-[#E5E9F0] space-y-4">
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-1.5 h-4 bg-[#0B2B4A] rounded-full"></div>
                                <h2 class="text-[11px] font-bold text-[#0B2B4A] uppercase tracking-widest">Identification</h2>
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-[10px] font-bold text-[#4E5A66] uppercase tracking-tight ml-1" for="part_number">Part Number <span class="text-red-500">*</span></label>
                                <input type="text" id="part_number" name="part_number" value="{{ old('part_number', $part->part_number) }}" required
                                       class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all font-medium">
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-[10px] font-bold text-[#4E5A66] uppercase tracking-tight ml-1" for="name">Name <span class="text-red-500">*</span></label>
                                <input type="text" id="name" name="name" value="{{ old('name', $part->name) }}" required
                                       class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all font-medium">
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-[10px] font-bold text-[#4E5A66] uppercase tracking-tight ml-1" for="subtitle">Subtitle <span class="text-red-500">*</span></label>
                                <input type="text" id="subtitle" name="subtitle" value="{{ old('subtitle', $part->subtitle) }}" required maxlength="40" placeholder="e.g. Subtitle text"
                                       class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all font-medium">
                            </div>
                        </div>

                        <!-- Description Card -->
                        <div class="bg-white rounded-2xl p-5 border border-[#E5E9F0] space-y-4 shadow-sm">
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-1.5 h-4 bg-[#10B981] rounded-full"></div>
                                <h2 class="text-[11px] font-bold text-[#0B2B4A] uppercase tracking-widest">Description <span class="text-[#9AA6B6] font-normal normal-case ml-1">(Optional)</span></h2>
                            </div>
                            <textarea id="description" name="description" rows="6"
                                      class="w-full rounded-xl border border-[#E5E9F0] px-4 py-3 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all resize-none">{{ old('description', strip_tags($part->description ?? '')) }}</textarea>
                        </div>

                        <!-- Application Note Card -->
                        <div class="bg-white rounded-2xl p-5 border border-[#E5E9F0] shadow-sm">
                            <div class="flex items-center gap-2 mb-3">
                                <div class="w-1.5 h-4 bg-[#F59E0B] rounded-full"></div>
                                <h2 class="text-[11px] font-bold text-[#0B2B4A] uppercase tracking-widest">Application Note <span class="text-[#9AA6B6] font-normal normal-case ml-1">(Optional)</span></h2>
                            </div>
                            <textarea id="application_note" name="application_note" rows="3"
                                      placeholder="e.g. Commonly used in IoT gateway designs with external antenna..."
                                      class="w-full rounded-xl border border-[#E5E9F0] px-4 py-3 text-sm text-[#0A1A25] placeholder:text-[#9AA6B6] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all resize-none">{{ old('application_note', $part->application_note) }}</textarea>
                        </div>

                    </div>

                    <!-- Right Column: Classification, Manufacturers, Resources, Specs -->
                    <div class="space-y-6">

                        <!-- Classification Card -->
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
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" @selected(old('category_id', $part->category_id) == $category->id)>{{ $category->display_name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                        </div>
                                    </div>
                                </div>
                                <div class="space-y-1.5">
                                    <label class="text-[10px] font-bold text-[#4E5A66] uppercase tracking-tight ml-1" for="tags_input">Tags <span class="text-[#9AA6B6] font-normal normal-case">(Optional)</span></label>
                                    <input type="text" id="tags_input" name="tags_input" value="{{ old('tags_input', $part->tags->pluck('name')->join(', ')) }}"
                                           placeholder="e.g. sensor, i2c"
                                           class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all font-medium">
                                </div>
                            </div>
                        </div>

                        <!-- Manufacturers Card -->
                        @php
                            $partManufacturersArray = $part->partManufacturers->map(function($pm) {
                                return [
                                    'manufacturer_name'        => $pm->manufacturer_name,
                                    'manufacturer_part_number' => $pm->manufacturer_part_number
                                ];
                            })->toArray();
                            $oldManufacturers = old('manufacturers');
                            $existingManufacturers = (is_array($oldManufacturers) && count($oldManufacturers) > 0)
                                ? $oldManufacturers
                                : $partManufacturersArray;
                            $existingResources = old('app_resources', $part->partApplicationResources->map(function($ar) {
                                return ['description' => $ar->description, 'url' => $ar->url];
                            })->toArray());
                        @endphp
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
                                @forelse($existingManufacturers as $index => $mfg)
                                    @php
                                        $mfgName   = $mfg['manufacturer_name'] ?? '';
                                        $mfgPartNo = $mfg['manufacturer_part_number'] ?? '';
                                        $showNa    = !trim($mfgName) && !trim($mfgPartNo);
                                    @endphp
                                    <div class="flex gap-2" id="manufacturer-row-{{ $index }}">
                                        <input type="text" name="manufacturers[{{ $index }}][manufacturer_name]" value="{{ $mfgName }}" placeholder="{{ $showNa ? 'N/A' : 'Manufacturer' }}"
                                               class="w-1/2 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs text-[#0A1A25] font-medium">
                                        <input type="text" name="manufacturers[{{ $index }}][manufacturer_part_number]" value="{{ $mfgPartNo }}" placeholder="{{ $showNa ? 'N/A' : 'Part Number' }}"
                                               class="flex-1 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs text-[#0A1A25] font-medium">
                                        <button type="button" onclick="removeRow('manufacturer-row-{{ $index }}')" class="text-red-300 hover:text-red-500 transition-colors {{ $index === 0 ? 'opacity-50 cursor-not-allowed' : '' }}" {{ $index === 0 ? 'disabled' : '' }}>
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </div>
                                @empty
                                    <div class="flex gap-2" id="manufacturer-row-0">
                                        <input type="text" name="manufacturers[0][manufacturer_name]" placeholder="Manufacturer"
                                               class="w-1/2 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs text-[#0A1A25] font-medium">
                                        <input type="text" name="manufacturers[0][manufacturer_part_number]" placeholder="Part Number"
                                               class="flex-1 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs text-[#0A1A25] font-medium">
                                        <button type="button" class="text-red-300 opacity-50 cursor-not-allowed" disabled>
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Resources Card -->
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
                                @forelse($existingResources as $index => $resource)
                                    <div class="flex gap-2" id="resource-row-{{ $index }}">
                                        <input type="text" name="app_resources[{{ $index }}][description]" value="{{ $resource['description'] }}" placeholder="Label"
                                               class="w-1/3 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs">
                                        <input type="url" name="app_resources[{{ $index }}][url]" value="{{ $resource['url'] }}" placeholder="https://..."
                                               class="flex-1 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs">
                                        <button type="button" onclick="removeRow('resource-row-{{ $index }}')" class="text-red-400 hover:text-red-600">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </div>
                                @empty
                                    <div class="flex gap-2" id="resource-row-0">
                                        <input type="text" name="app_resources[0][description]" placeholder="Label"
                                               class="w-1/3 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs">
                                        <input type="url" name="app_resources[0][url]" placeholder="https://..."
                                               class="flex-1 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-xs">
                                        <button type="button" class="text-red-300 opacity-50 cursor-not-allowed" disabled>
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Specs Card -->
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
                                @forelse($specRows as $index => $spec)
                                    <div class="flex gap-2 items-center" id="spec-row-{{ $index }}">
                                        <input type="text" name="specifications[{{ $index }}][key]" value="{{ $spec['key'] ?? '' }}" placeholder="Key" class="w-1/2 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-[11px] font-semibold text-[#0B2B4A] bg-gray-50/50">
                                        <input type="text" name="specifications[{{ $index }}][value]" value="{{ $spec['value'] ?? '' }}" placeholder="Value" class="flex-1 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-[11px]">
                                        <button type="button" onclick="removeSpecRow('spec-row-{{ $index }}')" class="text-red-300 hover:text-red-500 {{ $index === 0 ? 'opacity-50 cursor-not-allowed' : '' }}" {{ $index === 0 ? 'disabled' : '' }}>
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </div>
                                @empty
                                    <div class="flex gap-2 items-center" id="spec-row-0">
                                        <input type="text" name="specifications[0][key]" placeholder="Key" class="w-1/2 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-[11px] font-semibold text-[#0B2B4A] bg-gray-50/50">
                                        <input type="text" name="specifications[0][value]" placeholder="Value" class="flex-1 rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-[11px]">
                                        <button type="button" class="text-red-300 opacity-50 cursor-not-allowed" disabled>
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                    </div>{{-- end right column --}}
                </div>{{-- end 2-col grid --}}

                <!-- Part Media & Documents -->
                <div class="mt-8 pt-6 border-t border-[#E5E9F0]">
                    <div class="flex items-center gap-2 mb-6">
                        <div class="w-1.5 h-4 bg-[#0B2B4A] rounded-full"></div>
                        <h2 class="text-[11px] font-bold text-[#0B2B4A] uppercase tracking-widest">Part Media &amp; Documents</h2>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div x-data="imageUploader({{ $part->partImages->count() }})" class="space-y-4">
                            <label class="text-[13px] font-medium text-[#4E5A66] uppercase tracking-tight block">Part Images <span class="text-red-500">*</span></label>
                            
                            <!-- Existing Images Grid -->
                            @if($part->partImages->count() > 0)
                                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Current Images</p>
                                <div class="grid grid-cols-3 sm:grid-cols-4 gap-3 mb-6">
                                    <!-- Image Container with ID -->
                                    @foreach($part->partImages as $img)
                                        <div id="image-container-{{ $img->id }}" class="relative group aspect-square rounded-xl border border-[#E5E9F0] overflow-hidden bg-white shadow-sm ring-1 ring-black/5">
                                            <img src="{{ $img->image_url }}" class="w-full h-full object-contain p-2">
                                            
                                            <!-- Status Badge -->
                                            @if($img->status === 'pending')
                                                <span class="absolute top-2 left-2 px-2 py-0.5 rounded-full bg-amber-100 text-amber-700 text-[10px] font-bold border border-amber-200">New</span>
                                            @endif

                                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                                                <button type="button" onclick="deleteImage({{ $part->id }}, {{ $img->id }})" 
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
                                        <span class="text-[10px] text-gray-400" x-text="currentTotal + '/5 total'"></span>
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
                            function imageUploader(initialCount = 0) {
                                return {
                                    initialCount: initialCount,
                                    localImages: [],
                                    // Start with one empty slot only if we have room
                                    externalUrls: initialCount < 5 ? [{ value: '' }] : [],
                                    error: null,
                                    maxFiles: 5,

                                    init() {
                                        this.cleanupEmptyExternal();
                                        window.addEventListener('image-deleted', () => {
                                            if (this.initialCount > 0) {
                                                this.initialCount--;
                                                // If we have room and no external input, add one
                                                if (this.currentTotal < this.maxFiles && this.externalUrls.length === 0) {
                                                    this.externalUrls.push({ value: '' });
                                                }
                                            }
                                        });
                                    },

                                    get currentTotal() {
                                        // Count only valid (non-empty) external URLs + local + existing
                                        const validExternal = this.externalUrls.filter(u => u.value.trim() !== '').length;
                                        return this.initialCount + this.localImages.length + validExternal;
                                    },

                                    checkTotalLimit(newCount = 0) {
                                        if (this.currentTotal + newCount > this.maxFiles) {
                                            this.error = `Maximum ${this.maxFiles} images allowed total.`;
                                            setTimeout(() => { this.error = null; }, 3000);
                                            return false;
                                        }
                                        return true;
                                    },

                                    cleanupEmptyExternal() {
                                        // If we reached the limit, remove any empty external URL slots to avoid confusion
                                        if (this.currentTotal >= this.maxFiles) {
                                            this.externalUrls = this.externalUrls.filter(u => u.value.trim() !== '');
                                        }
                                    },

                                    handleFileSelect(event) {
                                        this.error = null;
                                        const files = event.target.files;
                                        const maxSize = 5 * 1024 * 1024; // 5MB

                                        if (!this.checkTotalLimit(files.length)) {
                                             this.updateFileInput(event.target);
                                             return;
                                        }

                                        let validFiles = [];
                                        Array.from(files).forEach(file => {
                                            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                                                this.error = 'Only JPG, PNG, and WEBP files allowed.';
                                                return;
                                            }
                                            if (file.size > maxSize) {
                                                this.error = 'File size must be less than 5MB.';
                                                return;
                                            }
                                            validFiles.push(file);
                                        });

                                        if (this.error && validFiles.length === 0) {
                                            this.updateFileInput(event.target);
                                            return;
                                        }

                                        const readFile = (file) => {
                                            return new Promise((resolve) => {
                                                const reader = new FileReader();
                                                reader.onload = (e) => resolve({
                                                    url: e.target.result,
                                                    name: file.name,
                                                    file: file
                                                });
                                                reader.readAsDataURL(file);
                                            });
                                        };

                                        Promise.all(validFiles.map(file => readFile(file))).then(items => {
                                            items.forEach(item => this.localImages.push(item));
                                            this.cleanupEmptyExternal();
                                            this.updateFileInput(event.target);
                                        });
                                    },

                                    removeLocal(index) {
                                        this.localImages.splice(index, 1);
                                        this.error = null;
                                        const input = document.querySelector('input[name="images[]"]');
                                        this.updateFileInput(input);
                                        
                                        // If we made space, ensure there is an empty external slot if none exists
                                        if (this.currentTotal < this.maxFiles && this.externalUrls.length === 0) {
                                            this.externalUrls.push({ value: '' });
                                        } else if (this.currentTotal < this.maxFiles && !this.externalUrls.some(u => u.value === '')) {
                                             this.externalUrls.push({ value: '' });
                                        }
                                    },

                                    updateFileInput(input) {
                                        const dt = new DataTransfer();
                                        this.localImages.forEach(imgObj => {
                                            if (imgObj.file) dt.items.add(imgObj.file);
                                        });
                                        input.files = dt.files;
                                    },

                                    addExternal() {
                                        if (!this.checkTotalLimit(1)) return;
                                        this.externalUrls.push({ value: '' });
                                    },

                                    removeExternal(index) {
                                        this.externalUrls.splice(index, 1);
                                        this.error = null;
                                         // If we removed a filled one and fell below limit, add empty slot if needed
                                        if (this.currentTotal < this.maxFiles && this.externalUrls.length === 0) {
                                            this.externalUrls.push({ value: '' });
                                        }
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
                        <div class="space-y-6">
                            
                            <!-- Local Document Upload -->
                            <div x-data="documentUploader()">
                                <label class="text-[13px] font-medium text-[#4E5A66] uppercase tracking-tight block mb-2">Upload Local Documents <span class="text-[#9AA6B6] font-normal">(PDF, DOC, etc)</span></label>
                                
                                <div class="border-2 border-dashed border-[#E5E9F0] rounded-xl p-6 text-center hover:border-[#0B2B4A] hover:bg-blue-50/30 transition-all bg-white cursor-pointer relative"
                                     :class="{'border-red-300 bg-red-50': error}">
                                     
                                    <input type="file" multiple class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                           @change="handleFileSelect">
                                           
                                    <div class="space-y-1 pointe-events-none">
                                        <svg class="w-8 h-8 text-[#0B2B4A] mx-auto opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                        <p class="text-sm font-bold text-[#0A1A25]">Click or Drag Documents</p>
                                    </div>
                                </div>
                                
                                <div x-show="error" class="text-xs text-red-500 font-medium mt-2" x-text="error"></div>
                                
                                <!-- Hidden Real Input -->
                                <input type="file" name="files[]" multiple class="hidden" x-ref="filesInput">

                                <!-- File List with Name Edit -->
                                <div class="mt-4 space-y-3" x-show="files.length > 0">
                                    <template x-for="(fileObj, index) in files" :key="index">
                                        <div class="flex items-center gap-3 p-3 bg-gray-50 border border-gray-200 rounded-lg">
                                            <div class="bg-white p-2 rounded-md border border-gray-100 text-gray-500">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 011.414.586l5.414 5.414a1 1 0 01.586 1.414V19a2 2 0 01-2 2z"/></svg>
                                            </div>
                                            <div class="flex-1 min-w-0 grid gap-1">
                                                <label class="text-[10px] font-bold text-gray-400 uppercase">Display Name</label>
                                                <input type="text" name="file_names[]" x-model="fileObj.customName" 
                                                       class="w-full text-sm font-medium text-gray-900 bg-white border border-gray-300 rounded px-2 py-1 focus:border-[#0B2B4A] focus:ring-1 focus:ring-[#0B2B4A]">
                                                <p class="text-[10px] text-gray-400 truncate" x-text="fileObj.file.name"></p>
                                            </div>
                                            <button type="button" @click="removeFile(index)" class="text-gray-400 hover:text-red-500 p-2">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            <script>
                                function documentUploader() {
                                    return {
                                        files: [],
                                        error: null,
                                        handleFileSelect(event) {
                                            this.error = null;
                                            const newFiles = Array.from(event.target.files);
                                            const maxSize = 10 * 1024 * 1024; // 10MB
                                            
                                            // Process each file
                                            newFiles.forEach(file => {
                                                if (file.size > maxSize) {
                                                    this.error = 'Some files were skipped (Max 10MB allowed)';
                                                    return;
                                                }
                                                // Add to list with default name = filename (without extension looks cleaner, but let's keep it simple)
                                                // Actually removing extension for "Name" is nice.
                                                let name = file.name;
                                                try { name = name.replace(/\.[^/.]+$/, ""); } catch(e){}

                                                this.files.push({
                                                    file: file,
                                                    customName: name
                                                });
                                            });
                                            
                                            // Clear the trigger input so same files can be selected again if needed (though we handle uniqueness via list)
                                            event.target.value = '';
                                            this.updateInput();
                                        },
                                        removeFile(index) {
                                            this.files.splice(index, 1);
                                            this.updateInput();
                                        },
                                        updateInput() {
                                            const dt = new DataTransfer();
                                            this.files.forEach(f => dt.items.add(f.file));
                                            this.$refs.filesInput.files = dt.files;
                                        }
                                    }
                                }
                            </script>

                            <div class="h-px bg-gray-100 my-4"></div>

                            <label class="text-[13px] font-medium text-[#4E5A66] uppercase tracking-tight block">Reference Links <span class="text-[#9AA6B6] font-normal">(multiple allowed)</span></label>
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
                                            <div id="file-container-{{ $file->id }}" class="flex items-center justify-between p-2 bg-white border border-[#E5E9F0] rounded-lg">
                                                <div class="flex items-center gap-2 truncate">
                                                    <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"/><path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd"/></svg>
                                                    <span class="text-xs font-medium text-[#0A1A25] truncate">{{ $file->original_name }}</span>
                                                </div>
                                                <button type="button" onclick="deleteFile('{{ route('reviewer.parts.files.delete', ['part' => $part->id, 'fileId' => $file->id]) }}', {{ $file->id }})" class="text-red-500 hover:text-red-600 p-1">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="flex flex-col sm:flex-row justify-end gap-3 pt-6 border-t border-[#E5E9F0]">
                    <a href="{{ route('reviewer.dashboard') }}" 
                       class="px-8 py-3 bg-white border border-[#E5E9F0] text-[#4E5A66] text-sm font-bold rounded-xl hover:bg-gray-50 hover:text-[#0A1A25] transition-all text-center">
                        Cancel Changes
                    </a>
                    <button type="submit" id="submitBtn"
                            class="px-10 py-3 bg-[#0B2B4A] text-white text-sm font-bold rounded-xl hover:bg-[#081f35] transition-all shadow-lg shadow-[#0B2B4A]/10 active:scale-95">
                        Update Part Details
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.2/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    try {
    document.addEventListener('DOMContentLoaded', function() {
        try {
            if (typeof tinymce !== 'undefined') {
                tinymce.init({
                    height: 300,
                    menubar: false,
                    plugins: 'advlist autolink lists link charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table help wordcount',
                    toolbar: 'undo redo | formatselect | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist | removeformat | help',
                    content_style: 'body { font-family: Inter, sans-serif; font-size: 14px; }',
                    branding: false,
                    promotion: false,
                    selector: '#description'
                });
            }
        } catch (e) { /* TinyMCE optional */ }
    });

    // Local image preview: show in upload card AND in main thumbnail gallery (same as external)
    var MAX_IMAGES = 5;
    function revokePreviewUrls(container) {
        if (container && container._previewUrls) {
            container._previewUrls.forEach(function(url) { try { URL.revokeObjectURL(url); } catch (e) {} });
            container._previewUrls = [];
        }
    }
    window.reviewerPreviewImages = function(input) {
        var preview = document.getElementById('reviewer-edit-image-preview') || (input && input.closest && input.closest('form') && input.closest('form').querySelector('[data-image-preview]'));
        var galleryNew = document.getElementById('reviewer-edit-new-images-in-gallery');
        if (!preview || !input) return;
        revokePreviewUrls(preview);
        revokePreviewUrls(galleryNew);
        preview._previewUrls = [];
        preview.innerHTML = '';
        if (galleryNew) { galleryNew._previewUrls = []; galleryNew.innerHTML = ''; }
        var msgEl = document.getElementById('reviewer-edit-local-upload-message');
        var countEl = document.getElementById('reviewer-edit-local-upload-count');
        if (!input.files || !input.files.length) {
            var p = document.createElement('p');
            p.id = 'reviewer-edit-image-preview-empty';
            p.className = 'w-full text-sm text-[#6B7280] text-center py-4';
            p.textContent = 'No new images selected. New selections will appear here.';
            preview.appendChild(p);
            if (msgEl) { msgEl.classList.add('hidden'); }
            if (countEl) countEl.textContent = '0';
            return;
        }
        var files = Array.from(input.files);
        if (files.length > MAX_IMAGES) {
            var dt = new DataTransfer();
            files.slice(0, MAX_IMAGES).forEach(function(f) { dt.items.add(f); });
            input.files = dt.files;
            files = Array.from(input.files);
        }
        files.forEach(function(file) {
            if (!file.type || !file.type.match(/^image\//)) return;
            var url = URL.createObjectURL(file);
            preview._previewUrls.push(url);
            if (galleryNew) galleryNew._previewUrls.push(url);

            var div = document.createElement('div');
            div.className = 'relative w-28 h-28 sm:w-32 sm:h-32 rounded-xl overflow-hidden border border-[#E5E9F0] bg-gray-50 shrink-0';
            var img = document.createElement('img');
            img.src = url;
            img.alt = file.name || 'Preview';
            img.className = 'absolute inset-0 w-full h-full object-cover';
            img.style.display = 'block';
            img.onerror = function() {
                div.innerHTML = '<span class="text-xs text-red-600 p-2 text-center flex items-center justify-center h-full">' + (file.name || 'Image') + '</span>';
            };
            div.appendChild(img);
            preview.appendChild(div);

            if (galleryNew) {
                var card = document.createElement('div');
                card.className = 'relative aspect-square rounded-2xl overflow-hidden border border-[#E5E9F0] group bg-gray-50 shrink-0';
                var cardImg = document.createElement('img');
                cardImg.src = url;
                cardImg.alt = file.name || 'New image';
                cardImg.className = 'absolute inset-0 w-full h-full object-cover';
                cardImg.onerror = function() { card.innerHTML = '<span class="text-xs text-red-600 p-2 flex items-center justify-center h-full">' + (file.name || 'Image') + '</span>'; };
                card.appendChild(cardImg);
                galleryNew.appendChild(card);
            }
        });
        var n = preview.querySelectorAll('img').length;
        if (msgEl) {
            msgEl.classList.remove('hidden');
            if (countEl) countEl.textContent = n;
        }
    };
    window.previewImages = window.reviewerPreviewImages;

    document.addEventListener('DOMContentLoaded', function() {
        var input = document.getElementById('reviewerEditImagesInput');
        var dropZone = document.getElementById('edit-image-drop-zone');
        if (!input) return;
        input.addEventListener('change', function() { window.reviewerPreviewImages(this); });
        input.addEventListener('input', function() { window.reviewerPreviewImages(this); });
        if (dropZone) {
            dropZone.addEventListener('dragover', function(e) { e.preventDefault(); e.stopPropagation(); this.classList.add('border-[#0B2B4A]', 'bg-gray-50'); });
            dropZone.addEventListener('dragleave', function(e) { e.preventDefault(); this.classList.remove('border-[#0B2B4A]', 'bg-gray-50'); });
            dropZone.addEventListener('drop', function(e) {
                e.preventDefault();
                e.stopPropagation();
                this.classList.remove('border-[#0B2B4A]', 'bg-gray-50');
                var files = e.dataTransfer && e.dataTransfer.files;
                if (!files || !files.length) return;
                var dt = new DataTransfer();
                for (var i = 0; i < Math.min(files.length, MAX_IMAGES); i++) {
                    if (files[i].type && files[i].type.match(/^image\//)) dt.items.add(files[i]);
                }
                if (dt.files.length) {
                    input.files = dt.files;
                    window.reviewerPreviewImages(input);
                }
            });
        }
    });

    window.addImageUrlRow = function() {
        var container = document.getElementById('image-urls-container');
        if (!container) return;
        const row = document.createElement('div');
        row.className = 'flex gap-2 group animate-in fade-in slide-in-from-top-1';
        row.innerHTML = `
            <div class="relative flex-1">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.172 13.828a4 4 0 015.656 0l4 4a4 4 0 01-5.656 5.656l-1.102-1.101" /></svg>
                </span>
                <input type="url" name="image_urls[]" placeholder="https://..." class="w-full rounded-xl border border-[#E5E9F0] pl-10 pr-4 py-2.5 text-sm text-[#0A1A25] font-medium focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all">
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="p-2.5 text-gray-400 hover:text-red-500 transition-colors"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button>
        `;
        container.appendChild(row);
    };

    function nextDsIndex() {
        var c = document.getElementById('datasheets-container');
        return c ? c.querySelectorAll('[id^="datasheet-row-"]').length : 0;
    }
    window.addDatasheetRow = function() {
        var c = document.getElementById('datasheets-container');
        if (!c) return;
        var i = nextDsIndex();
        var row = document.createElement('div');
        row.className = 'grid grid-cols-1 md:grid-cols-2 gap-3 p-3 bg-gray-50 rounded-lg border border-gray-200';
        row.id = 'datasheet-row-' + i;
        row.innerHTML = '<div class="space-y-1"><label class="text-[11px] font-semibold text-gray-500 uppercase">Name</label><input type="text" name="datasheets[' + i + '][source_name]" placeholder="e.g. Product Datasheet or Document Title" class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm"></div><div class="space-y-1 relative"><label class="text-[11px] font-semibold text-gray-500 uppercase">URL / Link</label><div class="flex gap-2"><input type="url" name="datasheets[' + i + '][url]" placeholder="https://..." class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm"><button type="button" onclick="removeRow(\'datasheet-row-' + i + '\')" class="text-red-500 hover:text-red-700"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></div></div>';
        c.appendChild(row);
    };

    window.handleDatasheetFiles = function(triggerInput) {
        var section = document.getElementById('datasheet-files-upload-section');
        var preview = document.getElementById('filePreview') || (section && section.querySelector('[data-datasheet-file-preview]'));
        var container = section && section.querySelector('#datasheet-files-drop-zones');
        if (!preview || !section) return;
        var inputs = section.querySelectorAll('input[name="files[]"]');
        var allFiles = [];
        inputs.forEach(function(inp) {
            if (inp.files) {
                for (var i = 0; i < inp.files.length; i++) allFiles.push(inp.files[i]);
            }
        });
        preview.innerHTML = '';
        if (allFiles.length === 0) {
            var p = document.createElement('p');
            p.id = 'filePreview-empty';
            p.className = 'text-sm text-[#6B7280] text-center py-3';
            p.textContent = 'No documents selected. Selected files will appear here.';
            preview.appendChild(p);
            return;
        }
        allFiles.forEach(function(file) {
            var div = document.createElement('div');
            div.className = 'flex items-center justify-between p-3 bg-blue-50/50 border border-blue-100 rounded-xl';
            div.innerHTML = '<div class="flex items-center gap-3"><div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center"><svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg></div><div class="flex flex-col"><span class="text-xs font-bold text-[#0A1A25]">' + (file.name || 'File') + '</span><span class="text-[10px] text-[#6B7280] uppercase tracking-wider">' + (file.size / 1024 / 1024).toFixed(2) + ' MB</span></div></div>';
            preview.appendChild(div);
        });
        if (container && triggerInput && triggerInput.files && triggerInput.files.length > 0) {
            var existingZones = container.querySelectorAll('.datasheet-file-dropzone');
            var lastInput = existingZones.length && existingZones[existingZones.length - 1].querySelector('input[name="files[]"]');
            if (lastInput === triggerInput) {
                var newZone = document.createElement('div');
                newZone.className = 'relative border-2 border-dashed border-[#E5E9F0] rounded-2xl p-4 text-center hover:border-[#0B2B4A] hover:bg-gray-50/50 transition-all cursor-pointer overflow-hidden group datasheet-file-dropzone';
                newZone.innerHTML = '<input type="file" name="files[]" multiple accept=".pdf,.doc,.docx" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" onchange="handleDatasheetFiles(this)"><div class="pointer-events-none space-y-1"><svg class="w-6 h-6 text-blue-600 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg><p class="text-sm font-bold text-[#0A1A25]">Add more files</p></div>';
                container.appendChild(newZone);
            }
        }
    };
    window.handleFileUpload = window.handleDatasheetFiles;

    var form = document.getElementById('partUpdateForm');
    var btn = document.getElementById('submitBtn');
    if (form && btn) {
        form.addEventListener('submit', function() {
            btn.disabled = true;
            btn.innerHTML = '<svg class="animate-spin -ml-1 mr-3 h-4 w-4 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> UPDATING...';
        });
    }
    window.removeRow = function(id) {
        var el = document.getElementById(id);
        if (el) el.remove();
    };

    window.deleteFile = function(url, id) {
        if (!confirm('Permanently delete this file?')) return;
        var container = document.getElementById('file-container-' + id);
        if (container) {
            container.style.opacity = '0.5';
            container.style.pointerEvents = 'none';
        }
        
        var token = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : '';

        fetch(url, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(function(response) {
            return response.json();
        })
        .then(function(data) {
            if (data.success) {
                if (container) container.remove();
            } else {
                if (container) {
                    container.style.opacity = '1';
                    container.style.pointerEvents = 'auto';
                }
                alert(data.message || 'Error deleting file');
            }
        })
        .catch(function(error) {
            console.error('Error:', error);
            if (container) {
                container.style.opacity = '1';
                container.style.pointerEvents = 'auto';
            }
            alert('An error occurred while deleting the file.');
        });
    };
    } catch (err) {}
</script>

@endpush
