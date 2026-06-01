@props(['title', 'subtitle' => null])

<div class="mb-8 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
    <div>
        <h1 class="text-3xl font-semibold text-[#0A1A25]">{{ $title }}</h1>
        @if($subtitle)
            <p class="mt-1 text-sm text-[#4E5A66]">{{ $subtitle }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="flex flex-wrap items-center gap-3">
            {{ $actions }}
        </div>
    @endisset
</div>


