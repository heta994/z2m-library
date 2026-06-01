<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Avery {{ $template['name'] }}</title>
<style>
    @page { size: 8.5in 11in; margin: 0; }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    html, body {
        width: 612pt;
        height: 792pt;
        margin: 0;
        padding: 0;
        font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
        background: #fff;
    }
    .pdf-sheet {
        position: relative;
        width: 612pt;
        height: 792pt;
        page-break-after: always;
        page-break-inside: avoid;
        overflow: visible;
    }
    .pdf-sheet:last-child { page-break-after: avoid; }
    .pdf-label-frame {
        position: absolute;
        overflow: hidden;
        background: #fff;
        border: 1px dashed #9ca3af;
        box-sizing: border-box;
    }
    .pdf-label-frame--empty {
        background: #fafafa;
    }
    .pdf-label-table {
        border-collapse: collapse;
        table-layout: fixed;
    }
    .pdf-label-table td {
        vertical-align: middle;
        padding: 0;
        overflow: hidden;
    }
</style>
</head>
<body>

@foreach($sheets as $sheet)
<div class="pdf-sheet">
    @foreach($sheet['slots'] as $slot)
        @php
            $slotStyle = \App\Support\Sticker2\AveryTemplateManager::labelStylePdf($template, $slot['col'], $slot['row']);
            $dims = \App\Support\Sticker2\AveryTemplateManager::pdfLabelDimensions($template);
        @endphp
        <div class="pdf-label-frame{{ ($slot['sticker'] ?? null) ? '' : ' pdf-label-frame--empty' }}"
             style="{{ $slotStyle }}border:1px dashed #9ca3af;box-sizing:border-box;">
            @if($slot['sticker'] ?? null)
                @include('sticker2.partials.pdf-label', [
                    'sticker'  => $slot['sticker'],
                    'template' => $template,
                    'dims'     => $dims,
                ])
            @endif
        </div>
    @endforeach
</div>
@endforeach

</body>
</html>
