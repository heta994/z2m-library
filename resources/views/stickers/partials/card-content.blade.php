{{--
    Shared sticker card text content (same logic as /sticker print view).
    Pass $template with show_fields for Avery templates, or omit for all fields.
--}}
@php
    $p = $sticker->part;
    $desc = \App\Support\Sticker2\AveryTemplateManager::descriptionForSticker($sticker);
    $show = function (string $field) use ($template) {
        return empty($template)
            || \App\Support\Sticker2\AveryTemplateManager::showField($template, $field);
    };
@endphp
@if($show('part_number'))
    <div class="sticker-partnum">{{ $p?->part_number ?? '—' }}</div>
@endif
@if($show('name'))
    <div class="sticker-name">{{ $p?->name ?? 'Unknown Part' }}</div>
@endif
@if($show('description') && $desc)
    <div class="sticker-label">{{ $desc }}</div>
@endif
@if($show('category') && $p?->category?->name)
    <div class="sticker-category">{{ $p->category->name }}</div>
@endif
