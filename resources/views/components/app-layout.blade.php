@props(['title' => null, 'noMainPadding' => false, 'metaDescription' => null, 'ogImage' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="google-site-verification" content="7xd6d7oz5iHsqxH0XKpEKv8BRAVMBW96Sz9JWbEN_u8" />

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

    @php
        $viteManifestPath = public_path('build/manifest.json');
        $viteManifest = file_exists($viteManifestPath) ? json_decode(file_get_contents($viteManifestPath), true) : null;
        $viteJsFile = $viteManifest['resources/js/app.js']['file'] ?? null;
    @endphp
    @if($viteJsFile)
    <link rel="modulepreload" href="{{ asset('build/' . $viteJsFile) }}">
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @isset($structuredData)
        @include('components.structured-data', ['schema' => $structuredData->generateOrganizationSchema()])
        @include('components.structured-data', ['schema' => $structuredData->generateWebSiteSchema()])
    @endisset
    @stack('schema')
</head>

<body class="min-h-screen bg-gray-50 text-[#0A1A25] font-sans antialiased" style="font-family: 'Inter', sans-serif;">
    <header class="sticky top-0 z-30 bg-[#0A1A25] shadow-sm" x-data="{ mobileMenuOpen: false }">
        <div class="mx-auto flex max-w-[1600px] items-center justify-between px-3 sm:px-6 py-3 sm:py-4">
            <a href="{{ route('home') }}" class="flex items-center">
                @if(file_exists(public_path('storage/z2m-logo/z2m-logo-white.webp')))
                    <img src="{{ asset('storage/z2m-logo/z2m-logo-white.webp') }}" alt="Z2M Logo" class="h-8 md:h-10 w-auto">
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
                @auth
                    @if(auth()->user()->hasRole('admin'))
                        <a href="{{ route('admin.dashboard') }}"
                            class="relative hover:text-gray-300 transition after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-white after:transition-all hover:after:w-full">
                            Admin
                        </a>
                    @endif
                @endauth
            </nav>
            <div class="flex items-center gap-3">
                @auth
                    @php
                        $user = auth()->user();
                        $dashboardRoute = '#';
                        $dashboardPending = false;
                        $dashboardPendingRole = null; // 'reviewer' or 'vendor'
                        if ($user->hasRole('admin')) {
                            $dashboardRoute = route('admin.dashboard');
                        } elseif ($user->hasRole('vendor')) {
                            $dashboardRoute = route('vendor.dashboard');
                        } elseif ($user->hasRole('reviewer')) {
                            $dashboardRoute = route('reviewer.dashboard');
                        } elseif ($user->hasPendingRoleRequest('vendor')) {
                            $dashboardRoute = route('vendor.dashboard');
                            $dashboardPending = true;
                            $dashboardPendingRole = 'vendor';
                        } elseif ($user->hasPendingRoleRequest('reviewer')) {
                            $dashboardRoute = route('reviewer.dashboard');
                            $dashboardPending = true;
                            $dashboardPendingRole = 'reviewer';
                        }
                    @endphp

                    <!-- Unified Role Pill Menu -->
                    <div
                        class="flex items-center bg-white/10 backdrop-blur-md border border-white/20 rounded-full px-2 py-1 gap-1">
                        <!-- Dashboard Icon (Role-based). Popup shows only on dashboard page, not in header -->
                        <a href="{{ $dashboardRoute }}"
                            class="p-2 text-white hover:bg-white/20 rounded-full transition-all duration-200 flex items-center justify-center"
                            title="Dashboard">
                            <img src="{{ asset('images/icons8-dashboard-48-white.png') }}" alt="Dashboard" class="w-5 h-5 object-contain" style="filter: brightness(0) invert(1);">
                        </a>

                        @if(auth()->user()->hasRole('admin'))
                        <!-- Notifications (Admin only): vendor register, vendor listing, part submitted, suggest/feedback. No login notifications. -->
                        @php
                            $adminVisibleTypes = ['role_application', 'vendor_part_submitted', 'part_submitted', 'suggestion', 'part_feedback'];
                            $adminUnread = auth()->user()->unreadNotifications()->latest()->take(50)->get();
                            $unreadNotifications = $adminUnread->filter(fn ($n) => in_array($n->data['type'] ?? '', $adminVisibleTypes))->take(15)->values();
                            $unreadCount = auth()->user()->unreadNotifications()->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(data, '$.type')) IN (?, ?, ?, ?, ?)", $adminVisibleTypes)->count();
                        @endphp
                        <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                            <button type="button" @click="open = ! open"
                                class="relative p-2 text-white hover:bg-white/20 rounded-full transition-all duration-200"
                                title="Notifications">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                                @if($unreadCount > 0)
                                    <span class="absolute -top-0.5 right-0 flex h-4 min-w-[1.25rem] items-center justify-center rounded-full bg-red-500 px-1.5 text-[10px] font-bold text-white ring-2 ring-[#0A1A25]">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
                                @endif
                            </button>
                            <div x-show="open" x-cloak x-transition
                                class="fixed right-2 sm:right-4 top-16 sm:top-20 w-[calc(100vw-1rem)] sm:w-[360px] max-h-[75vh] overflow-hidden flex flex-col rounded-2xl bg-white shadow-2xl border border-gray-200/80 z-[100]">
                                <!-- Header -->
                                <div class="px-4 py-3.5 bg-[#0B2B4A] flex items-center justify-between shrink-0">
                                    <span class="font-bold text-white text-sm tracking-tight">Notifications</span>
                                    @if($unreadCount > 0)
                                        <form method="POST" action="{{ route('admin.notifications.mark-read') }}" class="inline">
                                            @csrf
                                            <button type="submit" class="text-xs text-white/90 hover:text-white font-medium transition">Mark all read</button>
                                        </form>
                                    @endif
                                </div>
                                <!-- List -->
                                <div class="overflow-y-auto flex-1 min-h-0">
                                    @forelse($unreadNotifications as $notification)
                                        @php
                                            $data = $notification->data ?? [];
                                            $url = $data['review_url'] ?? $data['url'] ?? $dashboardRoute;
                                            $type = $data['type'] ?? 'part_submitted';
                                            $accent = match($type) {
                                                'vendor_part_submitted' => 'bg-emerald-500',
                                                'part_feedback' => 'bg-amber-500',
                                                'suggestion' => 'bg-violet-500',
                                                'role_application' => 'bg-sky-500',
                                                'role_user_login' => 'bg-teal-500',
                                                default => 'bg-[#0B2B4A]',
                                            };
                                        @endphp
                                        <a href="{{ $url }}" class="flex gap-3 px-4 py-3.5 hover:bg-gray-50/80 text-left border-b border-gray-100 last:border-b-0 transition-colors group">
                                            <span class="shrink-0 w-1 rounded-full {{ $accent }} mt-1.5 self-start" aria-hidden="true"></span>
                                            <div class="min-w-0 flex-1">
                                                <p class="text-sm font-medium text-[#0F172A] leading-snug group-hover:text-[#0B2B4A]">{{ $data['message'] ?? 'New activity' }}</p>
                                                @if(!empty($data['part_number']) || !empty($data['part_name']))
                                                    <p class="text-xs text-[#64748B] mt-1 truncate">{{ $data['part_number'] ?? '' }}@if(!empty($data['part_number']) && !empty($data['part_name'])) · @endif{{ Str::limit($data['part_name'] ?? '', 32) }}</p>
                                                @endif
                                                @if(!empty($data['subject']) && ($data['type'] ?? '') === 'suggestion')
                                                    <p class="text-xs text-[#64748B] mt-1 truncate">{{ Str::limit($data['subject'], 40) }}</p>
                                                @endif
                                                @if(!empty($data['preview']) && ($data['type'] ?? '') === 'suggestion')
                                                    <p class="text-xs text-[#64748B] mt-1 truncate">{{ $data['preview'] }}</p>
                                                @endif
                                                <p class="text-[11px] text-[#94a3b8] mt-1.5 flex items-center gap-1">
                                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                    {{ $notification->created_at->diffForHumans() }}
                                                </p>
                                            </div>
                                            <svg class="w-4 h-4 text-gray-300 shrink-0 self-center group-hover:text-[#0B2B4A] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                        </a>
                                    @empty
                                        <div class="px-4 py-10 text-center">
                                            <div class="w-12 h-12 mx-auto rounded-full bg-gray-100 flex items-center justify-center mb-3">
                                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                            </div>
                                            <p class="text-sm font-medium text-[#64748B]">No new notifications</p>
                                            <p class="text-xs text-[#94a3b8] mt-0.5">You’re all caught up</p>
                                        </div>
                                    @endforelse
                                </div>
                                <div class="p-3 border-t border-gray-100 bg-gray-50/50 shrink-0">
                                    <a href="{{ route('notifications.index') }}" class="block w-full py-2.5 text-center text-sm font-semibold text-white bg-[#0B2B4A] hover:bg-[#0a2340] rounded-xl transition-colors">View all notifications</a>
                                </div>
                            </div>
                        </div>
                        @elseif(auth()->user()->hasRole('reviewer') && !auth()->user()->hasRole('admin'))
                        <!-- Notifications (Reviewer): contributor suggestion/feedback, admin approve/reject. No login notifications. -->
                        @php
                            $unreadNotifications = auth()->user()->unreadNotifications()->latest()->take(50)->get()->filter(fn ($n) => ($n->data['type'] ?? '') !== 'role_user_login')->take(15)->values();
                            $unreadCount = auth()->user()->unreadNotifications()->whereRaw("COALESCE(JSON_UNQUOTE(JSON_EXTRACT(data, '$.type')), '') != ?", ['role_user_login'])->count();
                            $reviewerDashboardRoute = route('reviewer.dashboard');
                        @endphp
                        <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                            <button type="button" @click="open = ! open"
                                class="relative p-2 text-white hover:bg-white/20 rounded-full transition-all duration-200"
                                title="Notifications">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                                @if($unreadCount > 0)
                                    <span class="absolute -top-0.5 right-0 flex h-4 min-w-[1.25rem] items-center justify-center rounded-full bg-red-500 px-1.5 text-[10px] font-bold text-white ring-2 ring-[#0A1A25]">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
                                @endif
                            </button>
                            <div x-show="open" x-cloak x-transition
                                class="fixed right-2 sm:right-4 top-16 sm:top-20 w-[calc(100vw-1rem)] sm:w-[360px] max-h-[75vh] overflow-hidden flex flex-col rounded-2xl bg-white shadow-2xl border border-gray-200/80 z-[100]">
                                <div class="px-4 py-3.5 bg-[#0B2B4A] flex items-center justify-between shrink-0">
                                    <span class="font-bold text-white text-sm tracking-tight">Notifications</span>
                                    @if($unreadCount > 0)
                                        <form method="POST" action="{{ route('reviewer.notifications.mark-read') }}" class="inline">
                                            @csrf
                                            <button type="submit" class="text-xs text-white/90 hover:text-white font-medium transition">Mark all read</button>
                                        </form>
                                    @endif
                                </div>
                                <div class="overflow-y-auto flex-1 min-h-0">
                                    @forelse($unreadNotifications as $notification)
                                        @php
                                            $data = $notification->data ?? [];
                                            $url = $data['url'] ?? $reviewerDashboardRoute;
                                            $type = $data['type'] ?? '';
                                            $accent = match($type) {
                                                'part_feedback' => 'bg-amber-500',
                                                'suggestion' => 'bg-violet-500',
                                                'part_approved' => 'bg-green-500',
                                                'part_rejected' => 'bg-red-500',
                                                default => 'bg-[#0B2B4A]',
                                            };
                                        @endphp
                                        <a href="{{ $url }}" class="flex gap-3 px-4 py-3.5 hover:bg-gray-50/80 text-left border-b border-gray-100 last:border-b-0 transition-colors group">
                                            <span class="shrink-0 w-1 rounded-full {{ $accent }} mt-1.5 self-start" aria-hidden="true"></span>
                                            <div class="min-w-0 flex-1">
                                                <p class="text-sm font-medium text-[#0F172A] leading-snug group-hover:text-[#0B2B4A]">{{ $data['message'] ?? 'New activity' }}</p>
                                                @if(!empty($data['part_number']) || !empty($data['part_name']))
                                                    <p class="text-xs text-[#64748B] mt-1 truncate">{{ $data['part_number'] ?? '' }}@if(!empty($data['part_number']) && !empty($data['part_name'])) · @endif{{ Str::limit($data['part_name'] ?? '', 32) }}</p>
                                                @endif
                                                @if(!empty($data['subject']) && $type === 'suggestion')
                                                    <p class="text-xs text-[#64748B] mt-1 truncate">{{ Str::limit($data['subject'], 40) }}</p>
                                                @endif
                                                @if(!empty($data['preview']) && $type === 'suggestion')
                                                    <p class="text-xs text-[#64748B] mt-1 truncate">{{ $data['preview'] }}</p>
                                                @endif
                                                <p class="text-[11px] text-[#94a3b8] mt-1.5 flex items-center gap-1">
                                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                    {{ $notification->created_at->diffForHumans() }}
                                                </p>
                                            </div>
                                            <svg class="w-4 h-4 text-gray-300 shrink-0 self-center group-hover:text-[#0B2B4A] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                        </a>
                                    @empty
                                        <div class="px-4 py-10 text-center">
                                            <div class="w-12 h-12 mx-auto rounded-full bg-gray-100 flex items-center justify-center mb-3">
                                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                            </div>
                                            <p class="text-sm font-medium text-[#64748B]">No new notifications</p>
                                            <p class="text-xs text-[#94a3b8] mt-0.5">You're all caught up</p>
                                        </div>
                                    @endforelse
                                </div>
                                <div class="p-3 border-t border-gray-100 bg-gray-50/50 shrink-0">
                                    <a href="{{ route('notifications.index') }}" class="block w-full py-2.5 text-center text-sm font-semibold text-white bg-[#0B2B4A] hover:bg-[#0a2340] rounded-xl transition-colors">View all notifications</a>
                                </div>
                            </div>
                        </div>
                        @elseif(auth()->user()->hasRole('vendor') && !auth()->user()->hasRole('admin'))
                        <!-- Notifications (Vendor): new part added, admin approve/reject listing. No login notifications. -->
                        @php
                            $unreadNotifications = auth()->user()->unreadNotifications()->latest()->take(50)->get()->filter(fn ($n) => ($n->data['type'] ?? '') !== 'role_user_login')->take(15)->values();
                            $unreadCount = auth()->user()->unreadNotifications()->whereRaw("COALESCE(JSON_UNQUOTE(JSON_EXTRACT(data, '$.type')), '') != ?", ['role_user_login'])->count();
                            $vendorDashboardRoute = route('vendor.dashboard');
                        @endphp
                        <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                            <button type="button" @click="open = ! open"
                                class="relative p-2 text-white hover:bg-white/20 rounded-full transition-all duration-200"
                                title="Notifications">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                                @if($unreadCount > 0)
                                    <span class="absolute -top-0.5 right-0 flex h-4 min-w-[1.25rem] items-center justify-center rounded-full bg-red-500 px-1.5 text-[10px] font-bold text-white ring-2 ring-[#0A1A25]">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
                                @endif
                            </button>
                            <div x-show="open" x-cloak x-transition
                                class="fixed right-2 sm:right-4 top-16 sm:top-20 w-[calc(100vw-1rem)] sm:w-[360px] max-h-[75vh] overflow-hidden flex flex-col rounded-2xl bg-white shadow-2xl border border-gray-200/80 z-[100]">
                                <div class="px-4 py-3.5 bg-[#0B2B4A] flex items-center justify-between shrink-0">
                                    <span class="font-bold text-white text-sm tracking-tight">Notifications</span>
                                    @if($unreadCount > 0)
                                        <form method="POST" action="{{ route('vendor.notifications.mark-read') }}" class="inline">
                                            @csrf
                                            <button type="submit" class="text-xs text-white/90 hover:text-white font-medium transition">Mark all read</button>
                                        </form>
                                    @endif
                                </div>
                                <div class="overflow-y-auto flex-1 min-h-0">
                                    @forelse($unreadNotifications as $notification)
                                        @php
                                            $data = $notification->data ?? [];
                                            $url = $data['url'] ?? $vendorDashboardRoute;
                                            $type = $data['type'] ?? '';
                                            $accent = match($type) {
                                                'new_part_approved' => 'bg-emerald-500',
                                                'vendor_part_approved' => 'bg-green-500',
                                                'vendor_part_rejected' => 'bg-red-500',
                                                default => 'bg-[#0B2B4A]',
                                            };
                                        @endphp
                                        <a href="{{ $url }}" class="flex gap-3 px-4 py-3.5 hover:bg-gray-50/80 text-left border-b border-gray-100 last:border-b-0 transition-colors group">
                                            <span class="shrink-0 w-1 rounded-full {{ $accent }} mt-1.5 self-start" aria-hidden="true"></span>
                                            <div class="min-w-0 flex-1">
                                                <p class="text-sm font-medium text-[#0F172A] leading-snug group-hover:text-[#0B2B4A]">{{ $data['message'] ?? 'New activity' }}</p>
                                                @if(!empty($data['part_number']) || !empty($data['part_name']))
                                                    <p class="text-xs text-[#64748B] mt-1 truncate">{{ $data['part_number'] ?? '' }}@if(!empty($data['part_number']) && !empty($data['part_name'])) · @endif{{ Str::limit($data['part_name'] ?? '', 32) }}</p>
                                                @endif
                                                <p class="text-[11px] text-[#94a3b8] mt-1.5 flex items-center gap-1">
                                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                    {{ $notification->created_at->diffForHumans() }}
                                                </p>
                                            </div>
                                            <svg class="w-4 h-4 text-gray-300 shrink-0 self-center group-hover:text-[#0B2B4A] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                        </a>
                                    @empty
                                        <div class="px-4 py-10 text-center">
                                            <div class="w-12 h-12 mx-auto rounded-full bg-gray-100 flex items-center justify-center mb-3">
                                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                            </div>
                                            <p class="text-sm font-medium text-[#64748B]">No new notifications</p>
                                            <p class="text-xs text-[#94a3b8] mt-0.5">You're all caught up</p>
                                        </div>
                                    @endforelse
                                </div>
                                <div class="p-3 border-t border-gray-100 bg-gray-50/50 shrink-0">
                                    <a href="{{ route('notifications.index') }}" class="block w-full py-2.5 text-center text-sm font-semibold text-white bg-[#0B2B4A] hover:bg-[#0a2340] rounded-xl transition-colors">View all notifications</a>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Profile Icon -->
                        <a href="{{ route('profile.edit') }}"
                            class="p-2 text-white hover:bg-white/20 rounded-full transition-all duration-200"
                            title="Profile">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </a>

                        <!-- Separator -->
                        <div class="w-px h-4 bg-white/30 mx-1"></div>

                        <!-- Logout Icon -->
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit"
                                class="p-2 text-white hover:bg-white/20 rounded-full transition-all duration-200"
                                title="Log Out">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </button>
                        </form>
                    </div>
                @else
                    {{-- Contributors only (guests): vendor/reviewer cannot submit suggestions --}}
                    <div class="hidden md:flex items-center gap-3">
                        <button type="button" onclick="document.getElementById('suggestionModal').classList.remove('hidden')"
                            class="px-4 py-2 text-sm font-medium text-white border border-white/60 rounded-md hover:bg-white/10 transition">
                            Suggestion
                        </button>
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}"
                                class="px-4 py-2 text-sm font-medium text-white border border-white rounded-md hover:bg-white/10 transition">
                                Log in
                            </a>
                            <a href="{{ route('register') }}"
                                class="px-4 py-2 text-sm font-medium text-white bg-[#16A34A] rounded-md hover:bg-[#15803d] transition">
                                Sign Up
                            </a>
                        @endif
                    </div>
                @endauth
                @auth
                    {{-- Contributors only: vendor and reviewer cannot submit suggestions --}}
                    @if(!auth()->user()->hasRole('vendor') && !auth()->user()->hasRole('reviewer'))
                    <button type="button" onclick="document.getElementById('suggestionModal').classList.remove('hidden')"
                        class="hidden md:block px-4 py-2 text-sm font-medium text-white border border-white/60 rounded-md hover:bg-white/10 transition">
                        Suggestion
                    </button>
                    @endif
                @endauth

                <!-- Mobile Hamburger -->
                <button @click="mobileMenuOpen = !mobileMenuOpen"
                        class="md:hidden inline-flex items-center justify-center p-2 rounded-lg text-white/70 hover:text-white hover:bg-white/10 transition"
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

        <!-- Mobile Navigation Dropdown -->
        <div x-show="mobileMenuOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-1"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-1"
             class="md:hidden bg-[#0A1A25] border-t border-white/10 px-3 pb-4"
             style="display:none;">

            <!-- Nav Links -->
            <nav class="flex flex-col pt-2 mb-3">
                <a href="{{ route('parts.index') }}" @click="mobileMenuOpen = false"
                   class="px-4 py-3 text-sm font-bold rounded-xl transition {{ request()->routeIs('parts.index') ? 'text-white bg-white/10' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
                    Browse Library
                </a>
                <a href="https://z2m.org/appnotes/" target="_blank" @click="mobileMenuOpen = false"
                   class="px-4 py-3 text-sm font-bold text-white/80 hover:text-white hover:bg-white/10 rounded-xl transition">
                    Appnotes
                </a>
                @auth
                    @if(auth()->user()->hasRole('admin'))
                        <a href="{{ route('admin.dashboard') }}" @click="mobileMenuOpen = false"
                           class="px-4 py-3 text-sm font-bold text-white/80 hover:text-white hover:bg-white/10 rounded-xl transition">
                            Admin Dashboard
                        </a>
                    @elseif(auth()->user()->hasRole('vendor'))
                        <a href="{{ route('vendor.dashboard') }}" @click="mobileMenuOpen = false"
                           class="px-4 py-3 text-sm font-bold text-white/80 hover:text-white hover:bg-white/10 rounded-xl transition">
                            Vendor Dashboard
                        </a>
                    @elseif(auth()->user()->hasRole('reviewer'))
                        <a href="{{ route('reviewer.dashboard') }}" @click="mobileMenuOpen = false"
                           class="px-4 py-3 text-sm font-bold text-white/80 hover:text-white hover:bg-white/10 rounded-xl transition">
                            Reviewer Dashboard
                        </a>
                    @endif
                @endauth
            </nav>

            <!-- Mobile User/Guest Section -->
            @auth
                <div class="border-t border-white/10 pt-3 flex flex-wrap items-center gap-2">
                    <a href="{{ route('profile.edit') }}" @click="mobileMenuOpen = false"
                       class="px-4 py-2 text-sm font-bold text-white/80 border border-white/20 rounded-xl hover:bg-white/10 transition">
                        Profile
                    </a>
                    @if(!auth()->user()->hasRole('vendor') && !auth()->user()->hasRole('reviewer'))
                    <button type="button" onclick="document.getElementById('suggestionModal').classList.remove('hidden'); mobileMenuOpen = false"
                        class="px-4 py-2 text-sm font-medium text-white border border-white/40 rounded-xl hover:bg-white/10 transition">
                        Suggestion
                    </button>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="ml-auto">
                        @csrf
                        <button type="submit"
                            class="px-4 py-2 text-sm font-bold text-white/70 hover:text-red-400 hover:bg-white/5 rounded-xl border border-white/20 transition">
                            Log Out
                        </button>
                    </form>
                </div>
            @else
                <div class="border-t border-white/10 pt-3 flex flex-col gap-2">
                    <button type="button" onclick="document.getElementById('suggestionModal').classList.remove('hidden')"
                        class="w-full text-center px-4 py-2.5 text-sm font-medium text-white border border-white/40 rounded-xl hover:bg-white/10 transition">
                        Suggestion
                    </button>
                    @if (Route::has('login'))
                        <div class="flex items-center gap-2">
                            <a href="{{ route('login') }}"
                               class="flex-1 text-center px-4 py-2.5 text-sm font-bold text-white/80 border border-white/20 rounded-xl hover:bg-white/10 transition">
                                Log in
                            </a>
                            <a href="{{ route('register') }}"
                               class="flex-1 text-center px-4 py-2.5 text-sm font-bold text-white bg-[#16A34A] rounded-xl hover:bg-[#15803d] transition">
                                Sign Up
                            </a>
                        </div>
                    @endif
                </div>
            @endauth
        </div>
    </header>

    @if(session('success'))
        <div id="sessionSuccessBannerWrapper" class="mx-auto max-w-[1600px] px-6 pt-4">
            <div class="bg-green-600 text-white px-6 py-4 rounded-xl shadow-sm text-center text-sm font-medium" role="alert">
                {{ session('success') }}
            </div>
        </div>
        <script>setTimeout(function(){ var w=document.getElementById('sessionSuccessBannerWrapper'); if(w) w.remove(); }, 8000);</script>
    @endif
    @if(session('error'))
        <div id="sessionErrorBannerWrapper" class="mx-auto max-w-[1600px] px-6 pt-4">
            <div class="bg-red-600 text-white px-6 py-4 rounded-xl shadow-sm text-center text-sm font-medium" role="alert">
                {{ session('error') }}
            </div>
        </div>
        <script>
            setTimeout(function(){ var w=document.getElementById('sessionErrorBannerWrapper'); if(w) w.remove(); }, 10000);
            document.getElementById('suggestionModal')?.classList.remove('hidden');
        </script>
    @endif

    <main class="mx-auto max-w-[1600px] {{ $noMainPadding ? 'p-0' : 'px-4 sm:px-6 py-6 sm:py-12' }}">
        {{ $slot }}
    </main>

    <footer class="bg-[#0A1A25] text-white mt-20">
        <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <!-- Brand -->
                <div class="col-span-1 md:col-span-2">
                    <a href="{{ route('parts.index') }}" class="flex items-center mb-4">
                        <div class="rounded-xl bg-[#0A1A25] p-2.5 flex items-center justify-center">
                            @if(file_exists(public_path('storage/z2m-logo/z2m-logo-white.webp')))
                                <img src="{{ asset('storage/z2m-logo/z2m-logo-white.webp') }}" alt="Z2M PartNumber"
                                    class="h-8 w-auto object-contain"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                            @elseif(file_exists(public_path('images/z2m-logo-white.webp')))
                                <img src="{{ asset('images/z2m-logo-white.webp') }}" alt="Z2M PartNumber"
                                    class="h-8 w-auto object-contain"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                            @endif
                            <span
                                style="display: {{ file_exists(public_path('storage/z2m-logo/z2m-logo-white.webp')) || file_exists(public_path('images/z2m-logo-white.webp')) ? 'none' : 'block' }};"
                                class="text-white font-bold text-sm">Z2M</span>
                        </div>
                    </a>
                    <p class="text-sm text-white/80 max-w-md leading-relaxed mb-4">
                        The comprehensive part number library designed for educators, institutions, and lab managers.
                        Find components and manage inventory with confidence.
                    </p>
                    <!-- Social Media Links -->
                    <div class="flex items-center gap-4">
                        <a href="https://www.instagram.com/zero2maker/" target="_blank" rel="noopener noreferrer"
                            class="text-white/60 hover:text-pink-500 transition-colors"
                            aria-label="Follow us on Instagram">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor"
                                viewBox="0 0 24 24">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z">
                                </path>
                            </svg>
                        </a>
                        <a href="https://www.facebook.com/zero2maker.org/" target="_blank" rel="noopener noreferrer"
                            class="text-white/60 hover:text-blue-400 transition-colors"
                            aria-label="Follow us on Facebook">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor"
                                viewBox="0 0 24 24">
                                <path
                                    d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z">
                                </path>
                            </svg>
                        </a>
                        <a href="https://www.linkedin.com/company/zero2maker" target="_blank" rel="noopener noreferrer"
                            class="text-white/60 hover:text-blue-300 transition-colors"
                            aria-label="Follow us on LinkedIn">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor"
                                viewBox="0 0 24 24">
                                <path
                                    d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z">
                                </path>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="font-semibold text-white mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('parts.index') }}"
                                class="text-white/80 hover:text-white transition-colors">Browse Library</a></li>
                        <li><a href="{{ route('login') }}"
                                class="text-white/80 hover:text-white transition-colors">Login</a></li>
                        <li><a href="{{ route('register') }}"
                                class="text-white/80 hover:text-white transition-colors">Register</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-semibold text-white mb-4">Resources</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('terms-of-use') }}"
                                class="text-white/80 hover:text-white transition-colors">Terms of Use</a></li>
                        <li><a href="{{ route('terms-conditions') }}"
                                class="text-white/80 hover:text-white transition-colors">Terms & Conditions</a></li>
                        <li><a href="{{ route('privacy-policy') }}"
                                class="text-white/80 hover:text-white transition-colors">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-white/20 pt-8 text-center">
                <p class="text-sm text-white/80">
                    © 2026 Encube Labs LLC.
                </p>
            </div>
        </div>
    </footer>

    <!-- Suggestion Modal (contributors only; hidden for vendor/reviewer) -->
    @if(!auth()->check() || (!auth()->user()->hasRole('vendor') && !auth()->user()->hasRole('reviewer')))
    <div id="suggestionModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-xl max-w-md w-full max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
            <div class="p-6 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-lg font-bold text-[#0F172A]">Suggest a part</h3>
                <button type="button" onclick="document.getElementById('suggestionModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form action="{{ route('suggestions.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <p class="text-sm text-[#64748B]">Suggest a part that doesn’t exist yet, or send any part-number-related part. We’ll review it shortly.</p>
                @guest
                    <div>
                        <label for="suggestion_name" class="block text-sm font-medium text-[#0F172A] mb-1">Your name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="suggestion_name" value="{{ old('name') }}" required
                            class="w-full rounded-xl border border-[#E5E9F0] px-4 py-3 text-sm text-[#0A1A25] focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A]">
                        @error('name')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="suggestion_email" class="block text-sm font-medium text-[#0F172A] mb-1">Your email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" id="suggestion_email" value="{{ old('email') }}" required
                            class="w-full rounded-xl border border-[#E5E9F0] px-4 py-3 text-sm text-[#0A1A25] focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A]">
                        @error('email')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                @endguest
                <div>
                    <label for="suggestion_subject" class="block text-sm font-medium text-[#0F172A] mb-1">Part name</label>
                    <input type="text" name="subject" id="suggestion_subject" value="{{ old('subject') }}" placeholder="e.g. Arduino Nano 33 BLE"
                        class="w-full rounded-xl border border-[#E5E9F0] px-4 py-3 text-sm text-[#0A1A25] focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A]">
                    @error('subject')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="suggestion_message" class="block text-sm font-medium text-[#0F172A] mb-1">Your suggestion <span class="text-red-500">*</span></label>
                    <textarea name="message" id="suggestion_message" rows="4" required placeholder="Describe the part number you need or your idea..."
                        class="w-full rounded-xl border border-[#E5E9F0] px-4 py-3 text-sm text-[#0A1A25] focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] resize-none">{{ old('message') }}</textarea>
                    @error('message')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>
                <input type="hidden" name="type" value="part_number">
                <div class="flex gap-2 pt-2">
                    <button type="submit" class="flex-1 px-4 py-2.5 bg-[#0B2B4A] text-white text-sm font-medium rounded-lg hover:bg-[#0a2340] transition">Submit</button>
                    <button type="button" onclick="document.getElementById('suggestionModal').classList.add('hidden')" class="px-4 py-2.5 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    <script>
        document.getElementById('suggestionModal')?.addEventListener('click', function(e) {
            if (e.target === this) this.classList.add('hidden');
        });
        @if(session('success'))
        document.getElementById('suggestionModal')?.classList.add('hidden');
        @endif
    </script>
    @endif

    @stack('scripts')
</body>

</html>