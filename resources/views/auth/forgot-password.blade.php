<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-[#0A1A25] mb-2">Forgot Password?</h1>
        <p class="text-sm text-[#6B7280]">
            {{ __('No problem. Enter your email and we\'ll send you a password reset link to choose a new one.') }}
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-5 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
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
                   placeholder="Enter your registered email"
                   class="w-full rounded-xl border border-[#E5E9F0] px-4 py-2.5 text-sm text-[#0A1A25] placeholder:text-[#9AA6B6] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/20 transition">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full px-6 py-2.5 bg-[#0B2B4A] text-white text-sm font-medium rounded-xl hover:bg-[#0a2340] transition shadow-sm">
                {{ __('Email Password Reset Link') }}
            </button>
        </div>

        <div class="pt-4 text-center">
            <a href="{{ route('login') }}" class="text-sm text-[#0B2B4A] hover:text-[#0a2340] font-medium hover:underline transition">
                Back to Login
            </a>
        </div>
    </form>
</x-guest-layout>

