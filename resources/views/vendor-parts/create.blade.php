<x-app-layout title="Add Vendor Part">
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
                            <span class="text-[#0B2B4A]">Add Vendor Part</span>
                        </div>
                    </li>
                </ol>
            </nav>
            <div class="flex items-end justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-[#0A1A25]">Add Vendor Part</h1>
                    <p class="text-[#6B7280] mt-1 text-sm font-medium">Link your specific marketplace listing to an approved library part.</p>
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

        <form method="POST" action="{{ route('vendor-parts.store') }}" class="space-y-8">
            @csrf
            
            <!-- Row 1: Identification (Full Width) -->
            <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm overflow-hidden">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Part Selection -->
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-[#4E5A66] uppercase tracking-tight" for="part_id">Library Part <span class="text-red-500">*</span></label>
                            <select id="part_id" name="part_id" required
                                    class="w-full rounded-xl border border-[#E5E9F0] px-4 py-3 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-4 focus:ring-[#0B2B4A]/10 bg-white transition-all appearance-none cursor-pointer">
                                <option value="">Select part...</option>
                                @foreach($parts as $part)
                                    <option value="{{ $part->id }}" @selected(old('part_id', request('part_id')) == $part->id)>{{ $part->part_number }} - {{ $part->name }}</option>
                                @endforeach
                            </select>
                            @error('part_id') <p class="text-xs text-red-600 font-medium pl-1">{{ $message }}</p> @enderror
                            @if(auth()->user()->hasRole('reviewer') || auth()->user()->hasRole('admin'))
                            <div class="mt-2 p-3 bg-blue-50 border border-blue-100 rounded-lg flex items-start gap-3">
                                <svg class="w-5 h-5 text-blue-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <div>
                                    <p class="text-xs text-[#0B2B4A] font-medium">Part not in the library?</p>
                                    <a href="{{ route('parts.create') }}" class="text-sm font-bold text-blue-600 hover:text-blue-800 hover:underline">
                                        + Create New Library Part
                                    </a>
                                </div>
                            </div>
                            @endif
                        </div>

                        <!-- Product URL -->
                        <div class="space-y-2 md:col-span-2">
                            <label class="text-sm font-bold text-[#4E5A66] uppercase tracking-tight" for="product_url">Your product / website link</label>
                            <input type="url" id="product_url" name="product_url" value="{{ old('product_url') }}"
                                   placeholder="https://yourstore.com/product/..."
                                   class="w-full rounded-xl border border-[#E5E9F0] px-4 py-3 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-4 focus:ring-[#0B2B4A]/10 transition-all">
                            <p class="text-[11px] text-[#6B7280]">Direct link where customers can view or buy this part on your site.</p>
                        </div>

                        {{-- Hidden Vendor ID if available --}}
                        @if(isset($vendor) && $vendor)
                            <input type="hidden" name="vendor_id" value="{{ $vendor->id }}">
                        @endif
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-4 pb-12">
                <button type="button" onclick="window.history.back()"
                        class="px-5 py-3 bg-white border border-[#E5E9F0] text-[#0A1A25] text-sm font-bold rounded-xl hover:bg-gray-50 transition shadow-sm">
                    Cancel
                </button>
                <button type="submit"
                        class="px-5 py-3 bg-[#0B2B4A] text-white text-sm font-bold rounded-xl hover:bg-[#0a2340] transition shadow-lg shadow-blue-200 flex items-center gap-2">
                    <span>Submit Listing</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
