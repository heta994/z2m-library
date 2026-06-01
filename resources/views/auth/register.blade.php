<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-[#0A1A25] mb-2">Create an account</h1>
        <p class="text-sm text-[#6B7280]">Join us to start contributing parts or adding vendor listings</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5" id="register-form">
        @csrf

        <!-- Role Selection (first so we can show vendor fields) -->
        <div class="space-y-2">
            <label for="role" class="text-sm font-medium text-[#0A1A25]">Register As</label>
            <select id="role"
                    name="role"
                    required
                    class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/20 transition bg-white">
                <option value="">Select your role</option>
                <option value="reviewer" {{ old('role') == 'reviewer' ? 'selected' : '' }}>Reviewer (Add Parts)</option>
                <option value="vendor" {{ old('role') == 'vendor' ? 'selected' : '' }}>Vendor (Add Vendor Parts)</option>
            </select>
            @error('role')
                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Reviewer: Name & Email. Vendor: Company Name, Website, Contact Email, Phone, City, Country, Additional Info -->
        <div id="reviewer-fields" class="space-y-5" style="{{ old('role') == 'vendor' ? 'display:none' : '' }}">
            <div class="space-y-2">
                <label for="name" class="text-sm font-medium text-[#0A1A25]">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                       placeholder="Enter your full name"
                       class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] placeholder:text-[#9AA6B6] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/20 transition">
                @error('name')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="space-y-2">
                <label for="email" class="text-sm font-medium text-[#0A1A25]">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                       placeholder="Enter your email"
                       class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] placeholder:text-[#9AA6B6] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/20 transition">
                @error('email')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div id="vendor-fields" class="space-y-5" style="{{ old('role') != 'vendor' ? 'display:none' : '' }}">
            <div class="space-y-2">
                <label for="company_name" class="text-sm font-medium text-[#0A1A25]">Company Name <span class="text-red-500">*</span></label>
                <input id="company_name" type="text" name="company_name" value="{{ old('company_name') }}"
                       placeholder="Your company or business name"
                       class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] placeholder:text-[#9AA6B6] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/20 transition">
                @error('company_name')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="space-y-2">
                <label for="website" class="text-sm font-medium text-[#0A1A25]">Website</label>
                <input id="website" type="url" name="website" value="{{ old('website') }}"
                       placeholder="https://yourcompany.com"
                       class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] placeholder:text-[#9AA6B6] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/20 transition">
                @error('website')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="space-y-2">
                <label for="contact_email" class="text-sm font-medium text-[#0A1A25]">Contact Email <span class="text-red-500">*</span></label>
                <input id="contact_email" type="email" name="contact_email" value="{{ old('contact_email') }}"
                       placeholder="contact@yourcompany.com"
                       class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] placeholder:text-[#9AA6B6] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/20 transition">
                @error('contact_email')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="space-y-2">
                <label for="phone_number" class="text-sm font-medium text-[#0A1A25]">Phone Number</label>
                <input id="phone_number" type="text" name="phone_number" value="{{ old('phone_number') }}"
                       placeholder="e.g. +1 234 567 8900"
                       class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] placeholder:text-[#9AA6B6] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/20 transition">
                @error('phone_number')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="space-y-2">
                    <label for="city" class="text-sm font-medium text-[#0A1A25]">City</label>
                    <input id="city" type="text" name="city" value="{{ old('city') }}"
                           placeholder="City"
                           class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] placeholder:text-[#9AA6B6] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/20 transition">
                    @error('city')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="space-y-2">
                    <label for="country" class="text-sm font-medium text-[#0A1A25]">Country</label>
                    <input id="country" type="text" name="country" value="{{ old('country') }}"
                           placeholder="Country"
                           class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] placeholder:text-[#9AA6B6] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/20 transition">
                    @error('country')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="space-y-2">
                <label for="additional_information" class="text-sm font-medium text-[#0A1A25]">Additional Information <span class="text-[#9AA6B6] font-normal">(optional)</span></label>
                <textarea id="additional_information" name="additional_information" rows="3"
                          placeholder="Any other details about your business"
                          class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] placeholder:text-[#9AA6B6] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/20 transition">{{ old('additional_information') }}</textarea>
                @error('additional_information')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Password -->
        <div class="space-y-2" x-data="{ showPassword: false }">
            <label for="password" class="text-sm font-medium text-[#0A1A25]">Password</label>
            <div class="relative">
                <input id="password" 
                       :type="showPassword ? 'text' : 'password'"
                       name="password"
                       required 
                       autocomplete="new-password"
                       placeholder="Create a password"
                       class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 pr-11 text-sm text-[#0A1A25] placeholder:text-[#9AA6B6] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/20 transition">
                <button type="button" 
                        @click="showPassword = !showPassword"
                        class="absolute inset-y-0 right-0 pr-4 flex items-center text-[#9AA6B6] hover:text-[#0B2B4A] transition-colors">
                    <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg x-show="showPassword" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7 1.274-4.057 5.064-7 9.542-7 1.274 0 2.454.224 3.518.63M15 12a3 3 0 11-4.243-4.243M9 9l6 6m7.5-3a10.059 10.059 0 01-4.5 6.375M21 12c.5 0 .5.5.5.5M12 5c.5 0 .5.5.5.5" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18" />
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="space-y-2" x-data="{ showPassword: false }">
            <label for="password_confirmation" class="text-sm font-medium text-[#0A1A25]">Confirm Password</label>
            <div class="relative">
                <input id="password_confirmation" 
                       :type="showPassword ? 'text' : 'password'"
                       name="password_confirmation" 
                       required 
                       autocomplete="new-password"
                       placeholder="Confirm your password"
                       class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 pr-11 text-sm text-[#0A1A25] placeholder:text-[#9AA6B6] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/20 transition">
                <button type="button" 
                        @click="showPassword = !showPassword"
                        class="absolute inset-y-0 right-0 pr-4 flex items-center text-[#9AA6B6] hover:text-[#0B2B4A] transition-colors">
                    <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg x-show="showPassword" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7 1.274-4.057 5.064-7 9.542-7 1.274 0 2.454.224 3.518.63M15 12a3 3 0 11-4.243-4.243M9 9l6 6m7.5-3a10.059 10.059 0 01-4.5 6.375M21 12c.5 0 .5.5.5.5M12 5c.5 0 .5.5.5.5" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18" />
                    </svg>
                </button>
            </div>
            @error('password_confirmation')
                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full px-6 py-2.5 bg-[#0B2B4A] text-white text-sm font-medium rounded-xl hover:bg-[#0a2340] transition shadow-sm">
                {{ __('Register') }}
            </button>
        </div>

        <div class="pt-4 text-center">
            <p class="text-sm text-[#6B7280]">
                Already have an account?
                <a href="{{ route('login') }}" class="text-[#0B2B4A] hover:text-[#0a2340] font-medium hover:underline transition">
                    Log in
                </a>
            </p>
        </div>
    </form>

    <script>
        document.getElementById('role').addEventListener('change', function () {
            var role = this.value;
            var reviewerFields = document.getElementById('reviewer-fields');
            var vendorFields = document.getElementById('vendor-fields');
            var nameInput = document.getElementById('name');
            var emailInput = document.getElementById('email');
            var companyNameInput = document.getElementById('company_name');
            var contactEmailInput = document.getElementById('contact_email');

            if (role === 'vendor') {
                reviewerFields.style.display = 'none';
                vendorFields.style.display = 'block';
                nameInput.removeAttribute('required');
                emailInput.removeAttribute('required');
                companyNameInput.setAttribute('required', 'required');
                contactEmailInput.setAttribute('required', 'required');
            } else {
                reviewerFields.style.display = 'block';
                vendorFields.style.display = 'none';
                nameInput.setAttribute('required', 'required');
                emailInput.setAttribute('required', 'required');
                companyNameInput.removeAttribute('required');
                contactEmailInput.removeAttribute('required');
            }
        });
        // Trigger on load in case of old('role') == 'vendor'
        document.getElementById('role').dispatchEvent(new Event('change'));
    </script>
</x-guest-layout>
