<form method="POST" action="{{ route('profile.contributor.update') }}" class="space-y-6">
    @csrf
    @method('PATCH')

    @if(session('contributor-updated'))
        <div class="rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700">
            {{ session('contributor-updated') }}
        </div>
    @endif

    <!-- Personal Info Section -->
    <div class="space-y-5">
        <h3 class="text-base font-semibold text-[#0A1A25] border-b border-[#E5E9F0] pb-2">Personal Info</h3>
        
        <!-- Full Name -->
        <div class="space-y-2">
            <label for="name" class="text-sm font-medium text-[#0A1A25]">Full Name</label>
            <input type="text" 
                   name="name" 
                   id="name" 
                   value="{{ old('name', $user->name ?? '') }}"
                   class="w-full px-4 py-2.5 border border-[#E5E9F0] rounded-xl focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] outline-none transition"
                   placeholder="Enter your full name">
            @error('name')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Organization Name -->
        <div class="space-y-2">
            <label for="organization_name" class="text-sm font-medium text-[#0A1A25]">Organization Name</label>
            <input type="text" 
                   name="organization_name" 
                   id="organization_name" 
                   value="{{ old('organization_name', $user->organization_name ?? '') }}"
                   class="w-full px-4 py-2.5 border border-[#E5E9F0] rounded-xl focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] outline-none transition"
                   placeholder="Enter your organization name">
            @error('organization_name')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Role Title -->
        <div class="space-y-2">
            <label for="role_title" class="text-sm font-medium text-[#0A1A25]">Role Title</label>
            <input type="text" 
                   name="role_title" 
                   id="role_title" 
                   value="{{ old('role_title', $user->role_title ?? '') }}"
                   class="w-full px-4 py-2.5 border border-[#E5E9F0] rounded-xl focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] outline-none transition"
                   placeholder="e.g., Senior Engineer, Lab Manager, Instructor">
            @error('role_title')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- Contact Info Section -->
    <div class="space-y-5">
        <h3 class="text-base font-semibold text-[#0A1A25] border-b border-[#E5E9F0] pb-2">Contact Info</h3>
        
        <!-- Contact Email -->
        <div class="space-y-2">
            <label for="contact_email" class="text-sm font-medium text-[#0A1A25]">Contact Email</label>
            <input type="email" 
                   name="contact_email" 
                   id="contact_email" 
                   value="{{ old('contact_email', $user->contact_email ?? '') }}"
                   class="w-full px-4 py-2.5 border border-[#E5E9F0] rounded-xl focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] outline-none transition"
                   placeholder="contact@example.com">
            <p class="text-xs text-[#6B7280]">Different from your account email if needed</p>
            @error('contact_email')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Phone Number -->
        <div class="space-y-2">
            <label for="phone_number" class="text-sm font-medium text-[#0A1A25]">Phone Number</label>
            <input type="tel" 
                   name="phone_number" 
                   id="phone_number" 
                   value="{{ old('phone_number', $user->phone_number ?? '') }}"
                   class="w-full px-4 py-2.5 border border-[#E5E9F0] rounded-xl focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] outline-none transition"
                   placeholder="+1 (555) 123-4567">
            @error('phone_number')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- City -->
        <div class="space-y-2">
            <label for="city" class="text-sm font-medium text-[#0A1A25]">City</label>
            <input type="text" 
                   name="city" 
                   id="city" 
                   value="{{ old('city', $user->city ?? '') }}"
                   class="w-full px-4 py-2.5 border border-[#E5E9F0] rounded-xl focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] outline-none transition"
                   placeholder="Enter your city">
            @error('city')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Country -->
        <div class="space-y-2">
            <label for="country" class="text-sm font-medium text-[#0A1A25]">Country</label>
            <select name="country" 
                    id="country"
                    class="w-full px-4 py-2.5 border border-[#E5E9F0] rounded-xl focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] outline-none transition">
                <option value="">Select Country</option>
                @php
                    $countries = [
                        'US' => 'United States',
                        'CA' => 'Canada',
                        'GB' => 'United Kingdom',
                        'AU' => 'Australia',
                        'DE' => 'Germany',
                        'FR' => 'France',
                        'IT' => 'Italy',
                        'ES' => 'Spain',
                        'NL' => 'Netherlands',
                        'BE' => 'Belgium',
                        'CH' => 'Switzerland',
                        'AT' => 'Austria',
                        'SE' => 'Sweden',
                        'NO' => 'Norway',
                        'DK' => 'Denmark',
                        'FI' => 'Finland',
                        'PL' => 'Poland',
                        'CZ' => 'Czech Republic',
                        'IE' => 'Ireland',
                        'PT' => 'Portugal',
                        'GR' => 'Greece',
                        'CN' => 'China',
                        'JP' => 'Japan',
                        'KR' => 'South Korea',
                        'IN' => 'India',
                        'SG' => 'Singapore',
                        'MY' => 'Malaysia',
                        'TH' => 'Thailand',
                        'PH' => 'Philippines',
                        'ID' => 'Indonesia',
                        'VN' => 'Vietnam',
                        'BR' => 'Brazil',
                        'MX' => 'Mexico',
                        'AR' => 'Argentina',
                        'CL' => 'Chile',
                        'CO' => 'Colombia',
                        'ZA' => 'South Africa',
                        'EG' => 'Egypt',
                        'AE' => 'United Arab Emirates',
                        'SA' => 'Saudi Arabia',
                        'IL' => 'Israel',
                        'TR' => 'Turkey',
                        'RU' => 'Russia',
                        'NZ' => 'New Zealand',
                    ];
                @endphp
                @foreach($countries as $code => $name)
                    <option value="{{ $code }}" {{ old('country', $user->country ?? '') == $code ? 'selected' : '' }}>
                        {{ $name }}
                    </option>
                @endforeach
            </select>
            @error('country')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- Professional Info Section -->
    <div class="space-y-5">
        <h3 class="text-base font-semibold text-[#0A1A25] border-b border-[#E5E9F0] pb-2">Professional Info</h3>
        
        <!-- Website -->
        <div class="space-y-2">
            <label for="website" class="text-sm font-medium text-[#0A1A25]">Website</label>
            <input type="url" 
                   name="website" 
                   id="website" 
                   value="{{ old('website', $user->website ?? '') }}"
                   class="w-full px-4 py-2.5 border border-[#E5E9F0] rounded-xl focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] outline-none transition"
                   placeholder="https://example.com">
            @error('website')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- LinkedIn Profile -->
        <div class="space-y-2">
            <label for="linkedin_profile" class="text-sm font-medium text-[#0A1A25]">LinkedIn Profile</label>
            <input type="url" 
                   name="linkedin_profile" 
                   id="linkedin_profile" 
                   value="{{ old('linkedin_profile', $user->linkedin_profile ?? '') }}"
                   class="w-full px-4 py-2.5 border border-[#E5E9F0] rounded-xl focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] outline-none transition"
                   placeholder="https://linkedin.com/in/yourprofile">
            @error('linkedin_profile')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Bio -->
        <div class="space-y-2">
            <label for="bio" class="text-sm font-medium text-[#0A1A25]">Bio</label>
            <textarea name="bio" 
                      id="bio" 
                      rows="4"
                      class="w-full px-4 py-2.5 border border-[#E5E9F0] rounded-xl focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] outline-none transition"
                      placeholder="Tell us about yourself, your background, and expertise...">{{ old('bio', $user->bio ?? '') }}</textarea>
            @error('bio')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Expertise Tags -->
        <div class="space-y-2">
            <label for="expertise_tags" class="text-sm font-medium text-[#0A1A25]">Expertise Tags</label>
            <input type="text" 
                   name="expertise_tags" 
                   id="expertise_tags" 
                   value="{{ old('expertise_tags', $user->expertise_tags ? implode(', ', $user->expertise_tags) : '') }}"
                   class="w-full px-4 py-2.5 border border-[#E5E9F0] rounded-xl focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] outline-none transition"
                   placeholder="e.g., Electronics, Robotics, 3D Printing, Arduino, Raspberry Pi">
            <p class="text-xs text-[#6B7280]">Separate tags with commas</p>
            @error('expertise_tags')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- Read-Only Section -->
    <div class="space-y-4 pt-4 border-t border-[#E5E9F0]">
        <h3 class="text-base font-semibold text-[#0A1A25]">Read-Only (System)</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Verified Status -->
            <div>
                <p class="text-xs uppercase tracking-wide text-[#9AA6B6] mb-1">Verified Status</p>
                <div class="flex items-center gap-2">
                    @if($user->is_verified)
                        <span class="inline-flex items-center gap-1 px-3 py-1 text-xs font-medium text-green-700 bg-green-100 rounded-full">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            Verified
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-3 py-1 text-xs font-medium text-gray-700 bg-gray-100 rounded-full">
                            Not Verified
                        </span>
                    @endif
                </div>
            </div>

            <!-- Joined Date -->
            <div>
                <p class="text-xs uppercase tracking-wide text-[#9AA6B6] mb-1">Joined Date</p>
                <p class="text-sm font-semibold text-[#0A1A25]">{{ $user->created_at->format('F j, Y') }}</p>
            </div>
        </div>
    </div>

    <div class="flex items-center gap-3 pt-4">
        <button type="submit" class="px-6 py-2.5 bg-[#0B2B4A] text-white text-sm font-medium rounded-xl hover:bg-[#0a2340] transition shadow-sm">
            Save Contributor Information
        </button>
    </div>
</form>


