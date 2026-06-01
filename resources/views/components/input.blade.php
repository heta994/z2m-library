@props(['label' => null, 'icon' => null, 'type' => 'text'])

<div {{ $attributes->only(['class'])->merge(['class' => 'space-y-2']) }}>
    @if($label)
        <label class="block text-sm font-medium text-gray-700">{{ $label }}</label>
    @endif
    <div class="relative">
        @if($icon)
            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-gray-400">
                {!! $icon !!}
            </span>
        @endif
        <input type="{{ $type }}"
               {{ $attributes->merge([
                   'class' => 'w-full rounded-lg border border-gray-200 bg-white text-sm text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 transition px-4 py-3'.($icon ? ' pl-11' : '')
               ])->except(['class']) }}>
    </div>
</div>


