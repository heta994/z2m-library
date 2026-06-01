<form method="POST" action="{{ route('profile.vendor.update') }}" class="space-y-5">
    @csrf
    @method('PATCH')

    @if(session('vendor-updated'))
        <div class="rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700">
            {{ session('vendor-updated') }}
        </div>
    @endif

    <!-- Brand Name -->
    <div class="space-y-2">
        <label for="brand_name" class="text-sm font-medium text-[#0A1A25]">Brand Name</label>
        <input type="text" 
               name="brand_name" 
               id="brand_name" 
               value="{{ old('brand_name', $user->brand_name ?? '') }}"
               class="w-full px-4 py-2.5 border border-[#E5E9F0] rounded-xl focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] outline-none transition"
               placeholder="Enter brand name">
        @error('brand_name')
            <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Company Name -->
    <div class="space-y-2">
        <label for="company_name" class="text-sm font-medium text-[#0A1A25]">Company Name</label>
        <input type="text" 
               name="company_name" 
               id="company_name" 
               value="{{ old('company_name', $user->company_name ?? '') }}"
               class="w-full px-4 py-2.5 border border-[#E5E9F0] rounded-xl focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] outline-none transition"
               placeholder="Enter company name">
        @error('company_name')
            <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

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

    <!-- Contact Email -->
    <div class="space-y-2">
        <label for="contact_email" class="text-sm font-medium text-[#0A1A25]">Contact Email</label>
        <input type="email" 
               name="contact_email" 
               id="contact_email" 
               value="{{ old('contact_email', $user->contact_email ?? '') }}"
               class="w-full px-4 py-2.5 border border-[#E5E9F0] rounded-xl focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] outline-none transition"
               placeholder="contact@example.com">
        @error('contact_email')
            <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Phone Number -->
    <div class="space-y-2">
        <label for="contact_phone" class="text-sm font-medium text-[#0A1A25]">Phone Number</label>
        <input type="tel" 
               name="contact_phone" 
               id="contact_phone" 
               value="{{ old('contact_phone', $user->contact_phone ?? '') }}"
               class="w-full px-4 py-2.5 border border-[#E5E9F0] rounded-xl focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] outline-none transition"
               placeholder="+1 (555) 123-4567">
        @error('contact_phone')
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

    <!-- Metadata (as JSON textarea for now, can be enhanced later) -->
    <div class="space-y-2">
        <label for="vendor_metadata" class="text-sm font-medium text-[#0A1A25]">Additional Information (JSON)</label>
        <textarea name="vendor_metadata" 
                  id="vendor_metadata" 
                  rows="4"
                  class="w-full px-4 py-2.5 border border-[#E5E9F0] rounded-xl focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] outline-none transition"
                  placeholder='{"key": "value"}'>{{ old('vendor_metadata', $user->vendor_metadata ? json_encode($user->vendor_metadata, JSON_PRETTY_PRINT) : '') }}</textarea>
        <p class="text-xs text-[#6B7280]">Optional: Additional information in JSON format</p>
        @error('vendor_metadata')
            <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center gap-3 pt-2">
        <button type="submit" class="px-6 py-2.5 bg-[#0B2B4A] text-white text-sm font-medium rounded-xl hover:bg-[#0a2340] transition shadow-sm">
            Save Vendor Information
        </button>
    </div>
</form>


