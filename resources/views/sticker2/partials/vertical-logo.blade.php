@php
    $logoHtml = \App\Support\Sticker2\AveryTemplateManager::labelLogoVerticalImg(
        forPdf: false,
        template: $template
    );
@endphp
@if($logoHtml !== '')
    <div class="sticker-logo-wrap" aria-hidden="true">
        {!! $logoHtml !!}
    </div>
@endif
