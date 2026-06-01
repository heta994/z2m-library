{{--
  Shared error page layout: full-page with a single card showing the error.
  Usage: @extends('errors.layout') with $code, $title, $message (optional $retryUrl).
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ ($title ?? 'Error') . ' • ' . config('app.name', 'Z2M PartNumber') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-gray-50 text-[#0A1A25] antialiased flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-lg shadow-gray-200/50 p-8 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-red-50 text-red-600 mb-6">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <p class="text-sm font-semibold text-[#6B7280] uppercase tracking-wider">{{ $code ?? 'Error' }}</p>
            <h1 class="mt-2 text-xl font-bold text-[#0A1A25]">{{ $title ?? 'Something went wrong' }}</h1>
            <p class="mt-3 text-sm text-[#6B7280] leading-relaxed">
                {{ $message ?? 'An error occurred. Please try again or contact support.' }}
            </p>
            <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
                @php $prev = url()->previous(); $home = route('home'); @endphp
                <a href="{{ $prev && $prev !== url()->current() ? $prev : $home }}" class="inline-flex items-center justify-center px-4 py-2.5 border border-[#E5E9F0] rounded-xl text-sm font-medium text-[#0A1A25] hover:bg-gray-50 transition">
                    Go back
                </a>
                <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-4 py-2.5 bg-[#0B2B4A] text-white rounded-xl text-sm font-medium hover:bg-[#0a2340] transition">
                    Home
                </a>
                @if(!empty($retryUrl))
                    <a href="{{ $retryUrl }}" class="inline-flex items-center justify-center px-4 py-2.5 bg-[#0B2B4A] text-white rounded-xl text-sm font-medium hover:bg-[#0a2340] transition">
                        Try again
                    </a>
                @endif
            </div>
        </div>
        <p class="mt-4 text-center text-xs text-[#9AA6B6]">{{ config('app.name', 'Z2M PartNumber') }}</p>
    </div>
</body>
</html>
