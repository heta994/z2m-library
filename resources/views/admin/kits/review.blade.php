<x-app-layout :title="'Kit Review: ' . $kit->name">
    <div class="space-y-5">

        <!-- Back + Flash -->
        <div>
            <a href="{{ route('admin.kits.index') }}"
               class="inline-flex items-center gap-1.5 text-xs text-[#9AA6B6] hover:text-[#0B2B4A] font-medium transition mb-2">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Kits
            </a>
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 text-sm font-medium px-4 py-3 rounded-xl flex items-center gap-2 mt-2">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif
        </div>

        <!-- Kit Header -->
        <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-6">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-3 mb-2 flex-wrap">
                        <h1 class="text-2xl font-bold text-[#0A1A25]">{{ $kit->name }}</h1>
                        @php $isRejected = $kit->status === 'draft' && ($kit->rejected_at || $kit->re_rejected_at); @endphp
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold
                            @if($kit->status === 'published') bg-green-100 text-green-800
                            @elseif($kit->status === 'pending') bg-amber-100 text-amber-800
                            @elseif($isRejected) bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-600 @endif">
                            {{ $isRejected ? 'Rejected' : ucfirst($kit->status) }}
                        </span>
                    </div>
                    @if($kit->description)
                        <p class="text-sm text-[#6B7280] leading-relaxed max-w-2xl">{{ $kit->description }}</p>
                    @endif
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    <a href="{{ route('admin.kits.edit', $kit) }}"
                       class="inline-flex h-10 items-center justify-center gap-1.5 px-4 text-sm font-bold text-[#0A1A25] bg-gray-100 border border-gray-200 rounded-xl hover:bg-gray-200 transition whitespace-nowrap">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit
                    </a>
                    @if($kit->status === 'published')
                        <a href="{{ route('kits.public.show', $kit) }}" target="_blank"
                           class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-bold text-green-700 bg-green-50 border border-green-200 rounded-xl hover:bg-green-100 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                            View Live
                        </a>
                    @endif
                    <form method="POST" action="{{ route('admin.kits.destroy', $kit) }}"
                          class="flex"
                          onsubmit="return confirm('Permanently delete this kit?')">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="inline-flex h-10 items-center justify-center gap-1.5 px-4 text-sm font-bold text-red-700 bg-red-50 border border-red-200 rounded-xl hover:bg-red-100 transition whitespace-nowrap">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="space-y-5">

            {{-- ══ Components (same style as details page) ══ --}}
            <div class="space-y-5">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold text-[#0A1A25]">Included Components</h2>
                    <span class="text-sm text-[#6B7280]">{{ $kit->parts->count() }} part{{ $kit->parts->count() !== 1 ? 's' : '' }}</span>
                </div>

                @if($kit->parts->isEmpty())
                    <div class="bg-white rounded-2xl border border-[#E5E9F0] p-10 text-center text-sm text-[#9AA6B6]">
                        No parts selected for this kit.
                    </div>
                @else
                    <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3">
                        @foreach($kit->parts as $part)
                            @php
                                $img = $part->primary_image_url;
                                $qty = $part->pivot->quantity ?? 1;
                            @endphp
                            <a href="{{ $part->full_url }}"
                               target="_blank"
                               class="bg-white rounded-xl border border-[#E5E9F0] shadow-sm hover:shadow-md transition-all overflow-hidden group">

                                <div class="h-28 bg-gray-50 flex items-center justify-center p-2.5 border-b border-[#E5E9F0] relative">
                                    <span class="absolute top-2 right-2 flex items-center justify-center min-w-[24px] h-5 px-1.5
                                                 bg-[#0B2B4A] text-white text-[10px] font-bold rounded-full">
                                        ×{{ $qty }}
                                    </span>
                                    @if($img)
                                        <img src="{{ $img }}" alt="{{ $part->name }}"
                                             class="max-w-full max-h-full object-contain group-hover:scale-105 transition-transform duration-200"
                                             onerror="this.style.display='none'">
                                    @else
                                        <svg class="w-12 h-12 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01"/>
                                        </svg>
                                    @endif
                                </div>

                                <div class="p-3">
                                    <div class="mb-1">
                                        <span class="text-[10px] font-mono font-bold text-[#6B7280] bg-gray-100 px-1.5 py-0.5 rounded truncate">
                                            {{ $part->part_number }}
                                        </span>
                                    </div>

                                    <h3 class="font-bold text-xs text-[#0A1A25] group-hover:text-[#0B2B4A] transition line-clamp-2 mb-1.5 leading-snug">
                                        {{ $part->name }}
                                    </h3>

                                    <div class="flex items-center justify-between gap-2">
                                        @if($part->category)
                                            <span class="text-[10px] bg-gray-100 text-[#6B7280] px-1.5 py-0.5 rounded-full truncate">
                                                {{ $part->category->name }}
                                            </span>
                                        @endif
                                        @if($part->manufacturer)
                                            <span class="text-[10px] text-[#9AA6B6] truncate">{{ $part->manufacturer->name }}</span>
                                        @endif
                                    </div>

                                </div>
                            </a>
                        @endforeach
                    </div>

                    <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm overflow-hidden">
                        <div class="px-5 py-3 border-b border-[#E5E9F0]">
                            <h3 class="text-sm font-bold text-[#0A1A25]">Details of Materials</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="bg-gray-50/60 border-b border-[#E5E9F0]">
                                        <th class="text-left px-5 py-2.5 text-[11px] font-bold text-[#9AA6B6] uppercase tracking-wider w-8">#</th>
                                        <th class="text-left px-5 py-2.5 text-[11px] font-bold text-[#9AA6B6] uppercase tracking-wider">Component</th>
                                        <th class="text-left px-5 py-2.5 text-[11px] font-bold text-[#9AA6B6] uppercase tracking-wider">Part Number</th>
                                        <th class="text-center px-5 py-2.5 text-[11px] font-bold text-[#9AA6B6] uppercase tracking-wider">Qty</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#F3F4F6]">
                                    @foreach($kit->parts as $idx => $part)
                                        @php $qty = $part->pivot->quantity ?? 1; @endphp
                                        <tr class="hover:bg-gray-50/50 transition">
                                            <td class="px-5 py-3 text-xs text-[#C0C8D2] font-bold">{{ $idx + 1 }}</td>
                                            <td class="px-5 py-3">
                                                <a href="{{ $part->full_url }}"
                                                   target="_blank"
                                                   class="font-semibold text-[#0A1A25] hover:text-[#0B2B4A] hover:underline transition">
                                                    {{ $part->name }}
                                                </a>
                                                @if($part->category)
                                                    <span class="ml-2 text-[10px] text-[#9AA6B6]">{{ $part->category->name }}</span>
                                                @endif
                                            </td>
                                            <td class="px-5 py-3">
                                                <span class="font-mono text-xs text-[#6B7280] bg-gray-100 px-2 py-0.5 rounded">
                                                    {{ $part->part_number }}
                                                </span>
                                            </td>
                                            <td class="px-5 py-3 text-center">
                                                <span class="inline-flex items-center justify-center min-w-[32px] h-6 px-2 rounded-full text-xs font-bold bg-gray-100 text-[#6B7280]">
                                                    {{ $qty }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>

            {{-- ══ Approval + History (side-by-side below materials) ══ --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-start">

                <div class="space-y-4">

                    {{-- Approve / Reject (fresh draft) --}}
                    @if($kit->status === 'draft' && !$kit->rejected_at && !$kit->re_rejected_at && !$kit->approved_at)
                    <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-5 space-y-3">
                        <h3 class="text-sm font-bold text-[#0A1A25]">Approval</h3>
                        <p class="text-xs text-[#6B7280]">Review the components then approve or reject this kit.</p>
                        <form method="POST" action="{{ route('admin.kits.approve', $kit) }}">
                            @csrf
                            <button type="submit" class="w-full py-2.5 bg-green-600 hover:bg-green-700 text-white text-sm font-bold rounded-xl transition">
                                Approve &amp; Publish
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.kits.reject', $kit) }}" x-data="{ open: false }">
                            @csrf
                            <button type="button" @click="open = !open"
                                    class="w-full py-2.5 bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 text-sm font-bold rounded-xl transition">
                                Reject
                            </button>
                            <div x-show="open" x-cloak class="mt-3 space-y-2">
                                <textarea name="rejection_reason" rows="3" required placeholder="Reason for rejection..."
                                          class="w-full px-3 py-2 border border-[#E5E9F0] rounded-xl text-xs resize-none focus:ring-2 focus:ring-red-400 outline-none"></textarea>
                                <button type="submit" class="w-full py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-bold rounded-xl transition">
                                    Confirm Reject
                                </button>
                            </div>
                        </form>
                    </div>
                    @endif

                    {{-- Re-Reject (published) --}}
                    @if($kit->status === 'published')
                    <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-5 space-y-3">
                        <h3 class="text-sm font-bold text-[#0A1A25]">Approval</h3>
                        <p class="text-xs text-[#6B7280]">Kit is live. Re-reject to pull it down.</p>
                        <form method="POST" action="{{ route('admin.kits.re-reject', $kit) }}" x-data="{ open: false }">
                            @csrf
                            <button type="button" @click="open = !open"
                                    class="w-full py-2.5 bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 text-sm font-bold rounded-xl transition">
                                Re-Reject (Pull Down)
                            </button>
                            <div x-show="open" x-cloak class="mt-3 space-y-2">
                                <textarea name="re_rejection_reason" rows="3" required placeholder="Reason..."
                                          class="w-full px-3 py-2 border border-[#E5E9F0] rounded-xl text-xs resize-none focus:ring-2 focus:ring-red-400 outline-none"></textarea>
                                <button type="submit" class="w-full py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-bold rounded-xl transition">
                                    Confirm Re-Reject
                                </button>
                            </div>
                        </form>
                    </div>
                    @endif

                    {{-- Re-Approve / Re-Reject (rejected draft) --}}
                    @if($kit->status === 'draft' && ($kit->rejected_at || $kit->re_rejected_at))
                    <div class="bg-white rounded-2xl border border-red-100 shadow-sm p-5 space-y-3">
                        <h3 class="text-sm font-bold text-[#0A1A25]">Approval</h3>
                        @php $reason = $kit->re_rejection_reason ?? $kit->rejection_reason; @endphp
                        @if($reason)
                            <div class="bg-red-50 border border-red-200 rounded-xl px-3 py-2.5">
                                <p class="text-[10px] font-bold text-red-700 uppercase tracking-wider mb-1">Rejection Reason</p>
                                <p class="text-xs text-red-800">{{ $reason }}</p>
                            </div>
                        @endif
                        <form method="POST" action="{{ route('admin.kits.re-approve', $kit) }}">
                            @csrf
                            <button type="submit" class="w-full py-2.5 bg-green-600 hover:bg-green-700 text-white text-sm font-bold rounded-xl transition">
                                Re-Approve &amp; Publish
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.kits.re-reject', $kit) }}" x-data="{ open: false }">
                            @csrf
                            <button type="button" @click="open = !open"
                                    class="w-full py-2.5 bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 text-sm font-bold rounded-xl transition">
                                Re-Reject Again
                            </button>
                            <div x-show="open" x-cloak class="mt-3 space-y-2">
                                <textarea name="re_rejection_reason" rows="3" required placeholder="Updated reason..."
                                          class="w-full px-3 py-2 border border-[#E5E9F0] rounded-xl text-xs resize-none focus:ring-2 focus:ring-red-400 outline-none"></textarea>
                                <button type="submit" class="w-full py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-bold rounded-xl transition">
                                    Confirm Re-Reject
                                </button>
                            </div>
                        </form>
                    </div>
                    @endif
                </div>

                {{-- Approval History --}}
                <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-5">
                    <h3 class="text-sm font-bold text-[#0A1A25] mb-4">Approval History</h3>
                    <div class="space-y-3">
                        @if($kit->approved_at)
                            <div class="flex items-start gap-3">
                                <div class="w-2 h-2 rounded-full bg-green-500 mt-1.5 flex-shrink-0"></div>
                                <div>
                                    <p class="text-xs font-semibold text-[#0A1A25]">Approved</p>
                                    <p class="text-[11px] text-[#6B7280]">{{ $kit->approved_at->format('M d, Y H:i') }}</p>
                                    @if($kit->approver) <p class="text-[11px] text-[#6B7280]">by {{ $kit->approver->name }}</p> @endif
                                </div>
                            </div>
                        @endif
                        @if($kit->rejected_at)
                            <div class="flex items-start gap-3">
                                <div class="w-2 h-2 rounded-full bg-red-500 mt-1.5 flex-shrink-0"></div>
                                <div>
                                    <p class="text-xs font-semibold text-[#0A1A25]">Rejected</p>
                                    <p class="text-[11px] text-[#6B7280]">{{ $kit->rejected_at->format('M d, Y H:i') }}</p>
                                    @if($kit->rejection_reason) <p class="text-[11px] text-red-600 mt-0.5">{{ $kit->rejection_reason }}</p> @endif
                                </div>
                            </div>
                        @endif
                        @if($kit->re_approved_at)
                            <div class="flex items-start gap-3">
                                <div class="w-2 h-2 rounded-full bg-green-400 mt-1.5 flex-shrink-0"></div>
                                <div>
                                    <p class="text-xs font-semibold text-[#0A1A25]">Re-Approved</p>
                                    <p class="text-[11px] text-[#6B7280]">{{ $kit->re_approved_at->format('M d, Y H:i') }}</p>
                                    @if($kit->reApprover) <p class="text-[11px] text-[#6B7280]">by {{ $kit->reApprover->name }}</p> @endif
                                </div>
                            </div>
                        @endif
                        @if($kit->re_rejected_at)
                            <div class="flex items-start gap-3">
                                <div class="w-2 h-2 rounded-full bg-red-400 mt-1.5 flex-shrink-0"></div>
                                <div>
                                    <p class="text-xs font-semibold text-[#0A1A25]">Re-Rejected</p>
                                    <p class="text-[11px] text-[#6B7280]">{{ $kit->re_rejected_at->format('M d, Y H:i') }}</p>
                                    @if($kit->re_rejection_reason) <p class="text-[11px] text-red-600 mt-0.5">{{ $kit->re_rejection_reason }}</p> @endif
                                </div>
                            </div>
                        @endif
                        @if(!$kit->approved_at && !$kit->rejected_at && !$kit->re_approved_at && !$kit->re_rejected_at)
                            <p class="text-xs text-[#9AA6B6]">No approval actions yet.</p>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
