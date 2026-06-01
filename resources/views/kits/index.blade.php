<x-app-layout title="Kits">
    <!-- Back Button for Admin -->
    @auth
        @if(auth()->user()->hasRole('admin'))
            <div class="mb-6">
                <a href="{{ route('admin.dashboard') }}"
                   class="inline-flex items-center gap-2 text-sm text-[#0B2B4A] hover:text-[#0a2340] font-medium transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to Admin Dashboard
                </a>
            </div>
        @endif
    @endauth

    <!-- Hero Section -->
    <div class="mb-12 bg-gradient-to-br from-[#0A1A25] to-[#0B2B4A] rounded-[2rem] p-8 sm:p-12 text-white shadow-xl relative overflow-hidden">
        <!-- Decorative subtle pattern -->
        <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(white 1px, transparent 1px); background-size: 24px 24px;"></div>
        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="flex-1 max-w-[700px]">
                <p class="text-xs uppercase tracking-widest text-blue-300 font-bold mb-4 font-mono">COMPONENT KITS</p>
                <h1 class="text-4xl sm:text-5xl font-bold mb-4 font-sans tracking-tight">Browse Kits</h1>
                <p class="text-blue-100/80 leading-relaxed text-lg max-w-xl">Curated sets of components assembled for specific applications.</p>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-4 mt-8">
            <form method="GET" action="{{ route('kits.public.index') }}" class="flex-1 relative z-20 max-w-xl">
                <div class="flex flex-col sm:flex-row gap-2 bg-white p-2 rounded-2xl sm:rounded-full shadow-[0_8px_30px_rgb(0,0,0,0.06)] border border-gray-100/80 backdrop-blur-xl">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" name="q" value="{{ request('q') }}" 
                               placeholder="Search kits..."
                               class="w-full pl-12 pr-4 py-3 bg-transparent border-none focus:ring-0 text-gray-800 placeholder-gray-400 text-sm font-medium">
                    </div>
                    
                    <div class="flex items-center gap-2 border-t sm:border-t-0 sm:border-l border-gray-100 pt-3 sm:pt-0 pl-0 sm:pl-3">
                        <button type="submit" class="px-8 py-3 w-full sm:w-auto bg-[#0B2B4A] text-white text-sm font-bold rounded-full hover:bg-blue-700 active:scale-95 transition-all shadow-md shadow-blue-900/20 whitespace-nowrap">
                            Search
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if($kits->isEmpty())
        <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-16 text-center">
            <svg class="w-14 h-14 text-[#D1D5DB] mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
            </svg>
            <p class="text-[#6B7280] font-medium">No kits available yet.</p>
            @auth @if(auth()->user()->hasRole('admin'))
                <a href="{{ route('admin.kits.create') }}"
                   class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 bg-[#0B2B4A] text-white text-sm font-bold rounded-xl hover:bg-[#0a2340] transition">
                    Create First Kit
                </a>
            @endif @endauth
        </div>
    @else
        <!-- Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @foreach($kits as $kit)
                <a href="{{ route('kits.public.show', $kit) }}"
                   class="bg-white rounded-[1.5rem] border border-gray-100 shadow-[0_4px_20px_rgb(0,0,0,0.03)] hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] hover:-translate-y-1 transition-all duration-300 overflow-hidden group">

                    <!-- Parts thumbnails preview -->
                    <div class="h-40 flex items-center justify-center overflow-hidden border-b border-gray-50 relative bg-gray-50">
                        @php 
                            // Only get parts with images for the preview collage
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

                    <!-- Info -->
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

        @if($kits->hasPages())
            <div class="mt-8">
                {{ $kits->links() }}
            </div>
        @endif
    @endif
</x-app-layout>
