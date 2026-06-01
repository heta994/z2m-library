<x-app-layout title="Reviewer Dashboard">
    <div class="space-y-6 {{ isset($approvalPending) && $approvalPending ? 'relative' : '' }}">
        @if(isset($approvalPending) && $approvalPending)
        <!-- Request under review: only on dashboard; browse library works normally -->
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50" id="reviewerApprovalPendingPopup">
            <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-8 text-center">
                <div class="w-16 h-16 mx-auto rounded-full bg-[#0B2B4A]/10 flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-[#0B2B4A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h2 class="text-xl font-bold text-[#0A1A25] mb-2">Request under review</h2>
                <p class="text-[#6B7280] text-sm leading-relaxed mb-2">Your Reviewer access request has been received. An administrator must approve your request before you can access the dashboard.</p>
                <p class="text-[#6B7280] text-sm leading-relaxed mb-0">You will receive an email notification once your request is approved. Thank you for your patience.</p>
                <a href="{{ route('parts.index') }}" class="inline-block mt-5 text-sm font-medium text-[#0B2B4A] hover:text-[#0a2340] underline">Browse Library</a>
            </div>
        </div>
        <div class="pointer-events-none opacity-60">
        @endif

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 rounded-xl p-4">
                <div class="flex items-center gap-2">
                    <svg class="h-5 w-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                <div class="flex items-center gap-2">
                    <svg class="h-5 w-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <!-- Banner Header -->
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-100 rounded-2xl p-6 relative overflow-hidden">
            <div class="relative z-10 flex items-center gap-4">
                <div class="p-3 bg-blue-600 rounded-xl shadow-lg shadow-blue-200">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl sm:text-3xl font-bold text-[#0A1A25]">Welcome, {{ Auth::user()->name }}</h1>
                    <p class="text-sm text-[#6B7280] mt-1 font-medium">Reviewer Dashboard • Manage your library submissions and track approval status</p>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid gap-4 md:grid-cols-4">
            <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-5 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs uppercase text-[#9AA6B6] font-bold tracking-wider">Total Parts</p>
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <p class="text-3xl font-bold text-[#0A1A25]">{{ $stats['total'] }}</p>
                <p class="text-xs text-[#6B7280] mt-1">All your contributions</p>
            </div>
            <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-5 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs uppercase text-[#9AA6B6] font-bold tracking-wider">Pending</p>
                    <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <p class="text-3xl font-bold text-orange-600">{{ $stats['pending'] }}</p>
                <p class="text-xs text-[#6B7280] mt-1">Awaiting review</p>
            </div>
            <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-5 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs uppercase text-[#9AA6B6] font-bold tracking-wider">Approved</p>
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <p class="text-3xl font-bold text-green-600">{{ $stats['approved'] }}</p>
                <p class="text-xs text-[#6B7280] mt-1">Published in library</p>
            </div>
            <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-5 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs uppercase text-[#9AA6B6] font-bold tracking-wider">Rejected</p>
                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <p class="text-3xl font-bold text-red-600">{{ $stats['rejected'] }}</p>
                <p class="text-xs text-[#6B7280] mt-1">Needs revision</p>
            </div>
        </div>

        <!-- Two Column Layout -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Left Column: Search & Quick Actions -->
            <div class="md:col-span-1 space-y-6">
                <!-- Search Section (Moved up as requested) -->
                <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-5">
                    <h3 class="text-sm font-bold text-[#0A1A25] mb-3 uppercase tracking-wider">Search Parts</h3>
                    <form method="GET" action="{{ route('reviewer.dashboard') }}" class="space-y-3">
                        @if(request('filter'))
                            <input type="hidden" name="filter" value="{{ request('filter') }}">
                        @endif
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none transition-colors group-focus-within:text-[#0B2B4A]">
                                <svg class="h-4 w-4 text-[#9AA6B6]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <input type="text" 
                                   name="q" 
                                   value="{{ request('q') }}" 
                                   placeholder="Search name, PN or SKU..."
                                   class="w-full pl-12 pr-24 py-2 bg-gray-50 border border-[#E5E9F0] rounded-xl text-xs focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] text-[#0A1A25] transition-all outline-none">
                            <button type="submit" class="absolute right-1 top-1/2 -translate-y-1/2 px-4 py-1.5 bg-[#0B2B4A] text-white text-[10px] font-bold rounded-lg hover:bg-[#0a2340] transition">
                                Search
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Action Bar & Filters -->
                <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-6">
                    <h2 class="text-sm font-bold text-[#0A1A25] mb-4 uppercase tracking-wider">Quick Actions</h2>
                    <div class="grid grid-cols-1 gap-2">
                        <a href="{{ route('reviewer.categories.index') }}" class="flex items-center gap-2 px-4 py-3 bg-white border border-[#E5E9F0] text-[#0A1A25] text-xs font-bold rounded-xl hover:bg-gray-50 transition shadow-sm">
                            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            Categories
                        </a>
                        <a href="{{ route('my-submissions.index') }}" class="flex items-center gap-2 px-4 py-3 bg-white border border-[#E5E9F0] text-[#0A1A25] text-xs font-bold rounded-xl hover:bg-gray-50 transition">
                            <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            My Submissions
                        </a>
                        <a href="{{ route('reviewer.feedback') }}" class="flex items-center gap-2 px-4 py-3 bg-white border border-[#E5E9F0] text-[#0A1A25] text-xs font-bold rounded-xl hover:bg-gray-50 transition">
                            <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" /></svg>
                            Contributor Feedback
                        </a>
                        <a href="{{ route('reviewer.suggestions') }}" class="flex items-center gap-2 px-4 py-3 bg-white border border-[#E5E9F0] text-[#0A1A25] text-xs font-bold rounded-xl hover:bg-gray-50 transition">
                            <svg class="w-4 h-4 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
                            Contributor Suggestions
                        </a>
                    </div>
                    
                    <!-- Filters -->
                    <div class="mt-8 pt-8 border-t border-[#E5E9F0]">
                        <h2 class="text-sm font-bold text-[#0A1A25] mb-4 uppercase tracking-wider">Status Filter</h2>
                        <div class="space-y-2">
                            <a href="{{ route('reviewer.dashboard', ['filter' => 'all']) }}" 
                               class="flex items-center justify-between px-4 py-2.5 text-xs font-bold rounded-xl transition {{ ($filter ?? 'all') === 'all' ? 'bg-[#0B2B4A] text-white' : 'bg-white text-[#0A1A25] hover:bg-gray-50 border border-[#E5E9F0]' }}">
                                <span>All Parts</span>
                                <span class="px-2 py-0.5 rounded-md {{ ($filter ?? 'all') === 'all' ? 'bg-white/20' : 'bg-gray-100' }}">{{ $stats['total'] }}</span>
                            </a>
                            <a href="{{ route('reviewer.dashboard', ['filter' => 'approved']) }}" 
                               class="flex items-center justify-between px-4 py-2.5 text-xs font-bold rounded-xl transition {{ ($filter ?? 'all') === 'approved' ? 'bg-green-600 text-white' : 'bg-white text-green-700 hover:bg-green-50/50 border border-green-200' }}">
                                <span>Approved</span>
                                <span class="px-2 py-0.5 rounded-md {{ ($filter ?? 'all') === 'approved' ? 'bg-white/20' : 'bg-green-50' }}">{{ $stats['approved'] }}</span>
                            </a>
                            <a href="{{ route('reviewer.dashboard', ['filter' => 'rejected']) }}" 
                               class="flex items-center justify-between px-4 py-2.5 text-xs font-bold rounded-xl transition {{ ($filter ?? 'all') === 'rejected' ? 'bg-red-600 text-white' : 'bg-white text-red-700 hover:bg-red-50/50 border border-red-200' }}">
                                <span>Rejected</span>
                                <span class="px-2 py-0.5 rounded-md {{ ($filter ?? 'all') === 'rejected' ? 'bg-white/20' : 'bg-red-50' }}">{{ $stats['rejected'] }}</span>
                            </a>
                            <a href="{{ route('reviewer.dashboard', ['filter' => 'pending']) }}" 
                               class="flex items-center justify-between px-4 py-2.5 text-xs font-bold rounded-xl transition {{ ($filter ?? 'all') === 'pending' ? 'bg-orange-600 text-white' : 'bg-white text-orange-700 hover:bg-orange-50/50 border border-orange-200' }}">
                                <span>Pending</span>
                                <span class="px-2 py-0.5 rounded-md {{ ($filter ?? 'all') === 'pending' ? 'bg-white/20' : 'bg-orange-50' }}">{{ $stats['pending'] }}</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: My Parts -->
            <div class="md:col-span-2">
                <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-6 h-full">
                    <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-50">
                        <h2 class="text-xl font-bold text-[#0A1A25]">
                            My Library Submissions
                            @if(isset($filter) && $filter !== 'all')
                                <span class="text-xs font-medium px-2.5 py-1 rounded-lg ml-2 {{ $filter === 'approved' ? 'bg-green-50 text-green-700' : ($filter === 'rejected' ? 'bg-red-50 text-red-700' : 'bg-orange-50 text-orange-700') }}">
                                    {{ ucfirst($filter) }}
                                </span>
                            @endif
                        </h2>
                        <span class="text-xs font-medium text-[#6B7280] bg-gray-50 px-3 py-1 rounded-lg">Showing {{ $parts->count() }} results</span>
                    </div>
                    
                    <div id="parts-list-container" 
                         x-data="{
                            pollParts() {
                                fetch(window.location.href, {
                                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                                })
                                .then(response => response.text())
                                .then(html => {
                                    this.$el.innerHTML = html;
                                })
                                .catch(err => console.error('Polling error:', err));
                            }
                         }"
                         x-init="setInterval(() => pollParts(), 5000)">
                        @include('reviewer.partials.parts-list')
                    </div>
                </div>
            </div>
        </div>
        @if(isset($approvalPending) && $approvalPending)
        </div>
        @endif
    </div>

    <script>
        function dismissRejection(partId, dismissalType, elementId) {
            fetch(`{{ route('reviewer.parts.dismiss-rejection', ':partId') }}`.replace(':partId', partId), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    dismissal_type: dismissalType
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const element = document.getElementById(elementId);
                    if (element) {
                        element.style.transition = 'opacity 0.3s';
                        element.style.opacity = '0';
                        setTimeout(() => {
                            element.remove();
                        }, 300);
                    }
                }
            })
            .catch(error => {
                console.error('Error dismissing rejection:', error);
            });
        }
    </script>
</x-app-layout>


