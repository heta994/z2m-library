@props(['name', 'label' => null, 'multiple' => false, 'accept' => null])

<div class="space-y-2">
    @if ($label)
        <p class="text-sm font-medium text-[#0A1A25]">{{ $label }}</p>
    @endif
    <label for="{{ $name }}"
           class="flex cursor-pointer flex-col items-center justify-center rounded-[14px] border-2 border-dashed border-[#E5E9F0] bg-white/60 px-6 py-8 text-center transition hover:border-[#1A73E8] hover:bg-[#EAF3FF]/50">
        <svg class="h-10 w-10 text-[#1A73E8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                  d="M3 15l6-6 4 4 8-8"/>
        </svg>
        <p class="mt-3 text-sm font-semibold text-[#0B2B4A]">Drag & drop or click to upload</p>
        <p class="text-xs text-[#4E5A66]">PNG, JPG, PDF up to 10MB</p>
        <input type="file"
               name="{{ $name }}{{ $multiple ? '[]' : '' }}"
               id="{{ $name }}"
               @if($multiple) multiple @endif
               @if($accept) accept="{{ $accept }}" @endif
               class="hidden">
    </label>
    @error($name)
        <p class="text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>


