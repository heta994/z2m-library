<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Stickers</title>
</head>
<body style="margin:0;padding:0;font-family:DejaVu Sans,Arial,sans-serif;background:#fff;">

{{--
    DPI: 96   →   1mm ≈ 3.78px
    Sticker  : 80mm × 40mm  = 302px × 151px
    QR cell  : ~33mm        = 125px  (RIGHT)
    Text cell: ~47mm        = 177px  (LEFT)
--}}

@php
    $flat = [];
    foreach ($stickers as $sticker) {
        for ($i = 0; $i < $sticker->quantity; $i++) {
            $flat[] = $sticker;
        }
    }
    $rows = array_chunk($flat, 2);
@endphp

<table cellspacing="0" cellpadding="0" border="0"
       style="width:100%;border-collapse:separate;border-spacing:0 8px;">

    @foreach($rows as $row)
    <tr>
        @foreach($row as $s)
        @php
            $p    = $s->part;
            $desc = $s->label
                ? $s->label
                : \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($p?->description ?? '')), 100);
            
            // Further truncate for PDF to ensure it fits in the fixed height
            $desc = \Illuminate\Support\Str::limit($desc, 140);
        @endphp
        <td style="width:302px;height:151px;vertical-align:top;padding-right:15px;padding-bottom:15px;">
            <!-- Outer rounded box (DomPDF supports border-radius on divs) -->
            <div style="width:302px;height:151px;border:1.5px solid #222222;border-radius:11px;overflow:hidden;background:#ffffff;box-sizing:border-box;">
                <table cellspacing="0" cellpadding="0" border="0" style="width:100%;height:100%;">
                    <tr>
                        {{-- Text LEFT --}}
                        <td style="height:151px;vertical-align:middle;padding:10px 8px 10px 12px;overflow:hidden;">
                            <div style="height:130px;overflow:hidden;">
                                <div style="font-size:9pt;font-weight:900;color:#111111;line-height:1.15;margin-bottom:3.5px;font-family:'Helvetica',Arial,sans-serif;letter-spacing:0.01em;">
                                    {{ $p?->part_number ?? '—' }}
                                </div>

                                <div style="font-size:6.5pt;font-weight:bold;color:#1a1a1a;line-height:1.35;margin-bottom:5px;font-family:'Helvetica',Arial,sans-serif;">
                                    {{ $p?->name ?? 'Unknown Part' }}
                                </div>

                                @if($desc)
                                <div style="font-size:5.5pt;font-weight:normal;color:#555555;line-height:1.45;font-family:'Helvetica',Arial,sans-serif;">
                                    {{ $desc }}
                                </div>
                                @endif

                                @if($p?->category?->name)
                                <div style="font-size:5pt;font-weight:bold;color:#999999;text-transform:uppercase;letter-spacing:0.07em;margin-top:5px;font-family:'Helvetica',Arial,sans-serif;">
                                    {{ $p->category->name }}
                                </div>
                                @endif
                            </div>
                        </td>

                        {{-- QR RIGHT --}}
                        <td style="width:121px;height:151px;text-align:center;vertical-align:middle;padding:8px 8px 8px 0;">
                            <div style="width:106px;height:106px;margin:0 auto;text-align:center;">
                                {{-- Use img tag for base64 SVG data, shifted down slightly to center vertically --}}
                                <img src="{{ $s->qr_html }}" style="width:91px;height:91px;margin-top:7.5px;">
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
        </td>
        @endforeach

        @if(count($row) === 1)
        <td style="width:302px;"></td>
        @endif
    </tr>
    @endforeach

</table>

</body>
</html>
