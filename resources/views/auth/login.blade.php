<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-[#0A1A25] mb-2">Log in</h1>
        <p class="text-sm text-[#6B7280]">Sign in to your account to continue</p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm">
            {{ session('status') }}
        </div>
    @endif

    <!-- Session expired / Page expired (419) -->
    @if (session('error'))
        <div class="mb-4 p-4 bg-amber-50 border border-amber-200 text-amber-800 rounded-xl text-sm">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div class="space-y-2">
            <label for="email" class="text-sm font-medium text-[#0A1A25]">Email</label>
            <input id="email" 
                   type="email" 
                   name="email" 
                   value="{{ old('email') }}" 
                   required 
                   autofocus 
                   autocomplete="username"
                   placeholder="Enter your email"
                   class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] placeholder:text-[#9AA6B6] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/20 transition">
            @error('email')
                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="space-y-2" x-data="{ showPassword: false }">
            <label for="password" class="text-sm font-medium text-[#0A1A25]">Password</label>
            <div class="relative">
                <input id="password" 
                       :type="showPassword ? 'text' : 'password'"
                       name="password"
                       required 
                       autocomplete="current-password"
                       placeholder="Enter your password"
                       class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 pr-11 text-sm text-[#0A1A25] placeholder:text-[#9AA6B6] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/20 transition">
                <button type="button" 
                        @click="showPassword = !showPassword"
                        class="absolute inset-y-0 right-0 pr-4 flex items-center text-[#9AA6B6] hover:text-[#0B2B4A] transition-colors">
                    <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg x-show="showPassword" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7 1.274-4.057-5.064-7 9.542-7 1.274 0 2.454.224 3.518.63M15 12a3 3 0 11-4.243-4.243M9 9l6 6m7.5-3a10.059 10.059 0 01-4.5 6.375M21 12c.5 0 .5.5.5.5M12 5c.5 0 .5.5.5.5" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18" />
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" 
                       type="checkbox" 
                       name="remember"
                       class="rounded border-[#E5E9F0] text-[#0B2B4A] focus:ring-[#0B2B4A] shadow-sm">
                <span class="ms-2 text-sm text-[#6B7280]">{{ __('Remember me') }}</span>
            </label>
            @if (Route::has('password.request'))
                <a class="text-sm text-[#0B2B4A] hover:text-[#0a2340] hover:underline transition" href="{{ route('password.request') }}">
                    {{ __('Forgot password?') }}
                </a>
            @endif
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full px-6 py-2.5 bg-[#0B2B4A] text-white text-sm font-medium rounded-xl hover:bg-[#0a2340] transition shadow-sm">
                {{ __('Log in') }}
            </button>
        </div>

        <div class="pt-4 text-center">
            <p class="text-sm text-[#6B7280]">
                Don't have an account? 
                <a href="{{ route('register') }}" class="text-[#0B2B4A] hover:text-[#0a2340] font-medium hover:underline transition">
                    Sign up
                </a>
            </p>
        </div>
    </form>

    <style>
        /* Hide browser-native password reveal icon to avoid duplicate eye icon */
        input[type="password"]::-ms-reveal,
        input[type="password"]::-ms-clear {
            display: none;
        }
    </style>
</x-guest-layout>

