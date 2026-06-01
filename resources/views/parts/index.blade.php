<x-app-layout title="Parts">
@push('schema')
    @include('components.structured-data', [
        'schema' => $structuredData->generateBreadcrumbSchema([
            ['name' => 'Library', 'url' => route('parts.index')],
        ]),
    ])
@endpush
    <!-- Back Button -->
    @php
        $showStaffPartCards = auth()->check()
            && (auth()->user()->hasRole('admin') || auth()->user()->hasRole('reviewer'));
    @endphp
    @auth
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            @if(auth()->user()->hasRole('admin'))
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-sm text-[#0B2B4A] hover:text-[#0a2340] font-medium transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to Admin Dashboard
                </a>
            @else
                <span></span>
            @endif
            @if($showStaffPartCards)
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('sticker2.home') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-white text-[#0B2B4A] text-sm font-bold rounded-xl shadow border border-[#0B2B4A]/15 hover:bg-[#0B2B4A] hover:text-white transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a1 1 0 001-1v-4a1 1 0 00-1-1H9a1 1 0 00-1 1v4a1 1 0 001 1zm0-12V5a1 1 0 011-1h6a1 1 0 011 1v4H8z"/>
                        </svg>
                        Print Labels
                    </a>
                    <a href="{{ route('parts.create') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#0B2B4A] text-white text-sm font-bold rounded-xl shadow hover:bg-[#0a2340] transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Create Part
                    </a>
                </div>
            @endif
        </div>
    @endauth
    <!-- Hero Section -->
    <div class="mb-12 bg-gradient-to-br from-[#0A1A25] to-[#0B2B4A] rounded-[2rem] p-8 sm:p-12 text-white shadow-xl relative overflow-hidden">
        <!-- Decorative subtle pattern -->
        <div class="pointer-events-none absolute inset-0 opacity-5" style="background-image: radial-gradient(white 1px, transparent 1px); background-size: 24px 24px;"></div>
        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="flex-1 max-w-[700px]">
                <p class="text-xs uppercase tracking-widest text-blue-300 font-bold mb-4 font-mono">PARTNUMBER LIBRARY</p>
                <h1 class="text-4xl sm:text-5xl font-bold mb-4 font-sans tracking-tight">Browse Components</h1>
                <p class="text-blue-100/80 leading-relaxed text-lg max-w-xl">Discover parts, learn electronics, and manage inventory for your educational institution.</p>
            </div>
        </div>

        <div class="relative z-10 flex flex-col sm:flex-row gap-4 mb-8">
            <form method="GET" action="{{ route('parts.index') }}" class="flex-1 relative z-20">
                <div class="flex flex-col sm:flex-row gap-2 bg-white p-2 rounded-2xl sm:rounded-full shadow-[0_8px_30px_rgb(0,0,0,0.06)] border border-gray-100/80 backdrop-blur-xl">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" name="q" value="{{ request('q') }}" 
                               placeholder="Search parts by name, code, or keyword..."
                               class="w-full pl-12 pr-4 py-3 bg-transparent border-none focus:ring-0 text-gray-800 placeholder-gray-400 text-sm font-medium">
                    </div>
                    
                    <div class="flex items-center gap-2 border-t sm:border-t-0 sm:border-l border-gray-100 pt-3 sm:pt-0 pl-0 sm:pl-3">
                        <div class="relative min-w-[140px] sm:min-w-[180px]">
                            <select name="category" onchange="this.form.submit()" 
                                    class="w-full pl-4 pr-10 py-3 bg-transparent border-none focus:ring-0 text-gray-700 text-sm font-medium cursor-pointer transition focus:outline-none">
                                <option value="">All Categories</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ (string)request('category') === (string)$cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="px-8 py-3 bg-[#0B2B4A] text-white text-sm font-bold rounded-full hover:bg-blue-700 active:scale-95 transition-all shadow-md shadow-blue-900/20 whitespace-nowrap">
                            Search
                        </button>
                    </div>

                    @if(request('manufacturers'))
                        @foreach((array)request('manufacturers') as $man)
                            <input type="hidden" name="manufacturers[]" value="{{ $man }}">
                        @endforeach
                    @endif
                    @if(request('tags'))
                        @foreach((array)request('tags') as $tag)
                            <input type="hidden" name="tags[]" value="{{ $tag }}">
                        @endforeach
                    @endif
                    @if(request('kits'))
                        @foreach((array)request('kits') as $kitId)
                            <input type="hidden" name="kits[]" value="{{ $kitId }}">
                        @endforeach
                    @endif
                    @if(request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                    @endif
                </div>
            </form>
            <div class="flex items-center gap-3 flex-shrink-0">
                <a href="{{ route('parts.export', array_merge(request()->query(), ['format' => 'csv'])) }}" class="inline-flex items-center gap-2 px-3 sm:px-4 py-2 bg-white border border-[#E5E9F0] text-[#0A1A25] text-sm font-medium rounded-full hover:bg-gray-50 transition shadow-sm">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span class="hidden sm:inline">Download </span>CSV
                </a>
                <a href="{{ route('parts.export', array_merge(request()->query(), ['format' => 'pdf'])) }}" class="inline-flex items-center gap-2 px-3 sm:px-4 py-2 bg-white border border-[#E5E9F0] text-[#0A1A25] text-sm font-medium rounded-full hover:bg-gray-50 transition shadow-sm">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    <span class="hidden sm:inline">Download </span>PDF
                </a>
            </div>
        </div>
    </div>

    <div x-data="{ filterOpen: false }">

        <!-- Mobile only: opens filter drawer (hidden on desktop via Tailwind + .parts-index-mobile-only) -->
        <div class="parts-index-mobile-only md:hidden mb-4 flex items-center gap-3">
            <button @click="filterOpen = true"
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#0B2B4A] text-white text-sm font-bold rounded-xl shadow-sm active:scale-95 transition-transform">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
                </svg>
                Filters
                @if(request('categories') || request('manufacturers') || request('tags') || request('kits'))
                    <span class="inline-flex items-center justify-center w-4 h-4 text-[9px] font-black bg-white text-[#0B2B4A] rounded-full">
                        {{ count((array)request('categories', [])) + count((array)request('manufacturers', [])) + count((array)request('tags', [])) + count((array)request('kits', [])) }}
                    </span>
                @endif
            </button>
        </div>

        <!-- Mobile Backdrop -->
        <div x-show="filterOpen"
             @click="filterOpen = false"
             x-transition:enter="transition-opacity ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="parts-index-mobile-only fixed inset-0 bg-black/50 z-40 md:hidden"
             style="display:none;"></div>

    <div class="flex gap-8 items-start">
        <!-- Sidebar Filters -->
        <aside id="filterSidebar" class="w-[280px] flex-shrink-0"
               :class="filterOpen ? 'fixed inset-y-0 left-0 z-50 w-80 max-w-[85vw] overflow-y-auto bg-white shadow-2xl' : 'hidden md:block'">

            <!-- Mobile only: drawer title + close (refine card below stays on desktop) -->
            <div class="parts-index-mobile-only md:hidden sticky top-0 bg-white px-5 py-4 border-b border-[#E5E9F0] flex items-center justify-between z-10">
                <h2 class="text-base font-bold text-[#0A1A25]">Filters</h2>
                <button @click="filterOpen = false"
                        class="p-1.5 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="p-5 md:p-0">
            <div class="bg-white rounded-[1.5rem] border border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] p-6 overflow-hidden md:sticky md:top-24">
                <h2 class="text-xl font-bold text-gray-900 mb-1">Filters</h2>
                <p class="text-sm text-gray-500 mb-6">Refine your search</p>
                
                <!-- Selected Filters Display -->
                @if(request('categories') || request('manufacturers') || request('tags') || request('kits'))
                    <div class="mb-6 pb-4 border-b border-[#E5E9F0]">
                        <p class="text-xs font-medium text-[#0A1A25] mb-2">Selected:</p>
                        <div class="flex flex-wrap gap-2">
                            @if(request('categories'))
                                @foreach((array)request('categories') as $catId)
                                    @php $cat = $categories->firstWhere('id', (int) $catId); @endphp
                                    @if($cat)
                                        <span class="inline-flex items-center px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">
                                            {{ $cat->display_name }}
                                            <button type="button" onclick="removeFilter('categories', '{{ $catId }}')" class="ml-1 text-blue-600 hover:text-blue-800">×</button>
                                        </span>
                                    @endif
                                @endforeach
                            @endif
                            @if(request('manufacturers'))
                                @foreach((array)request('manufacturers') as $manufacturerName)
                                    <span class="inline-flex items-center px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">
                                        {{ $manufacturerName }}
                                        <button type="button" onclick="removeFilter('manufacturers', {{ json_encode($manufacturerName) }})" class="ml-1 text-blue-600 hover:text-blue-800">×</button>
                                    </span>
                                @endforeach
                            @endif
                            @if(request('tags'))
                                @foreach((array)request('tags') as $tagId)
                                    @php $tag = $tags->firstWhere('id', (int) $tagId); @endphp
                                    @if($tag)
                                        <span class="inline-flex items-center px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">
                                            {{ $tag->name }}
                                            <button type="button" onclick="removeFilter('tags', '{{ $tagId }}')" class="ml-1 text-blue-600 hover:text-blue-800">×</button>
                                        </span>
                                    @endif
                                @endforeach
                            @endif
                            @if(request('kits'))
                                @foreach((array)request('kits') as $kitId)
                                    @php $selKit = $kits->firstWhere('id', (int) $kitId); @endphp
                                    @if($selKit)
                                        <span class="inline-flex items-center px-2 py-1 text-xs font-medium bg-indigo-100 text-indigo-900 rounded-full">
                                            Kit: {{ $selKit->name }}
                                            <button type="button" onclick="removeFilter('kits', '{{ $kitId }}')" class="ml-1 text-indigo-700 hover:text-indigo-900">×</button>
                                        </span>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                    </div>
                @endif

                <form method="GET" action="{{ route('parts.index') }}" id="filterForm">
                    @if(request('q'))
                        <input type="hidden" name="q" value="{{ request('q') }}">
                    @endif
                    @if(request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                    @endif

                    <!-- Category Filter -->
                    <div class="mb-6">
                        <button type="button" class="flex items-center justify-between w-full text-left text-sm font-medium text-[#0A1A25] mb-3" onclick="toggleFilter('categoryFilter')">
                            <span>Category</span>
                            <svg id="categoryFilterIcon" class="w-5 h-5 text-[#6B7280] transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div id="categoryFilter" class="hidden space-y-1 max-h-64 overflow-y-auto pr-2 filter-scrollbar" style="max-height: 16rem;">
                            @forelse($categories as $category)
                                <label class="flex items-center text-sm text-[#0A1A25] cursor-pointer hover:bg-blue-50 p-2 rounded transition {{ in_array($category->id, (array)request('categories', [])) ? 'bg-blue-50' : '' }}">
                                    <input type="checkbox" name="categories[]" value="{{ $category->id }}" 
                                           {{ in_array($category->id, (array)request('categories', [])) ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 mr-2 flex-shrink-0">
                                    <span class="flex-1 min-w-0 break-words line-clamp-2">{{ $category->display_name }}</span>
                                </label>
                            @empty
                                <p class="text-sm text-[#6B7280] p-2">No categories available</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Safety & Compliance Filter -->
                    <div class="mb-6">
                        <button type="button" class="flex items-center justify-between w-full text-left text-sm font-medium text-[#0A1A25] mb-3" onclick="toggleFilter('manufacturerFilter')">
                            <span>Manufacturer</span>
                            <svg id="manufacturerFilterIcon" class="w-5 h-5 text-[#6B7280] transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div id="manufacturerFilter" class="hidden space-y-1 max-h-64 overflow-y-auto pr-2 filter-scrollbar" style="max-height: 16rem;">
                            @forelse($manufacturers as $manufacturerName)
                                <label class="flex items-center text-sm text-[#0A1A25] cursor-pointer hover:bg-blue-50 p-2 rounded transition {{ in_array($manufacturerName, (array)request('manufacturers', [])) ? 'bg-blue-50' : '' }}">
                                    <input type="checkbox" name="manufacturers[]" value="{{ $manufacturerName }}"
                                           {{ in_array($manufacturerName, (array)request('manufacturers', [])) ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 mr-2 flex-shrink-0">
                                    <span class="flex-1 min-w-0 break-words line-clamp-2">{{ $manufacturerName }}</span>
                                </label>
                            @empty
                                <p class="text-sm text-[#6B7280] p-2">No manufacturers available</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Learning Objectives Filter -->
                    <div class="mb-6">
                        <button type="button" class="flex items-center justify-between w-full text-left text-sm font-medium text-[#0A1A25] mb-3" onclick="toggleFilter('tagsFilter')">
                            <span>Tags</span>
                            <svg id="tagsFilterIcon" class="w-5 h-5 text-[#6B7280] transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div id="tagsFilter" class="hidden space-y-1 max-h-64 overflow-y-auto pr-2 filter-scrollbar" style="max-height: 16rem;">
                            @forelse($tags as $tag)
                                <label class="flex items-center text-sm text-[#0A1A25] cursor-pointer hover:bg-blue-50 p-2 rounded transition {{ in_array($tag->id, (array)request('tags', [])) ? 'bg-blue-50' : '' }}">
                                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" 
                                           {{ in_array($tag->id, (array)request('tags', [])) ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 mr-2 flex-shrink-0">
                                    <span class="flex-1 min-w-0 break-words line-clamp-2">{{ $tag->name }}</span>
                                </label>
                            @empty
                                <p class="text-sm text-[#6B7280] p-2">No tags available</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Kits filter -->
                    <div class="mb-6">
                        <button type="button" class="flex items-center justify-between w-full text-left text-sm font-medium text-[#0A1A25] mb-3" onclick="toggleFilter('kitsFilter')">
                            <span>Kits</span>
                            <svg id="kitsFilterIcon" class="w-5 h-5 text-[#6B7280] transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div id="kitsFilter" class="hidden space-y-1 max-h-64 overflow-y-auto pr-2 filter-scrollbar" style="max-height: 16rem;">
                            @forelse($kits as $kit)
                                <label class="flex items-center text-sm text-[#0A1A25] cursor-pointer hover:bg-blue-50 p-2 rounded transition {{ in_array($kit->id, array_map('intval', (array) request('kits', []))) ? 'bg-blue-50' : '' }}">
                                    <input type="checkbox" name="kits[]" value="{{ $kit->id }}"
                                           {{ in_array($kit->id, array_map('intval', (array) request('kits', []))) ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 mr-2 flex-shrink-0">
                                    <span class="flex-1 min-w-0 break-words line-clamp-2">{{ $kit->name }}</span>
                                </label>
                            @empty
                                <p class="text-sm text-[#6B7280] p-2">No kits available</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="flex flex-col gap-2 pt-4 border-t border-[#E5E9F0]">
                        <button type="submit" class="w-full px-4 py-2 bg-[#0B2B4A] text-white text-sm font-medium rounded-xl hover:bg-[#0a2340] transition">
                            Apply Filters
                        </button>
                        <a href="{{ route('parts.index', array_filter(['q' => request('q'), 'sort' => request('sort')])) }}" 
                           class="w-full px-4 py-2 bg-white border border-[#0B2B4A] text-[#0B2B4A] text-sm font-medium rounded-xl hover:bg-gray-50 transition text-center">
                            Clear All
                        </a>
                    </div>
                </form>
            </div>
            </div><!-- /p-5 md:p-0 -->
        </aside>

        <!-- Main Content -->
        <div class="flex-1 min-w-0">
            <div class="flex items-center justify-between mb-6">
                <p class="text-sm text-[#6B7280]">
                    @if(!empty($kitsAsPrimaryResults))
                        Showing {{ $filteredKits->count() }} kit{{ $filteredKits->count() === 1 ? '' : 's' }}
                    @else
                        Showing {{ $parts->total() }} parts
                    @endif
                </p>
                <form method="GET" action="{{ route('parts.index') }}" class="flex items-center gap-2">
                    @if(request('q'))
                        <input type="hidden" name="q" value="{{ request('q') }}">
                    @endif
                    @if(request('categories'))
                        @foreach((array)request('categories') as $cat)
                            <input type="hidden" name="categories[]" value="{{ $cat }}">
                        @endforeach
                    @endif
                    @if(request('manufacturers'))
                        @foreach((array)request('manufacturers') as $man)
                            <input type="hidden" name="manufacturers[]" value="{{ $man }}">
                        @endforeach
                    @endif
                    @if(request('tags'))
                        @foreach((array)request('tags') as $tag)
                            <input type="hidden" name="tags[]" value="{{ $tag }}">
                        @endforeach
                    @endif
                    @if(request('kits'))
                        @foreach((array)request('kits') as $kitId)
                            <input type="hidden" name="kits[]" value="{{ $kitId }}">
                        @endforeach
                    @endif
                    <select name="sort" onchange="this.form.submit()" class="text-sm border border-[#E5E9F0] rounded-lg px-3 py-1.5 focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] text-[#0A1A25]">
                        <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Latest</option>
                        <option value="name_asc" {{ request('sort') === 'name_asc' ? 'selected' : '' }}>Name (A-Z)</option>
                        <option value="name_desc" {{ request('sort') === 'name_desc' ? 'selected' : '' }}>Name (Z-A)</option>
                        <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest</option>
                    </select>
                </form>
            </div>

            @if(request('q') && isset($matchedKits) && $matchedKits->isNotEmpty() && $parts->count() > 0)
                <div class="mb-6 bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-5">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                        <div>
                            <h3 class="text-base font-bold text-[#0A1A25]">Matching Kits</h3>
                            <p class="text-sm text-[#6B7280]">Related kits for "{{ request('q') }}".</p>
                        </div>
                        <a href="{{ route('kits.public.index', ['q' => request('q')]) }}"
                           class="inline-flex items-center justify-center px-4 py-2 text-xs font-bold text-[#0B2B4A] bg-blue-50 border border-blue-100 rounded-xl hover:bg-blue-100 transition">
                            View All Kit Results
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                        @foreach($matchedKits as $kit)
                            <a href="{{ route('kits.public.show', $kit) }}"
                               class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm hover:shadow-md transition-all overflow-hidden group">
                                <div class="h-40 flex items-center justify-center overflow-hidden border-b border-gray-50 relative bg-gray-50">
                                    @php 
                                        $previewParts = collect();
                                        foreach($kit->parts as $kp) {
                                            if($kp->primary_image_url) $previewParts->push($kp);
                                            if($previewParts->count() >= 4) break;
                                        }
                                    @endphp
                                    @if($previewParts->isEmpty())
                                        <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                                        </svg>
                                    @else
                                        <div class="grid grid-cols-2 grid-rows-2 w-full h-full gap-0.5 bg-gray-100">
                                            @foreach($previewParts as $p)
                                                <div class="bg-white flex items-center justify-center overflow-hidden h-full w-full relative group/img">
                                                    <img src="{{ $p->primary_image_url }}" alt="" class="absolute inset-0 w-full h-full object-contain p-3 group-hover/img:scale-110 transition-transform duration-500" onerror="this.style.display='none'">
                                                </div>
                                            @endforeach
                                            @for($i = $previewParts->count(); $i < 4; $i++)
                                                <div class="bg-white flex items-center justify-center overflow-hidden h-full w-full">
                                                    <svg class="w-6 h-6 text-gray-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01"/>
                                                    </svg>
                                                </div>
                                            @endfor
                                        </div>
                                    @endif
                                </div>
                                <div class="p-4">
                                    <h3 class="font-bold text-[#0A1A25] text-sm group-hover:text-[#0B2B4A] transition line-clamp-2 mb-1">
                                        {{ $kit->name }}
                                    </h3>
                                    @if($kit->description)
                                        <p class="text-xs text-[#6B7280] line-clamp-2 mb-2">{{ $kit->description }}</p>
                                    @endif
                                    <p class="text-[11px] text-[#9AA6B6]">
                                        {{ $kit->parts->count() }} component{{ $kit->parts->count() !== 1 ? 's' : '' }}
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if(!empty($kitsAsPrimaryResults))
                @if($filteredKits->isNotEmpty())
                    <div class="mb-6 bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-5">
                        <div class="mb-4">
                            <h3 class="text-base font-bold text-[#0A1A25]">Kits matching your filter</h3>
                            <p class="text-sm text-[#6B7280]">Open a kit to see all components. Clear the Kits filter to return to the parts catalog.</p>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                            @foreach($filteredKits as $kit)
                                <a href="{{ route('kits.public.show', $kit) }}"
                                   class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm hover:shadow-md transition-all overflow-hidden group">
                                    <div class="h-40 flex items-center justify-center overflow-hidden border-b border-gray-50 relative bg-gray-50">
                                        @php 
                                            $previewParts = collect();
                                            foreach($kit->parts as $kp) {
                                                if($kp->primary_image_url) $previewParts->push($kp);
                                                if($previewParts->count() >= 4) break;
                                            }
                                        @endphp
                                        @if($previewParts->isEmpty())
                                            <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                                            </svg>
                                        @else
                                            <div class="grid grid-cols-2 grid-rows-2 w-full h-full gap-0.5 bg-gray-100">
                                                @foreach($previewParts as $p)
                                                    <div class="bg-white flex items-center justify-center overflow-hidden h-full w-full relative group/img">
                                                        <img src="{{ $p->primary_image_url }}" alt="" class="absolute inset-0 w-full h-full object-contain p-3 group-hover/img:scale-110 transition-transform duration-500" onerror="this.style.display='none'">
                                                    </div>
                                                @endforeach
                                                @for($i = $previewParts->count(); $i < 4; $i++)
                                                    <div class="bg-white flex items-center justify-center overflow-hidden h-full w-full">
                                                        <svg class="w-6 h-6 text-gray-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01"/>
                                                        </svg>
                                                    </div>
                                                @endfor
                                            </div>
                                        @endif
                                    </div>
                                    <div class="p-4">
                                        <h3 class="font-bold text-[#0A1A25] text-sm group-hover:text-[#0B2B4A] transition line-clamp-2 mb-1">
                                            {{ $kit->name }}
                                        </h3>
                                        @if($kit->description)
                                            <p class="text-xs text-[#6B7280] line-clamp-2 mb-2">{{ $kit->description }}</p>
                                        @endif
                                        <p class="text-[11px] text-[#9AA6B6]">
                                            {{ $kit->parts->count() }} component{{ $kit->parts->count() !== 1 ? 's' : '' }}
                                        </p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="mb-6 bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-8 text-center">
                        <p class="text-[#0A1A25] font-medium mb-1">No kits found</p>
                        <p class="text-sm text-[#6B7280]">None of the selected kit IDs are published, or they were removed. Clear the Kits filter to browse parts.</p>
                    </div>
                @endif
            @endif

            @if(empty($kitsAsPrimaryResults))
            @if($showStaffPartCards)
                <p class="text-sm text-[#6B7280] mb-4">
                    Part cards show <span class="font-medium text-[#0A1A25]">image, part number, name, subtitle, and category</span> when each field is filled in create/edit.
                </p>
            @endif
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                @forelse($parts as $part)
                    @include('parts.partials.card', ['part' => $part, 'staffCard' => $showStaffPartCards])
                @empty
                    <div class="col-span-3">
                        @if(request('q') && isset($matchedKits) && $matchedKits->isNotEmpty())
                            <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-6">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                                    <div>
                                        <h3 class="text-base font-bold text-[#0A1A25]">No parts found</h3>
                                        <p class="text-sm text-[#6B7280]">Showing matching kits for "{{ request('q') }}".</p>
                                    </div>
                                    <a href="{{ route('kits.public.index', ['q' => request('q')]) }}"
                                       class="inline-flex items-center justify-center px-4 py-2 text-xs font-bold text-[#0B2B4A] bg-blue-50 border border-blue-100 rounded-xl hover:bg-blue-100 transition">
                                        View All Kit Results
                                    </a>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                                    @foreach($matchedKits as $kit)
                                        <a href="{{ route('kits.public.show', $kit) }}"
                                           class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm hover:shadow-md transition-all overflow-hidden group">

                                            <div class="h-32 bg-gray-50 p-3 flex items-center justify-center gap-2 overflow-hidden border-b border-[#E5E9F0]">
                                                @php $previewParts = $kit->parts->take(4); @endphp
                                                @if($previewParts->isEmpty())
                                                    <svg class="w-10 h-10 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                                                    </svg>
                                                @else
                                                    <div class="grid grid-cols-2 gap-1.5 w-full h-full max-w-[100px] max-h-[100px] mx-auto">
                                                        @foreach($previewParts as $p)
                                                            @php $img = $p->primary_image_url; @endphp
                                                            <div class="bg-white rounded-lg border border-gray-100 flex items-center justify-center overflow-hidden aspect-square">
                                                                @if($img)
                                                                    <img src="{{ $img }}" alt="" class="w-full h-full object-contain p-0.5" onerror="this.style.display='none'">
                                                                @else
                                                                    <svg class="w-4 h-4 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01"/>
                                                                    </svg>
                                                                @endif
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="p-4">
                                                <h3 class="font-bold text-[#0A1A25] text-sm group-hover:text-[#0B2B4A] transition line-clamp-2 mb-1">
                                                    {{ $kit->name }}
                                                </h3>
                                                @if($kit->description)
                                                    <p class="text-xs text-[#6B7280] line-clamp-2 mb-2">{{ $kit->description }}</p>
                                                @endif
                                                <p class="text-[11px] text-[#9AA6B6]">
                                                    {{ $kit->parts->count() }} component{{ $kit->parts->count() !== 1 ? 's' : '' }}
                                                </p>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-12 text-center">
                                <p class="text-[#6B7280] text-lg">No parts found.</p>
                            </div>
                        @endif
                    </div>
                @endforelse
            </div>
            @endif

            @if(empty($kitsAsPrimaryResults))
            <div class="mt-12">
                <div class="flex flex-col items-center gap-4">
                    <p class="text-sm text-[#6B7280]">
                        Showing {{ $parts->firstItem() ?? 0 }} to {{ $parts->lastItem() ?? 0 }} of {{ $parts->total() }} results
                    </p>
                    <div>
                        {{ $parts->withQueryString()->links() }}
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
    </div>{{-- /x-data filterOpen --}}

    @push('scripts')
    <style>
        /* Custom Scrollbar Styling for Filters - Thin and Subtle */
        .filter-scrollbar {
            overflow-y: auto !important;
            scrollbar-gutter: stable;
        }
        
        .hidden.filter-scrollbar {
            display: none !important;
            overflow: hidden !important;
            max-height: 0 !important;
            opacity: 0;
        }
        
        .filter-scrollbar:not(.hidden) {
            display: block;
            opacity: 1;
        }
        
        .filter-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        
        .filter-scrollbar::-webkit-scrollbar-track {
            background: transparent;
            border-radius: 3px;
        }
        
        .filter-scrollbar::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 3px;
            min-height: 20px;
        }
        
        .filter-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #9ca3af;
        }
        
        .filter-scrollbar::-webkit-scrollbar-thumb:active {
            background: #6b7280;
        }
        
        .filter-scrollbar {
            scrollbar-width: thin;
            scrollbar-color: #d1d5db transparent;
        }
        
        .filter-scrollbar > * {
            min-height: 0;
        }
        
        .filter-scrollbar label {
            word-wrap: break-word;
            overflow-wrap: break-word;
            max-width: 100%;
        }
        
        .filter-scrollbar label span {
            word-break: break-word;
            overflow-wrap: break-word;
            hyphens: auto;
        }
        
        /* Desktop: sidebar is always visible; override Alpine display:none */
        @media (min-width: 768px) {
            /* Force-hide mobile-only filter UI (toggle row, backdrop, Filters+X header) */
            .parts-index-mobile-only {
                display: none !important;
            }

            #filterSidebar {
                display: block !important;
                position: static !important;
                width: 280px !important;
                min-width: 280px !important;
                max-width: 280px !important;
                box-shadow: none !important;
                overflow: visible !important;
                background: transparent !important;
                z-index: auto !important;
                flex-shrink: 0;
            }
        }
        /* Mobile: no fixed min-width so it can be a full-height drawer */
        @media (max-width: 767px) {
            #filterSidebar {
                min-width: 0;
                max-width: 85vw;
            }
        }
        
        /* Product Cards Grid - Equal Heights */
        .grid.grid-cols-1 {
            display: grid;
        }
        
        .grid.grid-cols-1 > * {
            display: flex;
            flex-direction: column;
        }
        
        /* Ensure all cards have same height in grid */
        @media (min-width: 768px) {
            .grid.md\:grid-cols-2 > * {
                display: flex;
                flex-direction: column;
            }
        }
        
        @media (min-width: 1024px) {
            .grid.lg\:grid-cols-3 > * {
                display: flex;
                flex-direction: column;
            }
        }
        
        /* Ensure button area has consistent height */
        .product-card-button-area {
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }
        

        
        /* Ensure consistent spacing when category tag is missing */
        div.mb-4.flex-shrink-0:empty {
            height: 28px;
        }
        
        /* Ensure product title has consistent height */
        .product-title-clamp {
            display: -webkit-box;
            -webkit-line-clamp: 4;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.4;
            max-height: 5.6rem;
            word-wrap: break-word;
            word-break: break-word;
        }
        
        /* Ensure grid items stretch to equal heights */
        .grid.items-stretch > * {
            height: 100%;
        }
        
        /* Prevent content from expanding cards */
        .flex-grow.flex.flex-col {
            min-height: 0;
            overflow: hidden;
        }
    </style>
    <script>
        function toggleFilter(filterId) {
            const filter = document.getElementById(filterId);
            const icon = document.getElementById(filterId + 'Icon');
            
            if (!filter || !icon) return;
            
            if (filter.classList.contains('hidden')) {
                filter.classList.remove('hidden');
                icon.classList.add('rotate-180');
            } else {
                filter.classList.add('hidden');
                icon.classList.remove('rotate-180');
            }
        }

        function removeFilter(type, value) {
            const url = new URL(window.location.href);
            const params = url.searchParams;
            const currentValues = params.getAll(type + '[]');
            const newValues = currentValues.filter(v => v !== value);
            
            params.delete(type + '[]');
            newValues.forEach(v => params.append(type + '[]', v));
            
            window.location.href = url.toString();
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Expand active filter sections
            const hasCategories = {{ request('categories') ? 'true' : 'false' }};
            const hasManufacturers = {{ request('manufacturers') ? 'true' : 'false' }};
            const hasTags = {{ request('tags') ? 'true' : 'false' }};
            const hasKits = {{ request('kits') ? 'true' : 'false' }};

            if (hasCategories) toggleFilter('categoryFilter');
            if (hasManufacturers) toggleFilter('manufacturerFilter');
            if (hasTags) toggleFilter('tagsFilter');
            if (hasKits) toggleFilter('kitsFilter');

            // Fallback icons if not toggled
            const categoryFilter = document.getElementById('categoryFilter');
            const categoryIcon = document.getElementById('categoryFilterIcon');
            if (categoryFilter && categoryFilter.classList.contains('hidden')) {
                if (categoryIcon) categoryIcon.classList.remove('rotate-180');
            }
            
            const manufacturerFilter = document.getElementById('manufacturerFilter');
            const manufacturerIcon = document.getElementById('manufacturerFilterIcon');
            if (manufacturerFilter && manufacturerFilter.classList.contains('hidden')) {
                if (manufacturerIcon) manufacturerIcon.classList.remove('rotate-180');
            }
            
            const tagsFilter = document.getElementById('tagsFilter');
            const tagsIcon = document.getElementById('tagsFilterIcon');
            if (tagsFilter && tagsFilter.classList.contains('hidden')) {
                if (tagsIcon) tagsIcon.classList.remove('rotate-180');
            }

            const kitsFilter = document.getElementById('kitsFilter');
            const kitsIcon = document.getElementById('kitsFilterIcon');
            if (kitsFilter && kitsFilter.classList.contains('hidden')) {
                if (kitsIcon) kitsIcon.classList.remove('rotate-180');
            }

            // Live Search Implementation
            const searchInput = document.querySelector('input[name="q"]');
            const searchForm = searchInput ? searchInput.closest('form') : null;
            let searchTimeout;

            if (searchInput && searchForm) {
                searchInput.addEventListener('input', function() {
                    clearTimeout(searchTimeout);
                    const query = this.value.trim();
                    
                    // Only search if 2+ chars or empty (to clear)
                    if (query.length >= 2 || query.length === 0) {
                        searchTimeout = setTimeout(() => {
                            searchForm.submit();
                        }, 700); // 700ms debounce
                    }
                });

                // Focus search input and move cursor to end if there's a query
                if (searchInput.value.length > 0) {
                    searchInput.focus();
                    searchInput.setSelectionRange(searchInput.value.length, searchInput.value.length);
                }
            }
        });
    </script>
    @endpush
</x-app-layout>

