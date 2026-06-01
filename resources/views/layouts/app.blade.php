<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ (isset($title) ? $title . ' • ' : '') . config('app.name') }}</title>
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
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('storage/z2m-logo/fevicon.jpg') }}">

    <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-BPHLZ9CB1S"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-BPHLZ9CB1S');
</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @include('components.structured-data', ['schema' => $structuredData->generateOrganizationSchema()])
    @include('components.structured-data', ['schema' => $structuredData->generateWebSiteSchema()])
    @stack('schema')
</head>

<body class="bg-slate-50 text-slate-900 font-sans antialiased min-h-screen flex flex-col">
    <header class="bg-[#0A1A25] shadow-md sticky top-0 z-50" x-data="{ mobileMenuOpen: false }">
        <div class="max-w-[1600px] mx-auto px-3 sm:px-6">
            <div class="flex items-center justify-between h-14 md:h-20">
                <!-- Logo -->
                <div class="flex items-center gap-3 md:gap-12">
                    <a href="{{ route('home') }}" class="flex items-center">
                        <img src="{{ asset('storage/z2m-logo/z2m-logo-white.webp') }}"
                             alt="{{ config('app.name') }}"
                             class="h-8 md:h-12 w-auto object-contain">
                    </a>

                    <!-- Navigation -->
                    <nav class="hidden md:flex items-center gap-8 text-sm font-bold text-white/70">
                        <a href="{{ route('parts.index') }}"
                            class="hover:text-white transition-colors relative pb-1 {{ request()->routeIs('parts.index') ? 'text-white after:absolute after:bottom-0 after:left-0 after:w-full after:h-0.5 after:bg-blue-500' : '' }}">
                            Browse Library
                        </a>
                        <a href="{{ route('kits.public.index') }}"
                            class="hover:text-white transition-colors relative pb-1 {{ request()->routeIs('kits.public.*') ? 'text-white after:absolute after:bottom-0 after:left-0 after:w-full after:h-0.5 after:bg-blue-500' : '' }}">
                            Kits
                        </a>
                        <a href="https://z2m.org/appnotes/" target="_blank" class="hover:text-white transition-colors">
                            Appnotes
                        </a>
                        <a href="{{ route('dashboard') }}"
                            class="hover:text-white transition-colors relative pb-1 {{ request()->is('dashboard*') || request()->is('vendor/dashboard*') || request()->is('reviewer/dashboard*') ? 'text-white after:absolute after:bottom-0 after:left-0 after:w-full after:h-0.5 after:bg-blue-500' : '' }}">
                            Dashboard
                        </a>
                    </nav>
                </div>

                <!-- User Actions -->
                <div class="flex items-center gap-2 md:gap-6">
                    @auth
                        <!-- Notifications -->
                        <div x-data="{ 
                                open: false,
                                unreadCount: {{ Auth::user()->unreadNotifications->count() }},
                                updateNotifications() {
                                    fetch('{{ route('notifications.updates') }}')
                                        .then(res => res.json())
                                        .then(data => {
                                            this.unreadCount = data.count;
                                            document.getElementById('notification-list').innerHTML = data.html;
                                        })
                                        .catch(err => console.error(err));
                                }
                            }" 
                            x-init="setInterval(() => updateNotifications(), 5000)"
                            class="relative" 
                            @click.away="open = false">
                            
                            <button @click="open = !open" class="text-white/70 hover:text-white transition-colors relative p-1">
                                <span class="sr-only">Notifications</span>
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                                <span x-show="unreadCount > 0" x-text="unreadCount" class="absolute top-0 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-[8px] font-bold leading-none text-red-100 bg-red-600 rounded-full transform translate-x-1/4 -translate-y-1/4"></span>
                            </button>
                            
                            <!-- Dropdown -->
                            <div x-show="open" 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute right-0 mt-2 w-[calc(100vw-2rem)] sm:w-80 max-w-sm bg-white rounded-xl shadow-xl overflow-hidden z-50 border border-gray-100 ring-1 ring-black ring-opacity-5"
                                 style="display: none;">
                                <div class="px-4 py-3 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                                    <h3 class="text-sm font-semibold text-gray-700">Notifications</h3>
                                    <div x-show="unreadCount > 0">
                                        <form method="POST" action="{{ route('notifications.mark-read') }}">
                                            @csrf
                                            <button type="submit" class="text-xs text-blue-600 hover:text-blue-800 font-medium hover:underline">Mark all read</button>
                                        </form>
                                    </div>
                                </div>
                                <div class="max-h-[300px] overflow-y-auto" id="notification-list">
                                    <x-notification-dropdown-items :notifications="Auth::user()->unreadNotifications" />
                                </div>
                                <div class="px-4 py-2 border-t border-gray-100 bg-gray-50/50 text-center">
                                    <a href="{{ route('notifications.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800 hover:underline">View all notifications</a>
                                </div>
                            </div>
                        </div>
                        <div class="hidden md:flex items-center gap-4 border-l border-white/10 pl-6 text-right">
                            <div class="flex flex-col">
                                <span class="text-sm font-bold text-white">{{ Auth::user()->name }}</span>
                                <span class="text-[10px] text-white/50 uppercase tracking-widest font-bold">
                                    @if(Auth::user()->hasRole('admin'))
                                        Admin
                                    @elseif(Auth::user()->hasRole('vendor') || Auth::user()->hasRole('reviewer'))
                                        Reviewer
                                    @else
                                        User
                                    @endif
                                </span>
                            </div>
                            <div class="flex gap-2">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="p-2 text-white/50 hover:text-red-400 hover:bg-white/5 rounded-lg transition-all"
                                        title="Logout">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="hidden md:flex items-center gap-3">
                            <a href="#"
                                class="px-5 py-2 border border-white/20 text-white text-sm font-bold rounded-xl hover:bg-white/10 transition">Suggestion</a>
                            <a href="{{ route('login') }}"
                                class="px-5 py-2 border border-white/20 text-white text-sm font-bold rounded-xl hover:bg-white/10 transition">Log in</a>
                            <a href="{{ route('register') }}"
                                class="px-6 py-2 bg-emerald-500 text-white text-sm font-bold rounded-xl hover:bg-emerald-600 transition shadow-lg shadow-emerald-500/20">Sign Up</a>
                        </div>
                    @endauth

                    <!-- Mobile Hamburger Button -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen"
                            class="md:hidden inline-flex items-center justify-center p-2 rounded-lg text-white/70 hover:text-white hover:bg-white/10 transition-colors"
                            aria-label="Toggle navigation">
                        <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg x-show="mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation Menu -->
            <div x-show="mobileMenuOpen"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-1"
                 class="md:hidden border-t border-white/10 pb-4"
                 style="display:none;">

                <!-- Nav Links -->
                <nav class="flex flex-col pt-2">
                    <a href="{{ route('parts.index') }}" @click="mobileMenuOpen = false"
                       class="px-4 py-3 text-sm font-bold rounded-xl transition {{ request()->routeIs('parts.index') ? 'text-white bg-white/10' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
                        Browse Library
                    </a>
                    <a href="https://z2m.org/appnotes/" target="_blank" @click="mobileMenuOpen = false"
                       class="px-4 py-3 text-sm font-bold text-white/80 hover:text-white hover:bg-white/10 rounded-xl transition">
                        Appnotes
                    </a>
                    <a href="{{ route('dashboard') }}" @click="mobileMenuOpen = false"
                       class="px-4 py-3 text-sm font-bold rounded-xl transition {{ request()->is('dashboard*') || request()->is('vendor/dashboard*') || request()->is('reviewer/dashboard*') ? 'text-white bg-white/10' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
                        Dashboard
                    </a>
                </nav>

                <!-- Mobile User Section -->
                @auth
                    <div class="mx-4 mt-3 pt-3 border-t border-white/10 flex items-center justify-between">
                        <div>
                            <div class="text-sm font-bold text-white">{{ Auth::user()->name }}</div>
                            <div class="text-[10px] text-white/50 uppercase tracking-widest font-bold">
                                @if(Auth::user()->hasRole('admin'))
                                    Admin
                                @elseif(Auth::user()->hasRole('vendor') || Auth::user()->hasRole('reviewer'))
                                    Reviewer
                                @else
                                    User
                                @endif
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="px-4 py-2 text-sm font-bold text-white/70 hover:text-red-400 hover:bg-white/5 rounded-lg transition border border-white/20">
                                Log Out
                            </button>
                        </form>
                    </div>
                @else
                    <div class="mx-4 mt-3 pt-3 border-t border-white/10 flex flex-col gap-3">
                        <a href="#" class="w-full text-center px-4 py-2.5 text-sm font-bold text-white border border-white/20 rounded-xl hover:bg-white/10 transition">
                            Suggestion
                        </a>
                        <div class="flex items-center gap-3">
                            <a href="{{ route('login') }}"
                               class="flex-1 text-center px-4 py-2.5 text-sm font-bold text-white border border-white/20 rounded-xl hover:bg-white/10 transition">
                                Log in
                            </a>
                            <a href="{{ route('register') }}"
                               class="flex-1 text-center px-4 py-2.5 text-sm font-bold bg-emerald-500 text-white rounded-xl hover:bg-emerald-600 transition">
                                Sign Up
                            </a>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1 w-full">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 py-6 sm:py-10">
            @hasSection('content')
                @yield('content')
            @else
                {{ $slot ?? '' }}
            @endif
        </div>
    </main>

    <footer class="bg-[#0A1A25] text-white pt-16 pb-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <!-- Brand Section -->
                <div class="md:col-span-2">
                    <div class="mb-6">
                        <img src="{{ asset('storage/z2m-logo/z2m-logo-white.webp') }}"
                             alt="{{ config('app.name') }}"
                             class="h-12 w-auto object-contain">
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed max-w-sm">
                        The comprehensive part number library designed for educators, institutions, and lab managers.
                        Find components and manage inventory with confidence.
                    </p>
                    <div class="flex gap-4 mt-6">
                        <a href="#" class="text-gray-400 hover:text-white transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z" />
                            </svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.947.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.947-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.947 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.948-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                            </svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M4.98 3.5c0 1.381-1.11 2.5-2.48 2.5s-2.48-1.119-2.48-2.5c0-1.38 1.11-2.5 2.48-2.5s2.48 1.12 2.48 2.5zm.02 4.5h-5v16h5v-16zm7.982 0h-4.968v16h4.969v-8.399c0-4.67 6.029-5.052 6.029 0v8.399h4.988v-10.131c0-7.88-8.922-7.593-11.018-3.714v-2.155z" />
                            </svg>
                        </a>
                    </div>
                </div>

                <div>
                    <h3 class="text-white font-bold mb-6">Quick Links</h3>
                    <ul class="space-y-4 text-sm">
                        <li><a href="{{ route('parts.index') }}"
                                class="text-gray-400 hover:text-white transition">Browse Library</a></li>
                        <li><a href="{{ route('login') }}" class="text-gray-400 hover:text-white transition">Login</a>
                        </li>
                        <li><a href="{{ route('register') }}"
                                class="text-gray-400 hover:text-white transition">Register</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-white font-bold mb-6">Resources</h3>
                    <ul class="space-y-4 text-sm">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Terms of Use</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Terms & Conditions</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="pt-8 border-t border-gray-800 text-center text-sm text-gray-500">
                <p>© 2026 Encube Labs LLC.</p>
            </div>
        </div>
    </footer>
    @stack('scripts')
</body>

</html>