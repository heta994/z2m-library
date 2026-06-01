<x-app-layout :title="($prefix === 'admin' ? 'Admin' : 'Reviewer') . ' • Categories'">
    <div class="space-y-6">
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
                    <svg class="h-5 w-5 text-red-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav class="flex items-center gap-2 text-sm text-[#6B7280] mb-1">
                    <a href="{{ $dashboardRoute }}" class="hover:text-[#0B2B4A] font-medium">{{ $prefix === 'admin' ? 'Admin' : 'Reviewer' }} Dashboard</a>
                    <span>/</span>
                    <span class="text-[#0A1A25] font-semibold">Categories</span>
                </nav>
                <h1 class="text-2xl md:text-3xl font-bold text-[#0A1A25]">Categories</h1>
                <p class="text-sm text-[#6B7280] mt-1">When a category doesn't exist, add it here so it appears in the part forms.</p>
            </div>
            <a href="{{ $createRoute }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#0B2B4A] text-white text-sm font-bold rounded-xl hover:bg-[#0a2340] transition shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add category
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm overflow-hidden">
            @if($categories->isEmpty())
                <div class="p-12 text-center">
                    <div class="w-14 h-14 mx-auto rounded-full bg-[#EAF3FF] flex items-center justify-center mb-4">
                        <svg class="w-7 h-7 text-[#0B2B4A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </div>
                    <p class="text-[#4E5A66] font-medium">No categories yet</p>
                    <p class="text-sm text-[#9AA6B6] mt-1">Add a category so you can assign it when creating parts.</p>
                    <a href="{{ $createRoute }}" class="inline-flex items-center gap-2 mt-4 px-4 py-2 bg-[#0B2B4A] text-white text-sm font-bold rounded-xl hover:bg-[#0a2340] transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Add category
                    </a>
                </div>
            @else
                <ul class="divide-y divide-[#E5E9F0]">
                    @foreach($categories as $category)
                        @php
                            $destroyRoute = $prefix === 'admin' ? route('admin.categories.destroy', $category) : route('reviewer.categories.destroy', $category);
                            $hasParts = $category->parts_count > 0;
                        @endphp
                        <li class="px-6 py-4 flex items-center justify-between gap-4 hover:bg-gray-50/50 transition">
                            <div>
                                <p class="font-semibold text-[#0A1A25]">{{ $category->display_name }}</p>
                                @if($category->code)
                                    <p class="text-xs text-[#9AA6B6] mt-0.5">Code: {{ $category->code }}</p>
                                @endif
                                @if($category->description)
                                    <p class="text-sm text-[#6B7280] mt-1">{{ Str::limit($category->description, 80) }}</p>
                                @endif
                            </div>
                            <div class="flex items-center gap-3 shrink-0">
                                <span class="text-xs font-medium text-[#9AA6B6]">{{ $category->parts_count }} part(s)</span>
                                
                                @if($prefix === 'admin')
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit category">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                @endif

                                <form method="POST" action="{{ $destroyRoute }}" class="inline" onsubmit="return confirm({{ $hasParts ? "'Delete this category? Any parts in it will become uncategorized and can be reassigned later.'" : "'Delete this category?'" }});">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="{{ $hasParts ? 'Delete category (parts will be uncategorized)' : 'Delete category' }}">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</x-app-layout>
