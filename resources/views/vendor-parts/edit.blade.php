<x-app-layout title="Edit Vendor Part">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Breadcrumb & Header -->
        <div class="mb-8">
            <nav class="flex mb-4" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3 text-xs font-medium text-[#6B7280] uppercase tracking-wider">
                    <li class="inline-flex items-center">
                        <a href="{{ auth()->user()->hasRole('admin') ? route('admin.dashboard') : route('vendor.dashboard') }}" class="hover:text-[#0B2B4A] transition-colors">Dashboard</a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 text-gray-400 mx-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 11.5l-3.293-3.293a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                            <span class="text-[#0B2B4A]">Edit Vendor Part</span>
                        </div>
                    </li>
                </ol>
            </nav>
            <div class="flex items-end justify-between">
                <!-- Big & Bold Part Number Header -->
                <div class="mb-4">
                    <h1 class="text-5xl md:text-6xl font-black text-[#0A1A25] tracking-tighter leading-none mb-1">
                        {{ $vendorPart->part->part_number }}
                    </h1>
                    <p class="text-lg md:text-xl text-[#4E5A66] font-semibold tracking-tight">
                        Editing Marketplace Listing: {{ $vendorPart->part->name }}
                    </p>
                </div>
                @auth
                    @if(auth()->user()->hasRole('admin'))
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-sm text-[#0B2B4A] hover:underline font-bold transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                            Back to Admin
                        </a>
                    @endif
                @endauth
            </div>
        </div>

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 rounded-xl p-4">
                <div class="flex items-center gap-2">
                    <svg class="h-5 w-5 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('vendor-parts.update', $vendorPart) }}" class="space-y-8">
            @csrf
            @method('PUT')
            
            <!-- Row 1: Identification (Full Width) -->
            <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm overflow-hidden">
                <div class="p-5 border-b border-[#E5E9F0] bg-gray-50/50 flex items-center justify-end">
                    @if($vendorPart->status)
                        <div class="flex items-center gap-2">
                            @if($vendorPart->status === 'approved')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-bold text-green-700 bg-green-50 rounded-lg border border-green-200">
                                    <span class="w-2 h-2 rounded-full bg-green-500"></span> Approved
                                </span>
                            @elseif($vendorPart->status === 'pending')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-bold text-orange-700 bg-orange-50 rounded-lg border border-orange-200">
                                    <span class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span> Pending Review
                                </span>
                            @endif
                        </div>
                    @endif
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Part Selection -->
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-[#4E5A66] uppercase tracking-tight" for="part_id">Library Part <span class="text-red-500">*</span></label>
                            <select id="part_id" name="part_id" required
                                    class="w-full rounded-xl border border-[#E5E9F0] px-4 py-3 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-4 focus:ring-[#0B2B4A]/10 bg-white transition-all appearance-none cursor-pointer">
                                <option value="">Select part...</option>
                                @foreach($parts as $part)
                                    <option value="{{ $part->id }}" @selected(old('part_id', $vendorPart->part_id) == $part->id)>{{ $part->part_number }} - {{ $part->name }}</option>
                                @endforeach
                            </select>
                            @error('part_id') <p class="text-xs text-red-600 font-medium pl-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Product URL -->
                        <div class="space-y-2 md:col-span-2">
                            <label class="text-sm font-bold text-[#4E5A66] uppercase tracking-tight" for="product_url">Your product / website link</label>
                            <input type="url" id="product_url" name="product_url" value="{{ old('product_url', $vendorPart->product_url) }}"
                                   placeholder="https://yourstore.com/product/..."
                                   class="w-full rounded-xl border border-[#E5E9F0] px-4 py-3 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-4 focus:ring-[#0B2B4A]/10 transition-all">
                        </div>

                        {{-- Hidden fields --}}
                        <input type="hidden" name="vendor_id" value="{{ $vendorPart->vendor_id }}">
                    </div>
                </div>
            </div>

            @if(auth()->user()->hasRole('admin'))
            <!-- Row 2: Pricing & Logistics (admin only) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Pricing & Inventory -->
                <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm overflow-hidden h-full">
                    <div class="p-5 border-b border-[#E5E9F0] bg-gray-50/50">
                        <h2 class="text-sm font-bold text-[#0A1A25] uppercase tracking-wider flex items-center gap-2">
                            <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Pricing & Inventory
                        </h2>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-[#4E5A66] uppercase tracking-tight" for="price">Unit Price <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <span class="text-[#9AA6B6] text-sm font-bold">₹</span>
                                    </div>
                                    <input type="number" id="price" name="price" value="{{ old('price', $vendorPart->price) }}" step="0.01" min="0" required
                                           class="w-full pl-10 pr-4 py-3 bg-white border border-[#E5E9F0] rounded-xl text-sm focus:ring-4 focus:ring-[#0B2B4A]/10 focus:border-[#0B2B4A] text-[#0A1A25] font-bold">
                                </div>
                                @error('price') <p class="text-xs text-red-600 font-medium pl-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-bold text-[#4E5A66] uppercase tracking-tight" for="currency">Currency Code</label>
                                <input type="text" id="currency" name="currency" value="{{ old('currency', $vendorPart->currency ?? 'INR') }}"
                                       class="w-full px-4 py-3 bg-white border border-[#E5E9F0] rounded-xl text-sm focus:ring-4 focus:ring-[#0B2B4A]/10 focus:border-[#0B2B4A] text-[#0A1A25]">
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-bold text-[#4E5A66] uppercase tracking-tight" for="stock">Available Stock <span class="text-red-500">*</span></label>
                                <input type="number" id="stock" name="stock" value="{{ old('stock', $vendorPart->stock) }}" required min="0"
                                       class="w-full px-4 py-3 bg-white border border-[#E5E9F0] rounded-xl text-sm focus:ring-4 focus:ring-[#0B2B4A]/10 focus:border-[#0B2B4A] text-[#0A1A25]">
                                @error('stock') <p class="text-xs text-red-600 font-medium pl-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-bold text-[#4E5A66] uppercase tracking-tight" for="moq">Min Order Qty (MOQ)</label>
                                <input type="number" id="moq" name="moq" value="{{ old('moq', $vendorPart->moq ?? 1) }}" min="1"
                                       class="w-full px-4 py-3 bg-white border border-[#E5E9F0] rounded-xl text-sm focus:ring-4 focus:ring-[#0B2B4A]/10 focus:border-[#0B2B4A] text-[#0A1A25]">
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Logistics & Details -->
                <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm overflow-hidden h-full">
                    <div class="p-5 border-b border-[#E5E9F0] bg-gray-50/50">
                        <h2 class="text-sm font-bold text-[#0A1A25] uppercase tracking-wider flex items-center gap-2">
                            <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                            Logistics & Details
                        </h2>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-[#4E5A66] uppercase tracking-tight" for="condition">Part Condition</label>
                                <select id="condition" name="condition"
                                        class="w-full rounded-xl border border-[#E5E9F0] px-4 py-3 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-4 focus:ring-[#0B2B4A]/10 bg-white transition-all appearance-none cursor-pointer">
                                    <option value="new" @selected(old('condition', $vendorPart->condition) == 'new')>Brand New</option>
                                    <option value="refurbished" @selected(old('condition', $vendorPart->condition) == 'refurbished')>Refurbished</option>
                                    <option value="oem" @selected(old('condition', $vendorPart->condition) == 'oem')>OEM / Pulled</option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-bold text-[#4E5A66] uppercase tracking-tight" for="lead_time">Lead Time (Ship in days)</label>
                                <input type="number" id="lead_time" name="lead_time" value="{{ old('lead_time', $vendorPart->lead_time) }}" min="0"
                                       class="w-full px-4 py-3 bg-white border border-[#E5E9F0] rounded-xl text-sm focus:ring-4 focus:ring-[#0B2B4A]/10 focus:border-[#0B2B4A] text-[#0A1A25]">
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-bold text-[#4E5A66] uppercase tracking-tight" for="region">Shipping Region</label>
                                <input type="text" id="region" name="region" value="{{ old('region', $vendorPart->region) }}"
                                       placeholder="e.g. National / Gujarat..."
                                       class="w-full px-4 py-3 bg-white border border-[#E5E9F0] rounded-xl text-sm focus:ring-4 focus:ring-[#0B2B4A]/10 focus:border-[#0B2B4A] text-[#0A1A25]">
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-bold text-[#4E5A66] uppercase tracking-tight" for="warranty">Warranty Terms</label>
                                <input type="text" id="warranty" name="warranty" value="{{ old('warranty', $vendorPart->warranty) }}"
                                       class="w-full px-4 py-3 bg-white border border-[#E5E9F0] rounded-xl text-sm focus:ring-4 focus:ring-[#0B2B4A]/10 focus:border-[#0B2B4A] text-[#0A1A25]">
                            </div>
                        </div>

                        <div class="mt-6 space-y-2">
                            <label class="text-sm font-bold text-[#4E5A66] uppercase tracking-tight" for="remarks">Additional Remarks</label>
                            <textarea id="remarks" name="remarks" rows="3"
                                      class="w-full rounded-xl border border-[#E5E9F0] px-4 py-3 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-4 focus:ring-[#0B2B4A]/10 transition-all font-medium">{{ old('remarks', $vendorPart->remarks) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Actions -->
            <div class="bg-gray-50 border border-[#E5E9F0] p-6 rounded-2xl flex items-center justify-end gap-4 shadow-sm mb-12">
                <button type="button" onclick="window.history.back()"
                        class="px-8 py-3 bg-white border border-[#E5E9F0] text-[#0A1A25] text-sm font-bold rounded-xl hover:bg-gray-50 transition shadow-sm">
                    Cancel
                </button>
                <button type="submit"
                        class="px-10 py-3 bg-[#0B2B4A] text-white text-sm font-bold rounded-xl hover:bg-[#0a2340] transition shadow-lg shadow-blue-900/10 flex items-center gap-2">
                    <span>Update Listing</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
