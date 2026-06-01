<x-app-layout title="Contributor details">
    @if(auth()->check() && auth()->user()->hasRole('admin'))
    <div class="mb-6">
        <a href="{{ route('admin.contributors.index') }}" class="inline-flex items-center gap-2 text-sm text-[#0B2B4A] hover:text-[#0a2340] font-medium transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Contributors
        </a>
    </div>
    @endif

    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                @php
                    $fullName = trim((string) ($name ?? ''));
                    $firstName = trim((string) (preg_split('/\s+/', $fullName, -1, PREG_SPLIT_NO_EMPTY)[0] ?? ''));
                    $displayName = $firstName !== '' ? $firstName : $fullName;
                @endphp
                <h1 class="text-2xl font-bold text-[#0A1A25]" title="{{ $fullName }}">{{ $displayName }}</h1>
                @if(auth()->check() && auth()->user()->hasRole('admin') && $email)
                    <p class="text-sm text-[#64748B] mt-1">{{ $email }}</p>
                @endif
                <div class="flex flex-wrap gap-3 mt-2">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800">
                        {{ $approved_total }} approved
                    </span>
                    <span class="text-sm text-[#64748B]">{{ $approved_suggestions }} from suggestions · {{ $approved_feedback }} from feedback</span>
                </div>
            </div>
            @if(auth()->check() && auth()->user()->hasRole('admin'))
                @if($canInviteReviewer)
                    <form method="POST" action="{{ route('admin.contributors.invite-reviewer') }}" class="inline" onsubmit="return confirm('Send an invite email to become a Maker Reviewer to {{ addslashes($email) }}?');">
                        @csrf
                        <input type="hidden" name="email" value="{{ $email }}">
                        <input type="hidden" name="contributor_key" value="{{ $contributorKey }}">
                        <button type="submit" class="px-4 py-2 bg-[#0B2B4A] text-white text-sm font-medium rounded-xl hover:bg-[#0a2340] transition">
                            Invite to become Maker Reviewer
                        </button>
                    </form>
                @elseif($user && $user->hasRole('reviewer'))
                    <span class="px-4 py-2 rounded-xl bg-gray-100 text-gray-600 text-sm font-medium">Already a reviewer</span>
                @endif
            @endif
        </div>

        @if(session('success'))
            <div class="p-4 rounded-xl bg-green-50 text-green-800 text-sm">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="p-4 rounded-xl bg-red-50 text-red-800 text-sm">{{ session('error') }}</div>
        @endif
        @if(session('info'))
            <div class="p-4 rounded-xl bg-blue-50 text-blue-800 text-sm">{{ session('info') }}</div>
        @endif

        <x-card class="p-6">
            <h2 class="text-lg font-bold text-[#0A1A25] mb-4">Suggestions ({{ $suggestions->count() }})</h2>
            @if($suggestions->isEmpty())
                <p class="text-sm text-[#64748B]">No suggestions from this contributor.</p>
            @else
                <ul class="space-y-3">
                    @foreach($suggestions as $s)
                        <li class="flex flex-wrap items-start justify-between gap-2 py-2 border-b border-gray-100 last:border-0">
                            <div>
                                <span class="font-medium text-[#0F172A]">{{ Str::limit($s->subject ?? $s->type ?? 'Suggestion', 60) }}</span>
                                <span class="text-xs text-[#64748B] ml-2">{{ $s->created_at->format('M j, Y') }}</span>
                                <p class="text-sm text-[#64748B] mt-0.5">{{ Str::limit($s->message, 100) }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium
                                    @if($s->status === 'new') bg-amber-100 text-amber-800
                                    @elseif($s->status === 'read') bg-gray-100 text-gray-700
                                    @else bg-gray-200 text-gray-600
                                    @endif">{{ ucfirst($s->status) }}</span>
                                @if(auth()->check() && auth()->user()->hasRole('admin'))
                                <form method="POST" action="{{ route('admin.suggestions.destroy', $s) }}" class="inline" onsubmit="return confirm('Delete this suggestion?');">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="return_contributor" value="{{ $contributorKey }}">
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-xs font-medium">Delete</button>
                                </form>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-card>

        @if(auth()->check() && auth()->user()->hasRole('admin') && $user && $user->hasRole('reviewer'))
            <x-card class="p-6">
                <div class="flex items-start justify-between gap-4 mb-4">
                    <div>
                        <h2 class="text-lg font-bold text-[#0A1A25]">Contributor registration details</h2>
                        <p class="text-sm text-[#64748B] mt-1">Shown only because this contributor is a reviewer.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        @if($user->is_verified)
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800">Verified</span>
                        @else
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-700">Not verified</span>
                        @endif
                        <span class="text-xs text-[#64748B]">Joined {{ $user->created_at?->format('M j, Y') }}</span>
                    </div>
                </div>

                @php
                    $rows = [
                        'Full name' => $user->name,
                        'Organization name' => $user->organization_name,
                        'Role title' => $user->role_title,
                        'Account email' => $user->email,
                        'Contact email' => $user->contact_email,
                        'Phone number' => $user->phone_number,
                        'City' => $user->city,
                        'Country' => $user->country,
                        'Website' => $user->website,
                        'LinkedIn' => $user->linkedin_profile,
                    ];
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($rows as $label => $value)
                        <div class="rounded-xl border border-gray-100 bg-white p-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#64748B]">{{ $label }}</p>
                            @if(in_array($label, ['Website', 'LinkedIn'], true) && !empty($value))
                                <a href="{{ $value }}" target="_blank" rel="noopener noreferrer" class="mt-1 inline-flex items-center gap-1 text-sm font-semibold text-[#0B2B4A] hover:underline break-all">
                                    {{ $value }}
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                            @else
                                <p class="mt-1 text-sm font-semibold text-[#0F172A] break-words">{{ $value ?: '—' }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="rounded-xl border border-gray-100 bg-white p-4">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#64748B]">Expertise tags</p>
                        @if(!empty($user->expertise_tags))
                            <div class="mt-2 flex flex-wrap gap-2">
                                @foreach((array)$user->expertise_tags as $tag)
                                    @if(!empty(trim((string)$tag)))
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-800 border border-blue-100">{{ $tag }}</span>
                                    @endif
                                @endforeach
                            </div>
                        @else
                            <p class="mt-1 text-sm font-semibold text-[#0F172A]">—</p>
                        @endif
                    </div>
                    <div class="rounded-xl border border-gray-100 bg-white p-4">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#64748B]">Bio</p>
                        <p class="mt-1 text-sm text-[#0F172A] whitespace-pre-line">{{ $user->bio ?: '—' }}</p>
                    </div>
                </div>
            </x-card>
        @endif

        <x-card class="p-6">
            <h2 class="text-lg font-bold text-[#0A1A25] mb-4">Feedback ({{ $feedbackList->count() }})</h2>
            @if($feedbackList->isEmpty())
                <p class="text-sm text-[#64748B]">No feedback from this contributor.</p>
            @else
                <ul class="space-y-3">
                    @foreach($feedbackList as $fb)
                        <li class="flex flex-wrap items-start justify-between gap-2 py-2 border-b border-gray-100 last:border-0">
                            <div>
                                @if($fb->part)
                                    <a href="{{ $fb->part->full_url }}" target="_blank" class="font-medium text-[#0B2B4A] hover:underline">{{ $fb->part->part_number }}</a>
                                    <span class="text-xs text-[#64748B] ml-2">{{ $fb->created_at->format('M j, Y') }}</span>
                                @else
                                    <span class="text-[#64748B]">Part removed</span>
                                @endif
                                <p class="text-sm text-[#64748B] mt-0.5">{{ Str::limit($fb->message, 100) }}</p>
                            </div>
                            @if(auth()->check() && auth()->user()->hasRole('admin'))
                            <form method="POST" action="{{ route('admin.feedback.destroy', $fb) }}" class="inline" onsubmit="return confirm('Delete this feedback?');">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="return_contributor" value="{{ $contributorKey }}">
                                <button type="submit" class="text-red-600 hover:text-red-800 text-xs font-medium">Delete</button>
                            </form>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-card>
    </div>
</x-app-layout>
