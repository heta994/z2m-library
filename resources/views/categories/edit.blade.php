<x-app-layout :title="'Admin • Edit Category'">
    <div class="space-y-6">
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl p-4">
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

        <nav class="flex items-center gap-2 text-sm text-[#6B7280]">
            <a href="{{ $dashboardRoute }}" class="hover:text-[#0B2B4A] font-medium">Admin Dashboard</a>
            <span>/</span>
            <a href="{{ $indexRoute }}" class="hover:text-[#0B2B4A] font-medium">Categories</a>
            <span>/</span>
            <span class="text-[#0A1A25] font-semibold">Edit category</span>
        </nav>

        <h1 class="text-2xl md:text-3xl font-bold text-[#0A1A25]">Edit Category</h1>

        <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-8 max-w-4xl">
            <form method="POST" action="{{ $updateRoute }}" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Main Info -->
                    <div class="space-y-6">
                        <h3 class="text-lg font-bold text-[#0A1A25] border-b pb-2">Category Details</h3>
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-[#4E5A66] uppercase tracking-tight" for="name">Name <span class="text-red-500">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required
                                   class="w-full rounded-xl border border-[#E5E9F0] px-4 py-3 text-sm text-[#0A1A25] placeholder:text-[#9AA6B6] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all font-medium">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-[#4E5A66] uppercase tracking-tight" for="code">Code <span class="text-[#9AA6B6] font-normal">(optional)</span></label>
                            <input type="text" id="code" name="code" value="{{ old('code', $category->code) }}"
                                   class="w-full rounded-xl border border-[#E5E9F0] px-4 py-3 text-sm text-[#0A1A25] placeholder:text-[#9AA6B6] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all font-medium">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-[#4E5A66] uppercase tracking-tight" for="description">Description <span class="text-[#9AA6B6] font-normal">(optional)</span></label>
                            <textarea id="description" name="description" rows="3"
                                      class="w-full rounded-xl border border-[#E5E9F0] px-4 py-3 text-sm text-[#0A1A25] placeholder:text-[#9AA6B6] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/10 transition-all font-medium">{{ old('description', $category->description) }}</textarea>
                        </div>
                    </div>

                    <!-- Subcategories -->
                    <div class="space-y-6">
                        <div class="flex items-center justify-between border-b pb-2">
                            <h3 class="text-lg font-bold text-[#0A1A25]">Subcategories</h3>
                            <button type="button" onclick="addSubcategory()" class="text-xs font-bold text-[#0B2B4A] hover:underline flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                Add Subcategory
                            </button>
                        </div>
                        
                        <div id="subcategories-container" class="space-y-3 max-h-[500px] overflow-y-auto pr-2">
                            @php
                                $subcats = old('subcategories', $category->subcategories->toArray());
                            @endphp
                            
                            @foreach($subcats as $index => $sub)
                                <div class="p-3 bg-gray-50 rounded-lg border border-gray-200 relative group" id="sub-row-{{ $index }}">
                                    @if(isset($sub['id']))
                                        <input type="hidden" name="subcategories[{{ $index }}][id]" value="{{ $sub['id'] }}">
                                    @endif
                                    
                                    <div class="grid grid-cols-1 gap-3">
                                        <div class="space-y-1">
                                            <label class="text-[10px] font-bold text-gray-500 uppercase">Short Name (Code) <span class="text-red-500">*</span></label>
                                            <input type="text" name="subcategories[{{ $index }}][name]" value="{{ $sub['name'] ?? '' }}" required placeholder="e.g. EMS"
                                                   class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm">
                                        </div>
                                        <div class="space-y-1">
                                            <label class="text-[10px] font-bold text-gray-500 uppercase">Full Name</label>
                                            <input type="text" name="subcategories[{{ $index }}][long_name]" value="{{ $sub['long_name'] ?? '' }}" placeholder="e.g. Electronic Module Sensor"
                                                   class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm">
                                        </div>
                                    </div>
                                    
                                    <button type="button" onclick="removeSubcategory('sub-row-{{ $index }}')" 
                                            class="absolute top-2 right-2 text-gray-400 hover:text-red-500 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                            @endforeach
                            
                            @if(count($subcats) === 0)
                                <p id="no-subcats-msg" class="text-sm text-gray-400 text-center py-4 italic">No subcategories defined.</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-6 border-t border-[#E5E9F0]">
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#0B2B4A] text-white text-sm font-bold rounded-xl hover:bg-[#0a2340] transition shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Update Category
                    </button>
                    <a href="{{ $indexRoute }}" class="text-sm font-medium text-[#6B7280] hover:text-[#0B2B4A]">Cancel</a>
                </div>
            </form>
        </div>
    </div>
    
    @push('scripts')
    <script>
        function getNextSubIndex() {
            const container = document.getElementById('subcategories-container');
            return container.querySelectorAll('div[id^="sub-row-"]').length + 
                   (document.querySelectorAll('input[type="hidden"][name^="subcategories"]').length || 0) + 100; // safe buffer
            // A safer way if indices don't need to be sequential 0..N for PHP (PHP handles explicit keys well if unique)
            // But PHP defaults to array if keys are integers. We should use timestamp or just counting.
            // Let's use Date.now() to avoid collisions.
        }

        window.addSubcategory = function() {
            const container = document.getElementById('subcategories-container');
            const msg = document.getElementById('no-subcats-msg');
            if (msg) msg.remove();

            const index = 'new_' + Date.now();
            const row = document.createElement('div');
            row.className = 'p-3 bg-gray-50 rounded-lg border border-gray-200 relative group animate-in fade-in slide-in-from-top-1';
            row.id = 'sub-row-' + index;
            
            row.innerHTML = `
                <div class="grid grid-cols-1 gap-3">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-500 uppercase">Short Name (Code) <span class="text-red-500">*</span></label>
                        <input type="text" name="subcategories[${index}][name]" required placeholder="e.g. EMS"
                               class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-500 uppercase">Full Name</label>
                        <input type="text" name="subcategories[${index}][long_name]" placeholder="e.g. Electronic Module Sensor"
                               class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm">
                    </div>
                </div>
                <button type="button" onclick="removeSubcategory('sub-row-${index}')" 
                        class="absolute top-2 right-2 text-gray-400 hover:text-red-500 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            `;
            container.appendChild(row);
        };

        window.removeSubcategory = function(id) {
            const el = document.getElementById(id);
            if (el) el.remove();
        };
    </script>
    @endpush
</x-app-layout>
