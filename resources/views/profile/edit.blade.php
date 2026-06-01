<x-app-layout title="Profile">
    <div class="space-y-6">
        <!-- Page Header -->
        <div>
            <h1 class="text-3xl font-bold text-[#0A1A25] mb-2">Profile</h1>
            <p class="text-sm text-[#6B7280]">Manage your account information and settings</p>
        </div>

        <!-- Account Information Card -->
        <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-6">
            <h2 class="text-lg font-bold text-[#0A1A25] mb-4">Account Information</h2>
            <div class="space-y-4">
                <div>
                    <p class="text-xs uppercase tracking-wide text-[#9AA6B6] mb-1">Name</p>
                    <p class="text-sm font-semibold text-[#0A1A25]">{{ $user->name }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wide text-[#9AA6B6] mb-1">Email</p>
                    <p class="text-sm font-semibold text-[#0A1A25]">{{ $user->email }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wide text-[#9AA6B6] mb-1">Role</p>
                    <div class="flex flex-wrap gap-2 mt-1">
                        @if($user->roles->count())
                            @foreach($user->roles as $role)
                                <span class="inline-block px-3 py-1 text-xs font-medium text-[#0B2B4A] bg-[#EAF3FF] rounded-full">
                                    {{ ucfirst($role->name) }}
                                </span>
                            @endforeach
                        @else
                            <span class="text-sm text-[#6B7280]">No role assigned</span>
                        @endif
                    </div>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wide text-[#9AA6B6] mb-1">Registered</p>
                    <p class="text-sm text-[#6B7280]">{{ $user->created_at->format('F j, Y') }}</p>
                </div>
            </div>
        </div>

        <!-- Apply for Reviewer or Vendor role -->
        <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-6">
            <h2 class="text-lg font-bold text-[#0A1A25] mb-4">Apply for a role</h2>
            <p class="text-sm text-[#6B7280] mb-4">Request access to add parts (Reviewer) or vendor listings (Vendor). Admin will review and approve. You will receive an email when approved.</p>
            <div class="flex flex-wrap gap-3">
                @if(!$user->hasRole('reviewer'))
                    @php
                        $pendingReviewer = $user->roleRequests()->where('role', 'reviewer')->where('status', 'pending')->exists();
                    @endphp
                    @if($pendingReviewer)
                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-amber-50 text-amber-800 text-sm font-medium">Reviewer application pending – admin will review shortly.</span>
                    @else
                        <form method="POST" action="{{ route('role-requests.store') }}" class="inline">
                            @csrf
                            <input type="hidden" name="role" value="reviewer">
                            <button type="submit" class="px-4 py-2 bg-[#0B2B4A] text-white text-sm font-medium rounded-xl hover:bg-[#0a2340] transition">Apply as Reviewer</button>
                        </form>
                    @endif
                @endif
                @if(!$user->hasRole('vendor'))
                    @php
                        $pendingVendor = $user->roleRequests()->where('role', 'vendor')->where('status', 'pending')->exists();
                    @endphp
                    @if($pendingVendor)
                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-amber-50 text-amber-800 text-sm font-medium">Vendor application pending – admin will review shortly.</span>
                    @else
                        <button type="button" onclick="document.getElementById('vendor-apply-form').classList.toggle('hidden')" class="px-4 py-2 bg-[#0B2B4A] text-white text-sm font-medium rounded-xl hover:bg-[#0a2340] transition">
                            Apply as Vendor
                        </button>
                        <div id="vendor-apply-form" class="hidden mt-4 p-4 bg-gray-50 rounded-xl border border-[#E5E9F0]">
                            <p class="text-sm font-medium text-[#0A1A25] mb-3">Fill in your company details. Admin will review and approve your vendor access.</p>
                            <form method="POST" action="{{ route('role-requests.store') }}" class="space-y-4">
                                @csrf
                                <input type="hidden" name="role" value="vendor">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="space-y-1">
                                        <label for="vendor_company_name" class="text-sm font-medium text-[#0A1A25]">Company Name <span class="text-red-500">*</span></label>
                                        <input id="vendor_company_name" type="text" name="company_name" value="{{ old('company_name') }}" required
                                               class="w-full rounded-lg border border-[#E5E9F0] px-3 py-2 text-sm">
                                        @error('company_name')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
                                    </div>
                                    <div class="space-y-1">
                                        <label for="vendor_website" class="text-sm font-medium text-[#0A1A25]">Website</label>
                                        <input id="vendor_website" type="url" name="website" value="{{ old('website') }}"
                                               placeholder="https://..."
                                               class="w-full rounded-lg border border-[#E5E9F0] px-3 py-2 text-sm">
                                        @error('website')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
                                    </div>
                                </div>
                                <div class="space-y-1">
                                    <label for="vendor_contact_email" class="text-sm font-medium text-[#0A1A25]">Contact Email <span class="text-red-500">*</span></label>
                                    <input id="vendor_contact_email" type="email" name="contact_email" value="{{ old('contact_email', $user->email) }}" required
                                           class="w-full rounded-lg border border-[#E5E9F0] px-3 py-2 text-sm">
                                    @error('contact_email')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
                                </div>
                                <div class="space-y-1">
                                    <label for="vendor_phone_number" class="text-sm font-medium text-[#0A1A25]">Phone Number</label>
                                    <input id="vendor_phone_number" type="text" name="phone_number" value="{{ old('phone_number') }}"
                                           class="w-full rounded-lg border border-[#E5E9F0] px-3 py-2 text-sm">
                                    @error('phone_number')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="space-y-1">
                                        <label for="vendor_city" class="text-sm font-medium text-[#0A1A25]">City</label>
                                        <input id="vendor_city" type="text" name="city" value="{{ old('city') }}"
                                               class="w-full rounded-lg border border-[#E5E9F0] px-3 py-2 text-sm">
                                        @error('city')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
                                    </div>
                                    <div class="space-y-1">
                                        <label for="vendor_country" class="text-sm font-medium text-[#0A1A25]">Country</label>
                                        <input id="vendor_country" type="text" name="country" value="{{ old('country') }}"
                                               class="w-full rounded-lg border border-[#E5E9F0] px-3 py-2 text-sm">
                                        @error('country')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
                                    </div>
                                </div>
                                <div class="space-y-1">
                                    <label for="vendor_additional_information" class="text-sm font-medium text-[#0A1A25]">Additional Information <span class="text-[#9AA6B6] font-normal">(optional)</span></label>
                                    <textarea id="vendor_additional_information" name="additional_information" rows="3"
                                              class="w-full rounded-lg border border-[#E5E9F0] px-3 py-2 text-sm">{{ old('additional_information') }}</textarea>
                                    @error('additional_information')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
                                </div>
                                <div class="flex gap-2">
                                    <button type="submit" class="px-4 py-2 bg-[#0B2B4A] text-white text-sm font-medium rounded-xl hover:bg-[#0a2340] transition">Submit application</button>
                                    <button type="button" onclick="document.getElementById('vendor-apply-form').classList.add('hidden')" class="px-4 py-2 bg-white border border-[#E5E9F0] text-[#0A1A25] text-sm font-medium rounded-xl hover:bg-gray-50 transition">Cancel</button>
                                </div>
                            </form>
                        </div>
                    @endif
                @endif
                @if($user->hasRole('reviewer') && $user->hasRole('vendor'))
                    <span class="text-sm text-[#6B7280]">You have both Reviewer and Vendor roles.</span>
                @endif
            </div>
            @if(session('success'))
                <p class="text-sm text-green-600 mt-3">{{ session('success') }}</p>
            @endif
            @if(session('info'))
                <p class="text-sm text-amber-600 mt-3">{{ session('info') }}</p>
            @endif
        </div>

        <!-- Reviewer Profile Information (only for reviewers) -->
        @if($user->hasRole('reviewer'))
            <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-6">
                <h2 class="text-lg font-bold text-[#0A1A25] mb-4">Reviewer Profile</h2>
                <div class="max-w-2xl">
                    @include('profile.partials.update-reviewer-information-form', ['user' => $user])
                </div>
            </div>
        @endif

        <!-- Vendor Business Information (only for vendors) -->
        @if($user->hasRole('vendor'))
            <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-6">
                <h2 class="text-lg font-bold text-[#0A1A25] mb-4">Vendor Business Details</h2>
                <div class="max-w-2xl">
                    @include('profile.partials.update-vendor-information-form', ['user' => $user])
                </div>
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-6">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-6">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-6">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>

