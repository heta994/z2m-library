<x-app-layout title="Create Kit">
    <div class="space-y-5">

        <!-- Page Header -->
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('admin.kits.index') }}"
                   class="inline-flex items-center gap-1.5 text-xs text-[#9AA6B6] hover:text-[#0B2B4A] font-medium transition mb-2">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to Kits
                </a>
                <h1 class="text-2xl font-bold text-[#0A1A25]">Create Kit</h1>
                <p class="text-sm text-[#6B7280] mt-0.5">Choose components from the library, set quantities, then name your kit.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.kits.store') }}" id="kit-form"
              x-data="kitBuilder()" x-init="init()">
            @csrf

            <!-- Hidden inputs generated from Alpine state -->
            <template x-for="item in selectedItems" :key="item.id">
                <span>
                    <input type="hidden" :name="'part_ids[]'" :value="item.id">
                    <input type="hidden" :name="'quantities[' + item.id + ']'" :value="item.quantity">
                </span>
            </template>

            <!-- ── Main 2-column grid ── -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">

                {{-- ═══ LEFT: Parts Picker (2/3 width) ═══ --}}
                <div class="lg:col-span-2 order-2 lg:order-1">
                    <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm overflow-hidden">

                        <!-- Picker Header -->
                        <div class="px-5 py-4 border-b border-[#E5E9F0] flex items-center justify-between">
                            <div>
                                <h2 class="text-base font-bold text-[#0A1A25]">Select Components</h2>
                                <p class="text-xs text-[#9AA6B6] mt-0.5">Click a part to add it. Set the quantity after adding.</p>
                            </div>
                            <span class="text-xs font-bold px-3 py-1 rounded-full transition"
                                  :class="selectedItems.length ? 'bg-[#0B2B4A] text-white' : 'bg-gray-100 text-[#6B7280]'"
                                  x-text="selectedItems.length + ' selected'"></span>
                        </div>

                        <!-- Search -->
                        <div class="px-5 py-3 bg-gray-50/50 border-b border-[#E5E9F0]">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-[#9AA6B6]">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                                <input type="text" x-model="search"
                                       placeholder="Search by name or part number..."
                                       class="w-full pl-10 pr-4 py-2.5 bg-white border border-[#E5E9F0] rounded-xl text-sm focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] outline-none">
                            </div>
                        </div>

                        <!-- Parts List -->
                        <div class="divide-y divide-[#F3F4F6] overflow-y-auto" style="max-height: 580px;">

                            @foreach($parts as $part)
                                @php
                                    $img     = $part->primary_image_url;
                                    $catName = $part->category->name ?? '';
                                @endphp

                                <!-- Wrapper: highlighted when selected -->
                                <div x-show="matchesSearch('{{ addslashes($part->name) }}', '{{ addslashes($part->part_number) }}')"
                                     class="transition-colors"
                                     :class="isSelected({{ $part->id }}) ? 'bg-[#EFF6FF]' : 'hover:bg-gray-50'">

                                    <!-- Main row -->
                                    <div class="flex items-center gap-4 px-5 py-3.5 cursor-pointer select-none"
                                         @click="togglePart({{ $part->id }})">

                                        <!-- Checkbox -->
                                        <div class="w-5 h-5 rounded-md border-2 flex items-center justify-center flex-shrink-0 transition-all"
                                             :class="isSelected({{ $part->id }}) ? 'bg-[#0B2B4A] border-[#0B2B4A]' : 'border-gray-300 bg-white'">
                                            <svg x-show="isSelected({{ $part->id }})" class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </div>

                                        <!-- Thumbnail -->
                                        <div class="w-12 h-12 flex-shrink-0 rounded-xl bg-gray-50 border border-gray-100 overflow-hidden flex items-center justify-center">
                                            @if($img)
                                                <img src="{{ $img }}" alt="{{ $part->name }}"
                                                     class="w-full h-full object-contain p-1"
                                                     onerror="this.style.display='none'">
                                            @else
                                                <svg class="w-5 h-5 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01"/>
                                                </svg>
                                            @endif
                                        </div>

                                        <!-- Name + Part Number -->
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-semibold text-[#0A1A25] truncate">{{ $part->name }}</p>
                                            <p class="text-xs font-mono text-[#6B7280] mt-0.5">{{ $part->part_number }}</p>
                                        </div>

                                        <!-- Category badge -->
                                        @if($catName)
                                            <span class="text-[11px] bg-gray-100 text-[#6B7280] px-2.5 py-1 rounded-full flex-shrink-0 hidden sm:inline-block">
                                                {{ $catName }}
                                            </span>
                                        @endif

                                        <!-- Selected indicator arrow -->
                                        <div class="flex-shrink-0 w-5 text-right">
                                            <svg x-show="isSelected({{ $part->id }})"
                                                 class="w-4 h-4 text-[#0B2B4A] inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </div>
                                    </div>

                                    <!-- ─── Quantity Row (expands when selected) ─── -->
                                    <div x-show="isSelected({{ $part->id }})" x-cloak
                                         x-transition:enter="transition ease-out duration-150"
                                         x-transition:enter-start="opacity-0 -translate-y-1"
                                         x-transition:enter-end="opacity-100 translate-y-0"
                                         @click.stop
                                         class="flex items-center gap-4 px-5 pb-3.5 pl-[72px]">

                                        <div class="flex items-center gap-3 bg-white border border-[#DBEAFE] rounded-xl px-4 py-2.5 shadow-sm">
                                            <span class="text-xs font-bold text-[#0B2B4A] uppercase tracking-wide">Quantity</span>

                                            <div class="flex items-center gap-2 ml-2">
                                                <!-- Minus -->
                                                <button type="button"
                                                        @click.prevent="adjustQty({{ $part->id }}, -1)"
                                                        class="w-7 h-7 rounded-lg border border-[#E5E9F0] bg-gray-50 hover:bg-red-50 hover:border-red-200 hover:text-red-600 flex items-center justify-center text-[#0A1A25] font-bold text-base leading-none transition select-none">
                                                    −
                                                </button>

                                                <!-- Number input -->
                                                <input type="number"
                                                       :value="getQty({{ $part->id }})"
                                                       @change="setQty({{ $part->id }}, $event.target.value)"
                                                       @click.stop
                                                       min="1" max="9999"
                                                       class="w-14 h-7 text-center border border-[#E5E9F0] rounded-lg text-sm font-bold text-[#0A1A25] focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] outline-none bg-white">

                                                <!-- Plus -->
                                                <button type="button"
                                                        @click.prevent="adjustQty({{ $part->id }}, +1)"
                                                        class="w-7 h-7 rounded-lg border border-[#E5E9F0] bg-gray-50 hover:bg-green-50 hover:border-green-200 hover:text-green-700 flex items-center justify-center text-[#0A1A25] font-bold text-base leading-none transition select-none">
                                                    +
                                                </button>
                                            </div>

                                            <span class="text-xs text-[#9AA6B6] font-medium"
                                                  x-text="getQty({{ $part->id }}) === 1 ? 'unit' : 'units'"></span>
                                        </div>

                                        <!-- Remove link -->
                                        <button type="button" @click="removePart({{ $part->id }})"
                                                class="text-xs text-[#9AA6B6] hover:text-red-500 transition font-medium">
                                            Remove
                                        </button>
                                    </div>

                                </div>
                            @endforeach

                            <!-- Empty search state -->
                            <div x-show="visibleCount === 0" x-cloak
                                 class="py-12 text-center text-sm text-[#9AA6B6]">
                                <svg class="w-8 h-8 mx-auto mb-3 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                No parts match your search.
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ═══ RIGHT: Kit Details + Preview (1/3 width) ═══ --}}
                <div class="lg:col-span-1 flex flex-col gap-4 order-1 lg:order-2">

                    <!-- Kit Details Form -->
                    <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-5 space-y-4">
                        <h2 class="text-base font-bold text-[#0A1A25]">Kit Details</h2>

                        <div>
                            <label class="block text-xs font-bold text-[#6B7280] uppercase tracking-wider mb-1.5">
                                Kit Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                   placeholder="e.g. Starter Motor Kit"
                                   class="w-full px-3.5 py-2.5 border rounded-xl text-sm focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] outline-none
                                          @error('name') border-red-300 bg-red-50 @else border-[#E5E9F0] @enderror">
                            @error('name')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-[#6B7280] uppercase tracking-wider mb-1.5">
                                Description
                            </label>
                            <textarea name="description" rows="3"
                                      placeholder="What is this kit used for?"
                                      class="w-full px-3.5 py-2.5 border border-[#E5E9F0] rounded-xl text-sm resize-none focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] outline-none">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        @error('part_ids')
                            <div class="flex items-start gap-2 text-xs text-red-600 bg-red-50 border border-red-200 rounded-xl px-3.5 py-2.5">
                                <svg class="w-3.5 h-3.5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                Please select at least one component.
                            </div>
                        @enderror
                    </div>

                    <!-- Live Kit Preview -->
                    <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm overflow-hidden">
                        <div class="px-5 py-3.5 border-b border-[#E5E9F0] flex items-center justify-between">
                            <h3 class="text-sm font-bold text-[#0A1A25]">Kit Preview</h3>
                            <span class="text-[11px] text-[#9AA6B6]"
                                  x-text="selectedItems.length + ' component' + (selectedItems.length !== 1 ? 's' : '')"></span>
                        </div>

                        <!-- Empty state -->
                        <div x-show="selectedItems.length === 0" class="py-10 px-5 text-center">
                            <div class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-gray-50 border-2 border-dashed border-gray-200 flex items-center justify-center">
                                <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                                </svg>
                            </div>
                            <p class="text-xs text-[#9AA6B6]">Select parts to preview your kit</p>
                        </div>

                        <!-- Preview with selections -->
                        <div x-show="selectedItems.length > 0" x-cloak>
                            <!-- Thumbnail mosaic (fixed 40×40 tiles) -->
                            <div class="px-4 pt-3 pb-2 flex flex-wrap gap-1.5">
                                <template x-for="item in selectedItems.slice(0, 16)" :key="item.id">
                                    <div class="w-10 h-10 flex-shrink-0 rounded-lg bg-gray-50 border border-gray-100 overflow-hidden flex items-center justify-center relative">
                                        <template x-if="item.img">
                                            <img :src="item.img" :alt="item.name"
                                                 class="w-full h-full object-contain p-1"
                                                 onerror="this.style.display='none'">
                                        </template>
                                        <template x-if="!item.img">
                                            <svg class="w-4 h-4 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01"/>
                                            </svg>
                                        </template>
                                        <span x-show="item.quantity > 1"
                                              x-text="'×' + item.quantity"
                                              class="absolute bottom-0 right-0 bg-[#0B2B4A] text-white text-[8px] font-bold px-0.5 rounded-tl leading-tight"></span>
                                    </div>
                                </template>
                                <template x-if="selectedItems.length > 16">
                                    <div class="w-10 h-10 flex-shrink-0 rounded-lg bg-[#0B2B4A]/10 border border-[#0B2B4A]/20 flex items-center justify-center">
                                        <span class="text-[10px] font-bold text-[#0B2B4A]" x-text="'+' + (selectedItems.length - 16)"></span>
                                    </div>
                                </template>
                            </div>

                            <!-- Selected items list -->
                            <div class="border-t border-[#F3F4F6] divide-y divide-[#F3F4F6] max-h-72 overflow-y-auto">
                                <template x-for="(item, idx) in selectedItems" :key="item.id">
                                    <div class="flex items-center gap-3 px-4 py-2.5">
                                        <!-- Index -->
                                        <span class="w-5 text-center text-[10px] font-bold text-[#C0C8D2] flex-shrink-0" x-text="idx + 1"></span>

                                        <!-- Thumbnail -->
                                        <div class="w-8 h-8 flex-shrink-0 rounded-lg bg-gray-50 border border-gray-100 overflow-hidden flex items-center justify-center">
                                            <template x-if="item.img">
                                                <img :src="item.img" class="w-full h-full object-contain p-0.5" onerror="this.style.display='none'">
                                            </template>
                                            <template x-if="!item.img">
                                                <svg class="w-3.5 h-3.5 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01"/>
                                                </svg>
                                            </template>
                                        </div>

                                        <!-- Name + part number -->
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs font-semibold text-[#0A1A25] truncate" x-text="item.name"></p>
                                            <p class="text-[10px] text-[#9AA6B6] font-mono truncate" x-text="item.partNumber"></p>
                                        </div>

                                        <!-- Qty badge + remove -->
                                        <div class="flex items-center gap-1.5 flex-shrink-0">
                                            <span class="text-[11px] font-bold text-white bg-[#0B2B4A] px-2 py-0.5 rounded-lg"
                                                  x-text="'×' + item.quantity"></span>
                                            <button type="button" @click="removePart(item.id)"
                                                    class="w-5 h-5 flex items-center justify-center text-gray-300 hover:text-red-500 transition rounded">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <button type="submit"
                            class="w-full px-5 py-3.5 bg-[#0B2B4A] text-white text-sm font-bold rounded-xl hover:bg-[#0a2340] transition shadow-sm">
                        Create Kit
                    </button>
                    <a href="{{ route('admin.kits.index') }}"
                       class="block w-full text-center px-5 py-2.5 border border-[#E5E9F0] text-[#6B7280] text-sm font-medium rounded-xl hover:bg-gray-50 transition">
                        Cancel
                    </a>
                </div>

            </div>
        </form>
    </div>

    @push('scripts')
    @php
        $allPartsJson = $parts->map(function($p) {
            return [
                'id'         => $p->id,
                'name'       => $p->name,
                'partNumber' => $p->part_number,
                'img'        => $p->primary_image_url ?? '',
            ];
        })->values()->toArray();
    @endphp
    <script>
    function kitBuilder() {
        const ALL_PARTS = @json($allPartsJson);

        const oldIds  = @json(old('part_ids', []));
        const oldQtys = @json(old('quantities', []));

        const preIds   = Array.isArray(oldIds) ? oldIds.map(id => parseInt(id)) : [];
        const preItems = preIds.map(id => {
            const p = ALL_PARTS.find(p => p.id === id);
            return p ? { ...p, quantity: Math.max(1, parseInt(oldQtys[id] ?? 1)) } : null;
        }).filter(Boolean);

        return {
            search:        '',
            selectedItems: preItems,
            visibleCount:  ALL_PARTS.length,

            init() {
                this.$watch('search', () => this.updateVisibleCount());
            },

            updateVisibleCount() {
                const q = this.search.toLowerCase().trim();
                if (!q) { this.visibleCount = ALL_PARTS.length; return; }
                this.visibleCount = ALL_PARTS.filter(p =>
                    p.name.toLowerCase().includes(q) || p.partNumber.toLowerCase().includes(q)
                ).length;
            },

            matchesSearch(name, partNumber) {
                const q = this.search.toLowerCase().trim();
                if (!q) return true;
                return name.toLowerCase().includes(q) || partNumber.toLowerCase().includes(q);
            },

            isSelected(id) {
                return this.selectedItems.some(s => s.id === id);
            },

            getQty(id) {
                const item = this.selectedItems.find(s => s.id === id);
                return item ? item.quantity : 1;
            },

            adjustQty(id, delta) {
                const item = this.selectedItems.find(s => s.id === id);
                if (item) item.quantity = Math.max(1, Math.min(9999, item.quantity + delta));
            },

            setQty(id, val) {
                const item = this.selectedItems.find(s => s.id === id);
                if (item) item.quantity = Math.max(1, Math.min(9999, parseInt(val) || 1));
            },

            togglePart(id) {
                if (this.isSelected(id)) {
                    this.removePart(id);
                } else {
                    const p = ALL_PARTS.find(p => p.id === id);
                    if (p) this.selectedItems.push({ ...p, quantity: 1 });
                }
            },

            removePart(id) {
                this.selectedItems = this.selectedItems.filter(s => s.id !== id);
            },
        };
    }
    </script>
    @endpush
</x-app-layout>
