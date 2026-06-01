<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Worst-case typography — {{ $template['name'] }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/sticker2/print.css') }}?v=8">
    @php $typo = \App\Support\Sticker2\AveryTemplateManager::typographyPt($template); @endphp
    <style>
        body { font-family: Inter, Arial, sans-serif; background: #f1f5f9; margin: 0; padding: 24px; }
        h1 { font-size: 16px; color: #334155; margin: 0 0 8px; }
        p { font-size: 13px; color: #64748b; margin: 0 0 20px; }
        .sample-wrap {
            width: {{ $template['label_width'] }}in;
            height: {{ $template['label_height'] }}in;
            margin: 0 auto;
            box-shadow: 0 4px 20px rgba(0,0,0,.12);
        }
        .avery-sheet {
            --col-qr: {{ \App\Support\Sticker2\AveryTemplateManager::labelColumnWidthIn($template, 'qr') }};
            --col-logo: {{ \App\Support\Sticker2\AveryTemplateManager::labelColumnWidthIn($template, 'logo') }};
            --qr-size: {{ \App\Support\Sticker2\AveryTemplateManager::qrDisplayInches($template) }};
            --logo-height: {{ \App\Support\Sticker2\AveryTemplateManager::logoDisplayInches($template) }};
            --fs-part: {{ $typo['part_number_pt'] }}pt;
            --fs-title: {{ $typo['title_pt'] }}pt;
            --fs-subtitle: {{ $typo['subtitle_pt'] }}pt;
            --fs-category: {{ $typo['category_pt'] }}pt;
            width: auto;
            height: auto;
            box-shadow: none;
            overflow: visible;
        }
        code { font-size: 11px; background: #e2e8f0; padding: 2px 6px; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>{{ $template['name'] }} — worst-case label</h1>
    <p>
        Title: <code>{{ $worst['title'] }}</code> ·
        Subtitle: <code>{{ Str::limit($worst['subtitle'], 48) }}</code>
    </p>
    <div class="sample-wrap">
        <div class="avery-sheet" data-layout="{{ $layoutKey }}">
            @include('sticker2.partials.cell', ['sticker' => $slots[0]['sticker'], 'template' => $template])
        </div>
    </div>
    <p style="margin-top:20px;text-align:center;">
        <a href="{{ route('sticker2.home') }}">← Avery templates</a>
    </p>
</body>
</html>
