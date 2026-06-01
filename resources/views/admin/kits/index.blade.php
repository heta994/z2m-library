<x-app-layout title="Kits Management">
    <div class="space-y-6">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-[#0A1A25] mb-1">Kits</h1>
                <p class="text-sm text-[#6B7280]">Create and manage component kits</p>
            </div>
            <a href="{{ route('admin.kits.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#0B2B4A] text-white text-sm font-bold rounded-xl hover:bg-[#0a2340] transition shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Create Kit
            </a>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-[#E5E9F0] p-4 shadow-sm">
                <p class="text-[10px] uppercase text-[#9AA6B6] font-bold tracking-wider">Total Kits</p>
                <p class="mt-1 text-2xl font-bold text-[#0A1A25]">{{ $stats['total'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-[#E5E9F0] p-4 shadow-sm">
                <p class="text-[10px] uppercase text-[#9AA6B6] font-bold tracking-wider">Draft</p>
                <p class="mt-1 text-2xl font-bold text-[#6B7280]">{{ $stats['draft'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-[#E5E9F0] p-4 shadow-sm">
                <p class="text-[10px] uppercase text-[#9AA6B6] font-bold tracking-wider">Published</p>
                <p class="mt-1 text-2xl font-bold text-[#10B981]">{{ $stats['published'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-[#E5E9F0] p-4 shadow-sm">
                <p class="text-[10px] uppercase text-[#9AA6B6] font-bold tracking-wider">Pending</p>
                <p class="mt-1 text-2xl font-bold text-[#F59E0B]">{{ $stats['pending'] }}</p>
            </div>
        </div>

        <!-- Filters + Search -->
        <div class="bg-white rounded-xl border border-[#E5E9F0] p-5 shadow-sm space-y-4">
            <form method="GET" action="{{ route('admin.kits.index') }}" class="flex flex-wrap gap-3 items-center">
                <!-- Status filter -->
                <div class="flex gap-2 flex-wrap">
                    @foreach([''=>'All', 'draft'=>'Draft', 'pending'=>'Pending', 'published'=>'Published'] as $val=>$label)
                        <a href="{{ route('admin.kits.index', array_merge(request()->query(), ['status'=>$val])) }}"
                           class="px-4 py-2 rounded-xl text-sm font-bold transition
                               {{ request('status', '') === $val
                                   ? 'bg-[#0B2B4A] text-white'
                                   : 'bg-white border border-[#E5E9F0] text-[#0A1A25] hover:bg-gray-50' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
                <!-- Search -->
                <div class="flex-1 min-w-[200px] relative">
                    <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-[#9AA6B6]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" name="q" value="{{ request('q') }}"
                           placeholder="Search kits..."
                           class="w-full pl-9 pr-4 py-2 border border-[#E5E9F0] rounded-xl text-sm focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A]">
                    @if(request('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif
                </div>
                <button type="submit" class="px-4 py-2 bg-[#0B2B4A] text-white text-sm font-bold rounded-xl hover:bg-[#0a2340] transition">
                    Search
                </button>
            </form>
        </div>

        <!-- Kits Table -->
        <div class="bg-white rounded-xl border border-[#E5E9F0] shadow-sm overflow-hidden">
            @if($kits->isEmpty())
                <div class="p-12 text-center">
                    <svg class="w-12 h-12 text-[#D1D5DB] mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                    </svg>
                    <p class="text-[#6B7280] text-sm font-medium">No kits found</p>
                    <a href="{{ route('admin.kits.create') }}" class="mt-3 inline-flex items-center gap-1 text-sm text-[#0B2B4A] font-bold hover:underline">
                        Create your first kit
                    </a>
                </div>
            @else
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-[#E5E9F0] bg-gray-50/60">
                            <th class="text-left px-5 py-3 text-xs font-bold text-[#6B7280] uppercase tracking-wider">Kit Name</th>
                            <th class="text-left px-5 py-3 text-xs font-bold text-[#6B7280] uppercase tracking-wider hidden sm:table-cell">Parts</th>
                            <th class="text-left px-5 py-3 text-xs font-bold text-[#6B7280] uppercase tracking-wider">Status</th>
                            <th class="text-left px-5 py-3 text-xs font-bold text-[#6B7280] uppercase tracking-wider hidden md:table-cell">Created</th>
                            <th class="text-right px-5 py-3 text-xs font-bold text-[#6B7280] uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F3F4F6]">
                        @foreach($kits as $kit)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-5 py-4">
                                    <div>
                                        <p class="font-semibold text-[#0A1A25]">{{ $kit->name }}</p>
                                        @if($kit->description)
                                            <p class="text-xs text-[#6B7280] mt-0.5 line-clamp-1">{{ $kit->description }}</p>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-5 py-4 hidden sm:table-cell">
                                    <span class="text-[#0A1A25] font-medium">{{ $kit->parts->count() }}</span>
                                    <span class="text-[#9AA6B6] text-xs ml-1">part(s)</span>
                                </td>
                                <td class="px-5 py-4">
                                    @php
                                        $isRejected = $kit->status === 'draft' && ($kit->rejected_at || $kit->re_rejected_at);
                                    @endphp
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-bold
                                        @if($kit->status === 'published') bg-green-100 text-green-800
                                        @elseif($kit->status === 'pending') bg-amber-100 text-amber-800
                                        @elseif($isRejected) bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-600
                                        @endif">
                                        @if($isRejected) Rejected
                                        @else {{ ucfirst($kit->status) }}
                                        @endif
                                    </span>
                                </td>
                                <td class="px-5 py-4 hidden md:table-cell text-xs text-[#6B7280]">
                                    {{ $kit->created_at->format('M d, Y') }}
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.kits.review', $kit) }}"
                                           class="px-3 py-1.5 text-xs font-bold text-[#0B2B4A] bg-blue-50 border border-blue-100 rounded-lg hover:bg-blue-100 transition">
                                            Review
                                        </a>
                                        <a href="{{ route('admin.kits.edit', $kit) }}"
                                           class="px-3 py-1.5 text-xs font-bold text-[#0A1A25] bg-gray-50 border border-[#E5E9F0] rounded-lg hover:bg-gray-100 transition">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.kits.destroy', $kit) }}"
                                              onsubmit="return confirm('Delete this kit? This cannot be undone.')">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1.5 text-xs font-bold text-red-700 bg-red-50 border border-red-100 rounded-lg hover:bg-red-100 transition">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if($kits->hasPages())
                    <div class="px-5 py-4 border-t border-[#E5E9F0]">
                        {{ $kits->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>

    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
             class="fixed bottom-6 right-6 bg-[#0B2B4A] text-white text-sm font-medium px-5 py-3 rounded-xl shadow-lg z-50">
            {{ session('success') }}
        </div>
    @endif
</x-app-layout>
