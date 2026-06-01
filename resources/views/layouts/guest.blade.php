@props(['title' => null, 'metaDescription' => null, 'ogImage' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ ($title ? $title . ' • ' : '') . config('app.name') }}</title>
    <meta name="description" content="{{ $metaDescription ?? 'Zero2Maker Library is an open learning platform for electronics, robotics and maker education.' }}">

    <meta property="og:title" content="{{ $title ?? config('app.name') }}" />
    <meta property="og:description" content="{{ $metaDescription ?? 'Zero2Maker Library is an open platform for learning electronics and robotics.' }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:type" content="article" />
    <meta property="og:image" content="{{ $ogImage ?? asset('images/default-share.png') }}" />

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title ?? config('app.name') }}">
    <meta name="twitter:description" content="{{ $metaDescription ?? 'Zero2Maker Library helps students learn electronics, robotics and maker skills.' }}">
    <meta name="twitter:image" content="{{ $ogImage ?? asset('images/default-share.png') }}">

    <link rel="canonical" href="{{ url()->current() }}">

    <link rel="icon" type="image/jpeg" href="{{ asset('storage/z2m-logo/fevicon.jpg') }}">
    <link rel="apple-touch-icon" href="{{ asset('storage/z2m-logo/fevicon.jpg') }}">

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-BPHLZ9CB1S"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());

        gtag('config', 'G-BPHLZ9CB1S');
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @include('components.structured-data', ['schema' => $structuredData->generateOrganizationSchema()])
    @include('components.structured-data', ['schema' => $structuredData->generateWebSiteSchema()])
    @stack('schema')
</head>

<body class="min-h-screen bg-gray-50 text-[#0A1A25] font-sans antialiased" style="font-family: 'Inter', sans-serif;">
    <header class="sticky top-0 z-30 bg-[#0A1A25] shadow-sm">
        <div class="mx-auto flex max-w-[1600px] items-center justify-between px-6 py-4">
            <a href="{{ route('home') }}" class="flex items-center">
                @if(file_exists(public_path('storage/z2m-logo/z2m-logo-white.webp')))
                    <img src="{{ asset('storage/z2m-logo/z2m-logo-white.webp') }}" alt="Z2M Logo" class="h-10 w-auto">
                @elseif(file_exists(public_path('images/z2m-logo-white.webp')))
                    <img src="{{ asset('images/z2m-logo-white.webp') }}" alt="Z2M Logo" class="h-10 w-auto">
                @else
                    <div class="flex flex-col">
                        <div class="flex items-center gap-1">
                            <span class="text-2xl font-bold text-white"
                                style="font-family: 'Inter', sans-serif; letter-spacing: -0.5px;">ZERO2MAKER</span>
                            <span class="text-xs text-white mt-1">SM</span>
                        </div>
                        <div class="h-px bg-white w-full my-1"></div>
                        <span class="text-xs text-white" style="font-family: 'Inter', sans-serif;">design • make •
                            learn</span>
                    </div>
                @endif
            </a>
            <nav class="hidden gap-8 text-sm font-medium text-white md:flex">
                <a href="{{ route('parts.index') }}"
                    class="relative hover:text-gray-300 transition after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-white after:transition-all hover:after:w-full">
                    Browse Library
                </a>
                <a href="https://z2m.org/appnotes/" target="_blank" rel="noopener noreferrer"
                    class="relative hover:text-gray-300 transition after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-white after:transition-all hover:after:w-full">
                    Appnotes
                </a>
            </nav>
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('home') }}"
                        class="px-4 py-2 text-sm font-medium text-white border border-white/30 rounded-lg hover:bg-white/10 hover:border-white transition">
                        Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white border border-white/30 rounded-lg hover:bg-white/10 hover:border-white transition">
                            Log out
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="px-4 py-2 text-sm font-medium text-white border border-white/30 rounded-lg hover:bg-white/10 hover:border-white transition">
                        Log in
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                            class="px-4 py-2 text-sm font-medium text-white border border-white/30 rounded-lg hover:bg-white/10 hover:border-white transition">
                            Sign Up
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    <main class="min-h-screen">
        <div class="mx-auto max-w-[1600px] px-6 py-12">
            <div class="mx-auto max-w-md">
                <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-[#0A1A25] text-white py-12 mt-20">
        <div class="mx-auto max-w-[1600px] px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <a href="{{ route('home') }}" class="flex items-center mb-4">
                        @if(file_exists(public_path('storage/z2m-logo/z2m-logo-white.webp')))
                            <img src="{{ asset('storage/z2m-logo/z2m-logo-white.webp') }}" alt="Z2M Logo"
                                class="h-10 w-auto">
                        @elseif(file_exists(public_path('images/z2m-logo-white.webp')))
                            <img src="{{ asset('images/z2m-logo-white.webp') }}" alt="Z2M Logo" class="h-10 w-auto">
                        @else
                            <div class="flex flex-col">
                                <div class="flex items-center gap-1">
                                    <span class="text-2xl font-bold text-white"
                                        style="font-family: 'Inter', sans-serif; letter-spacing: -0.5px;">ZERO2MAKER</span>
                                    <span class="text-xs text-white mt-1">SM</span>
                                </div>
                                <div class="h-px bg-white w-full my-1"></div>
                                <span class="text-xs text-white" style="font-family: 'Inter', sans-serif;">design • make •
                                    learn</span>
                            </div>
                        @endif
                    </a>
                    <p class="text-sm text-gray-300 leading-relaxed">
                        The comprehensive part number library designed for educators, Institutions, and lab managers.
                        Find components and manage inventory with confidence.
                    </p>
                </div>
                <div>
                    <h3 class="text-sm font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-sm text-gray-300">
                        <li><a href="{{ route('parts.index') }}" class="hover:text-white transition">Browse Library</a>
                        </li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Login</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white transition">Register</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-semibold mb-4">Connect</h3>
                    <div class="flex gap-4">
                        <a href="#" class="text-gray-300 hover:text-white transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                            </svg>
                        </a>
                        <a href="#" class="text-gray-300 hover:text-white transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                            </svg>
                        </a>
                        <a href="#" class="text-gray-300 hover:text-white transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 pt-8 mt-8 text-center text-sm text-gray-300">
                <p>© 2026 Encube Labs LLC.</p>
            </div>
        </div>
    </footer>
</body>

</html>