<x-app-layout title="Role Applications">
    <div class="mb-6">
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-sm text-[#0B2B4A] hover:text-[#0a2340] font-medium transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Admin Dashboard
        </a>
    </div>
    <x-page-title title="Role Applications" subtitle="Reviewer and Vendor applications – approve or reject" />

    <x-card class="space-y-6 p-6">
        <form method="GET" action="{{ route('admin.role-requests') }}" class="flex flex-wrap gap-3 mb-6">
            <select name="status" class="py-3 px-4 bg-white border border-[#E5E9F0] rounded-xl text-sm text-[#0A1A25]">
                <option value="">All statuses</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
            <button type="submit" class="px-4 py-3 bg-[#0B2B4A] text-white text-sm font-medium rounded-xl hover:bg-[#0a2340] transition">Filter</button>
        </form>

        <div class="space-y-4">
            @forelse($roleRequests as $req)
                @php
                    $vendorData = $req->role === 'vendor' && is_array($req->request_data ?? null) ? $req->request_data : null;
                    $reviewerData = $req->role === 'reviewer' ? true : false;
                @endphp
                <div class="bg-white rounded-xl border border-[#E5E9F0] shadow-sm overflow-hidden">
                    <!-- Application row -->
                    <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-[#E5E9F0]">
                        <div class="flex flex-wrap items-center gap-3 sm:gap-4">
                            <div>
                                <p class="font-semibold text-[#0F172A]">{{ $req->user->name }}</p>
                                <p class="text-sm text-[#64748B]">{{ $req->user->email }}</p>
                            </div>
                            <span class="inline-flex px-2.5 py-1 rounded-lg text-xs font-semibold bg-[#0B2B4A]/10 text-[#0B2B4A]">{{ ucfirst($req->role) }}</span>
                            <span class="inline-flex px-2.5 py-1 rounded-lg text-xs font-semibold
                                @if($req->status === 'pending') bg-amber-100 text-amber-800
                                @elseif($req->status === 'approved') bg-green-100 text-green-800
                                @else bg-gray-100 text-gray-700
                                @endif">
                                {{ ucfirst($req->status) }}
                            </span>
                            <span class="text-sm text-[#64748B]">{{ $req->created_at->format('M j, Y H:i') }}</span>
                        </div>
                        <div class="shrink-0">
                            @if($req->status === 'pending')
                                <div class="flex items-center gap-2 flex-wrap">
                                    <form method="POST" action="{{ route('admin.role-requests.approve', $req) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 text-xs font-bold text-green-700 bg-green-50 rounded-lg hover:bg-green-100 transition">Approve</button>
                                    </form>
                                    <button type="button" onclick="document.getElementById('reject-form-{{ $req->id }}').classList.toggle('hidden')" class="px-3 py-1.5 text-xs font-bold text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition">Reject</button>
                                    <div id="reject-form-{{ $req->id }}" class="hidden w-full sm:w-auto mt-2 sm:mt-0 sm:inline">
                                        <form method="POST" action="{{ route('admin.role-requests.reject', $req) }}" class="flex gap-2 items-center flex-wrap">
                                            @csrf
                                            <input type="text" name="reason" placeholder="Reason (optional)" class="flex-1 min-w-[120px] rounded-lg border border-[#E5E9F0] px-3 py-1.5 text-sm">
                                            <button type="submit" class="text-xs font-bold text-red-600">Confirm</button>
                                        </form>
                                    </div>
                                </div>
                            @else
                                @if($req->approver)
                                    <span class="text-xs text-[#64748B]">By {{ $req->approver->name }}</span>
                                @endif
                            @endif
                        </div>
                    </div>

                    <!-- Details card inside -->
                    @if($vendorData)
                        <div class="p-4 sm:p-5 bg-slate-50/80 border-t border-[#E5E9F0]">
                            <p class="text-xs font-bold text-[#334155] uppercase tracking-wider mb-3">Vendor details</p>
                            <div class="bg-white rounded-lg border border-[#E5E9F0] p-4 shadow-sm">
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
                                    <div class="text-sm"><span class="text-[#64748B] block text-xs font-medium">Company name</span><span class="text-[#0A1A25]">{{ $vendorData['company_name'] ?? '—' }}</span></div>
                                    <div class="text-sm"><span class="text-[#64748B] block text-xs font-medium">Contact email</span><span class="text-[#0A1A25]">{{ $vendorData['contact_email'] ?? '—' }}</span></div>
                                    <div class="text-sm"><span class="text-[#64748B] block text-xs font-medium">Phone</span><span class="text-[#0A1A25]">{{ $vendorData['phone_number'] ?? '—' }}</span></div>
                                    <div class="text-sm"><span class="text-[#64748B] block text-xs font-medium">Website</span>@if(!empty($vendorData['website']))<a href="{{ $vendorData['website'] }}" target="_blank" rel="noopener" class="text-[#0B2B4A] hover:underline break-all">{{ Str::limit($vendorData['website'], 50) }}</a>@else <span class="text-[#0A1A25]">—</span> @endif</div>
                                    <div class="text-sm"><span class="text-[#64748B] block text-xs font-medium">City</span><span class="text-[#0A1A25]">{{ $vendorData['city'] ?? '—' }}</span></div>
                                    <div class="text-sm"><span class="text-[#64748B] block text-xs font-medium">Country</span><span class="text-[#0A1A25]">{{ $vendorData['country'] ?? '—' }}</span></div>
                                </div>
                                @if(!empty($vendorData['additional_information']))
                                    <div class="mt-4 pt-3 border-t border-[#E5E9F0] text-sm"><span class="text-[#64748B] font-medium">Additional information</span><p class="text-[#0A1A25] mt-0.5">{{ $vendorData['additional_information'] }}</p></div>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if($reviewerData)
                        <div class="p-4 sm:p-5 bg-slate-50/80 border-t border-[#E5E9F0]">
                            <p class="text-xs font-bold text-[#334155] uppercase tracking-wider mb-3">Reviewer details</p>
                            <div class="bg-white rounded-lg border border-[#E5E9F0] p-4 shadow-sm">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                                    <div class="text-sm"><span class="text-[#64748B] block text-xs font-medium">Applicant</span><span class="text-[#0A1A25]">{{ $req->user->name }}</span></div>
                                    <div class="text-sm"><span class="text-[#64748B] block text-xs font-medium">Email</span><span class="text-[#0A1A25]">{{ $req->user->email }}</span></div>
                                    <div class="text-sm sm:col-span-2"><span class="text-[#64748B] block text-xs font-medium">Applied</span><span class="text-[#0A1A25]">{{ $req->created_at->format('F j, Y \a\t g:i A') }}</span></div>
                                </div>
                                <p class="text-xs text-[#64748B] mt-3">No additional details submitted with reviewer application.</p>
                            </div>
                        </div>
                    @endif
                </div>
            @empty
                <div class="py-12 text-center text-[#64748B] bg-gray-50 rounded-xl border border-dashed border-[#E5E9F0]">
                    <p class="font-medium">No role applications yet.</p>
                </div>
            @endforelse
        </div>

        @if($roleRequests->hasPages())
            <div class="pt-4">
                {{ $roleRequests->withQueryString()->links('vendor.pagination.tailwind') }}
            </div>
        @endif
    </x-card>
</x-app-layout>
