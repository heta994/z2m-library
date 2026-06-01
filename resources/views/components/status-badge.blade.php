@props(['type' => 'draft'])

@php
    $map = [
        'published' => ['label' => 'Published', 'classes' => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200'],
        'pending' => ['label' => 'Pending', 'classes' => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200'],
        'draft' => ['label' => 'Draft', 'classes' => 'bg-slate-50 text-slate-600 ring-1 ring-inset ring-slate-200'],
    ];
    $config = $map[$type] ?? $map['draft'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {$config['classes']}"]) }}>
    {{ $config['label'] }}
</span>


