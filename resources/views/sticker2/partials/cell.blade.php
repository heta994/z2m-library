<div class="avery-label">
    <div class="sticker-qr-wrap">
        <div class="sticker-qr-box">{!! $sticker->qr_html !!}</div>
    </div>
    <div class="sticker-info">
        @include('sticker2.partials.label-content', ['sticker' => $sticker, 'template' => $template])
    </div>
    @include('sticker2.partials.vertical-logo', ['template' => $template])
</div>
