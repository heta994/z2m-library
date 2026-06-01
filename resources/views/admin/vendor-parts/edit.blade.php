<x-app-layout title="Edit Vendor Part">
    <div class="space-y-6">
        <div>
            <h1 class="text-3xl font-bold text-[#0A1A25] mb-2">Edit Vendor Part</h1>
            <p class="text-sm text-[#6B7280]">Update vendor listing information</p>
        </div>

        <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-8">
            <form method="POST" action="{{ route('admin.vendor-parts.update', $partVendor) }}" class="grid gap-6 md:grid-cols-2">
                @csrf
                @method('PUT')
                
                <!-- Left Column -->
                <div class="space-y-5">
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-[#0A1A25]" for="part_id">Part</label>
                        <select id="part_id" name="part_id" required
                                class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/20 bg-white">
                            <option value="">Select part</option>
                            @foreach($parts as $part)
                                <option value="{{ $part->id }}" @selected(old('part_id', $partVendor->part_id) == $part->id)>{{ $part->part_number }} - {{ $part->name }}</option>
                            @endforeach
                        </select>
                        @error('part_id')
                            <p class="text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-medium text-[#0A1A25]" for="vendor_id">Vendor</label>
                        <select id="vendor_id" name="vendor_id" required
                                class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/20 bg-white">
                            <option value="">Select vendor</option>
                            @foreach($vendors as $vendor)
                                <option value="{{ $vendor->id }}" @selected(old('vendor_id', $partVendor->vendor_id) == $vendor->id)>{{ $vendor->name }}</option>
                            @endforeach
                        </select>
                        @error('vendor_id')
                            <p class="text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-medium text-[#0A1A25]" for="vendor_company_name">Vendor company name (optional)</label>
                        <input type="text" id="vendor_company_name" name="vendor_company_name" value="{{ old('vendor_company_name', $partVendor->vendor_company_name) }}" placeholder="e.g. Acme Electronics"
                               class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/20">
                        <p class="text-xs text-[#6B7280]">Admin can add or override display name for this listing.</p>
                        @error('vendor_company_name')
                            <p class="text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-medium text-[#0A1A25]" for="vendor_part_number">Vendor Part Number</label>
                        <input type="text" id="vendor_part_number" name="vendor_part_number" value="{{ old('vendor_part_number', $partVendor->vendor_part_number) }}" required
                               class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/20">
                        @error('vendor_part_number')
                            <p class="text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <!-- Right Column -->
                <div class="space-y-5">
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-[#0A1A25]" for="product_url">Product URL</label>
                        <input type="url" id="product_url" name="product_url" value="{{ old('product_url', $partVendor->product_url) }}"
                               class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/20">
                        @error('product_url')
                            <p class="text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-medium text-[#0A1A25]" for="status">Status</label>
                        <select id="status" name="status" required
                                class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/20 bg-white">
                            <option value="pending" @selected(old('status', $partVendor->status) == 'pending')>Pending</option>
                            <option value="approved" @selected(old('status', $partVendor->status) == 'approved')>Approved</option>
                            <option value="rejected" @selected(old('status', $partVendor->status) == 'rejected')>Rejected</option>
                        </select>
                        @error('status')
                            <p class="text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-3 py-2">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $partVendor->is_active))
                               class="w-4 h-4 text-[#0B2B4A] border-[#E5E9F0] rounded focus:ring-[#0B2B4A]">
                        <label class="text-sm font-medium text-[#0A1A25]" for="is_active">Listing is Active</label>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="md:col-span-2 flex justify-between gap-3 pt-4 border-t border-[#E5E9F0]">
                    <a href="{{ route('admin.dashboard') }}"
                       class="px-6 py-2.5 bg-white border border-[#E5E9F0] text-[#0A1A25] text-sm font-medium rounded-xl hover:bg-gray-50 transition">
                        Back to Dashboard
                    </a>
                    <div class="flex gap-3">
                        <button type="button" onclick="window.history.back()"
                                class="px-6 py-2.5 bg-white border border-[#E5E9F0] text-[#0A1A25] text-sm font-medium rounded-xl hover:bg-gray-50 transition">
                            Cancel
                        </button>
                        <button type="submit"
                                class="px-6 py-2.5 bg-[#0B2B4A] text-white text-sm font-medium rounded-xl hover:bg-[#0a2340] transition">
                            Update Vendor Part
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>


