{{-- Avery label text block (QR left, text right layout) --}}
@php
    $texts = \App\Support\Sticker2\AveryTemplateManager::labelTextsForSticker($sticker, $template);
    $show = function (string $field) use ($template) {
        return \App\Support\Sticker2\AveryTemplateManager::showField($template, $field);
    };

    $len = function (?string $s): int {
        $s = (string) ($s ?? '');
        return function_exists('mb_strlen') ? mb_strlen($s) : strlen($s);
    };
    $fitFactor = function (int $n, float $max) {
        // Short titles grow aggressively to fill the vertical space left by single-line
        // names; long titles already wrap to 2–3 lines and stay at the base size.
        if ($n <= 10) return $max;
        if ($n <= 14) return min($max, 1.55);
        if ($n <= 18) return min($max, 1.35);
        if ($n <= 24) return min($max, 1.18);
        if ($n <= 30) return min($max, 1.08);
        return 1.0;
    };
    $fitTitle = $fitFactor($len($texts['title'] ?? ''), 1.75);
    $fitSubtitle = $fitFactor($len($texts['subtitle'] ?? ''), 1.35);
@endphp
@if($show('part_number'))
    <div class="sticker-partnum">{{ $texts['part_number'] }}</div>
@endif
@if($show('name'))
    <div class="sticker-name" style="--fit-title: {{ $fitTitle }};" title="{{ $sticker->part?->name }}">{{ $texts['title'] }}</div>
@endif
@if($show('description') && $texts['subtitle'] !== '')
    <div class="sticker-label" style="--fit-subtitle: {{ $fitSubtitle }};" title="{{ \App\Support\Sticker2\AveryTemplateManager::descriptionForSticker($sticker) }}">{{ $texts['subtitle'] }}</div>
@endif
@if($show('category') && $texts['category'])
    <div class="sticker-category">{{ $texts['category'] }}</div>
@endif
