<x-app-layout title="Manage Users">
    <div class="mb-6">
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-sm text-[#0B2B4A] hover:text-[#0a2340] font-medium transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Admin Dashboard
        </a>
    </div>
    <x-page-title title="Manage Users" subtitle="View and manage system users" />

    @if(session('success'))
        <x-card class="mb-6 border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('success') }}
        </x-card>
    @endif

    @if(session('error'))
        <x-card class="mb-6 border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </x-card>
    @endif

    <!-- Search Bar -->
    <div class="mb-6">
        <form method="GET" action="{{ route('admin.users.index') }}" class="w-full">
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition-colors group-focus-within:text-[#0B2B4A]">
                    <svg class="h-5 w-5 text-[#9AA6B6]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" 
                       name="q" 
                       value="{{ request('q') }}" 
                       placeholder="Search users by name or email..."
                       class="w-full pl-12 pr-24 py-3.5 bg-white border border-[#E5E9F0] rounded-2xl shadow-sm focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] text-[#4E5A66] text-sm transition-all outline-none">
                <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 px-4 py-2 bg-[#0B2B4A] text-white text-xs font-bold rounded-xl hover:bg-[#0a2340] transition">
                    Search
                </button>
            </div>
        </form>
    </div>

    @if(request('q'))
        <div class="mb-6 flex items-center justify-between">
            <p class="text-sm text-[#4E5A66]">
                Results for "<span class="font-semibold text-[#6B7280]">{{ request('q') }}</span>" — {{ $users->total() }} user(s) found
            </p>
            <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-[#6B7280] hover:underline">Clear search</a>
        </div>
    @endif

    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold text-[#4E5A66]">User Directory</h2>
            @if($users->total() > 0)
                <p class="text-[11px] font-medium text-[#9AA6B6] uppercase tracking-wider">
                    {{ $users->firstItem() ?? 0 }}-{{ $users->lastItem() ?? 0 }} of {{ $users->total() }} results
                </p>
            @endif
        </div>

        <div class="grid grid-cols-1 gap-3">
            @forelse($users as $user)
                <div class="bg-white rounded-xl border border-[#E5E9F0] shadow-sm hover:shadow-md transition-all p-4 flex flex-col md:flex-row md:items-center gap-4">
                    <!-- User Avatar/Info -->
                    <div class="flex items-center gap-4 flex-1">
                        <div class="h-12 w-12 rounded-full bg-[#F5F7FA] flex items-center justify-center border border-[#E5E9F0] flex-shrink-0">
                            <span class="text-lg font-semibold text-[#6B7280]">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-sm font-semibold text-[#4E5A66] truncate">{{ $user->name }}</h3>
                            <p class="text-xs text-[#9AA6B6] truncate">{{ $user->email }}</p>
                            <div class="flex gap-1.5 mt-1.5">
                                @forelse($user->roles as $role)
                                    <span class="inline-flex px-1.5 py-0.5 rounded-lg text-[9px] font-semibold uppercase tracking-wider bg-gray-50 text-[#6B7280] border border-[#E5E9F0]">
                                        {{ $role->name }}
                                    </span>
                                @empty
                                    <span class="text-[10px] text-[#9AA6B6]">User (No roles)</span>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Submission Stats: vendor → listings only; reviewer → parts only; both/other → both -->
                    @php
                        $isVendor = $user->hasRole('vendor');
                        $isReviewer = $user->hasRole('reviewer');
                        $showParts = $isReviewer || (!$isVendor && !$isReviewer);
                        $showListings = $isVendor || (!$isVendor && !$isReviewer);
                    @endphp
                    <div class="flex flex-wrap items-center gap-3 px-4 md:border-x border-[#E5E9F0] min-w-[120px]">
                        @if($showParts)
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] font-medium text-[#9AA6B6] uppercase">Parts</span>
                                <span class="text-xs font-semibold text-[#6B7280] bg-[#F5F7FA] px-1.5 py-0.5 rounded-lg border border-[#E5E9F0]">
                                    {{ $user->parts_count }}
                                </span>
                            </div>
                        @endif
                        @if($showListings)
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] font-medium text-[#9AA6B6] uppercase">Listings</span>
                                <span class="text-xs font-semibold text-[#6B7280] bg-[#F5F7FA] px-1.5 py-0.5 rounded-lg border border-[#E5E9F0]">
                                    {{ $user->vendor_parts_count }}
                                </span>
                            </div>
                        @endif
                    </div>

                    <!-- Actions -->
                    <div class="flex-shrink-0 flex items-center gap-2">
                        @if($user->id !== Auth::id())
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" 
                                  onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-4 py-2 bg-red-500/10 text-red-600 text-[10px] font-semibold rounded-lg hover:bg-red-500 hover:text-white transition-colors">
                                    Delete User
                                </button>
                            </form>
                        @else
                            <span class="px-4 py-2 bg-gray-50 text-gray-400 text-[10px] font-semibold rounded-lg cursor-not-allowed">
                                Current User
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="py-12 text-center bg-gray-50 rounded-2xl border border-dashed border-[#E5E9F0]">
                    <p class="text-[#9AA6B6] text-sm">No users found matching your criteria.</p>
                </div>
            @endforelse
        </div>

        @if($users->hasPages())
            <div class="mt-8 flex justify-center">
                {{ $users->appends(request()->except('page'))->links('vendor.pagination.tailwind') }}
            </div>
        @endif
    </div>
</x-app-layout>

