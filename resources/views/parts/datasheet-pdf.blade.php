<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>{{ $part->part_number }} - Datasheet</title>
    <style>
        @page {
            margin: 0.5in;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            line-height: 1.5;
            color: #0A1A25;
            margin: 0;
            padding: 0;
        }
        .header {
            border-bottom: 2px solid #0B2B4A;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .part-number {
            font-size: 24px;
            font-weight: bold;
            color: #1A2CA3;
            margin: 0;
        }
        .part-name {
            font-size: 16px;
            font-weight: bold;
            color: #334155;
            margin: 5px 0 0 0;
        }
        .card {
            border: 1px solid #E5E9F0;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .section-title {
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            color: #0B2B4A;
            border-bottom: 1px solid #E5E9F0;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
        .metadata-grid {
            width: 100%;
            margin-bottom: 15px;
        }
        .metadata-label {
            font-weight: bold;
            color: #64748B;
            width: 30%;
        }
        .metadata-value {
            color: #0F172A;
            font-weight: 500;
        }
        .image-gallery {
            width: 100%;
            margin-bottom: 20px;
        }
        .main-image {
            max-width: 250px;
            max-height: 250px;
            display: block;
            margin: 0 auto;
            border: 1px solid #eee;
            padding: 5px;
        }
        .thumb-grid {
            margin-top: 10px;
            text-align: center;
        }
        .thumb {
            width: 60px;
            height: 60px;
            margin: 5px;
            border: 1px solid #eee;
            object-fit: contain;
        }
        .spec-table {
            width: 100%;
            border-collapse: collapse;
        }
        .spec-table td {
            padding: 8px;
            border-bottom: 1px solid #F1F5F9;
        }
        .spec-label {
            font-weight: bold;
            color: #64748B;
            width: 35%;
        }
        .description-box {
            background: #F8FAFC;
            padding: 12px;
            border-radius: 4px;
            text-align: justify;
        }
        .footer {
            position: fixed;
            bottom: -0.2in;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8px;
            color: #94A3B8;
            border-top: 1px solid #E2E8F0;
            padding-top: 5px;
        }
        .mfr-badge {
            display: inline-block;
            background: #F1F5F9;
            padding: 2px 8px;
            border-radius: 99px;
            font-size: 10px;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <table style="width: 100%;">
            <tr>
                <td>
                    <h1 class="part-number">{{ $part->part_number }}</h1>
                    <p class="part-name">{{ $part->name }}</p>
                </td>
                <td style="text-align: right; vertical-align: top;">
                    <div style="font-size: 14px; font-weight: bold; color: #0B2B4A;">EDUCATIONAL DATASHEET</div>
                    <div style="font-size: 9px; color: #64748B;">Generated: {{ date('M d, Y') }}</div>
                </td>
            </tr>
        </table>
    </div>

    <table style="width: 100%; table-layout: fixed;">
        <tr>
            <td style="vertical-align: top; width: 40%; padding-right: 20px;">
                <div class="card" style="text-align: center;">
                    @if($part->resolveImageUrl())
                        <img src="{{ $part->resolveImageUrl() }}" class="main-image" alt="Primary Image">
                    @else
                        <div style="padding: 50px; color: #cbd5e1; border: 2px dashed #e2e8f0;">No Primary Image</div>
                    @endif
                </div>

                @if($part->partImages->count() > 1)
                <div class="section-title">Gallery</div>
                <div class="thumb-grid">
                    @foreach($part->partImages as $img)
                        @if($img->image_url)
                            <img src="{{ $img->image_url }}" class="thumb">
                        @endif
                    @endforeach
                </div>
                @endif
            </td>
            <td style="vertical-align: top; width: 60%;">
                <div class="section-title">Classification</div>
                <table class="metadata-grid">
                    <tr>
                        <td class="metadata-label">Category</td>
                        <td class="metadata-value">{{ $part->category?->display_name ?? '—' }}</td>
                    </tr>
                    @if($part->subcategory)
                    <tr>
                        <td class="metadata-label">Subcategory</td>
                        <td class="metadata-value">{{ $part->subcategory->name }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td class="metadata-label">Tags</td>
                        <td class="metadata-value">{{ $part->tags->pluck('name')->join(' • ') ?: '—' }}</td>
                    </tr>
                    @if($part->serial_id)
                    <tr>
                        <td class="metadata-label">Z2M Serial</td>
                        <td class="metadata-value">{{ $part->serial_id }}</td>
                    </tr>
                    @endif
                </table>

                <div class="section-title">Manufacturers</div>
                @if($part->partManufacturers->count() > 0)
                    @foreach($part->partManufacturers as $mfr)
                        <div style="margin-bottom: 8px;">
                            <span style="font-weight: bold;">{{ $mfr->manufacturer_name }}</span>
                            @if($mfr->manufacturer_part_number)
                                <br><span style="color: #64748B;">Part #: {{ $mfr->manufacturer_part_number }}</span>
                            @endif
                        </div>
                    @endforeach
                @elseif($part->manufacturer)
                    <div style="font-weight: bold;">{{ $part->manufacturer->name }}</div>
                @else
                    <div style="color: #64748B; font-style: italic;">No specific manufacturer identified.</div>
                @endif

                <div class="section-title" style="margin-top: 15px;">Description</div>
                <div class="description-box">
                    {!! $part->description ?? 'No description available for this part.' !!}
                </div>
            </td>
        </tr>
    </table>

    <div style="margin-top: 20px;">
        <div class="section-title">Technical Specifications</div>
        @php
            $specs = [];
            if ($part->specification) {
                $lines = explode("\n", $part->specification);
                foreach ($lines as $line) {
                    if (strpos($line, ':') !== false) {
                        list($key, $val) = explode(':', $line, 2);
                        $specs[trim($key)] = trim($val);
                    }
                }
            }
        @endphp

        @if(!empty($specs))
            <table class="spec-table">
                @foreach($specs as $key => $val)
                    <tr>
                        <td class="spec-label">{{ $key }}</td>
                        <td class="spec-value">{{ $val }}</td>
                    </tr>
                @endforeach
            </table>
        @else
            <p style="color: #64748B; font-style: italic;">Detailed specifications not provided.</p>
        @endif
    </div>

    @if($part->application_note)
    <div style="margin-top: 20px; page-break-inside: avoid;">
        <div class="section-title">Application Note</div>
        <div class="description-box" style="background: #F0F9FF;">
            {!! $part->application_note !!}
        </div>
    </div>
    @endif

    <div style="margin-top: 20px;">
        <div class="section-title">Resources & Links</div>
        <table style="width: 100%;">
            <tr>
                <td style="width: 50%; vertical-align: top;">
                    <p style="font-weight: bold; margin-bottom: 5px;">Datasheets:</p>
                    <ul style="padding-left: 20px; margin: 0;">
                        @forelse($part->partDatasheets as $ds)
                            @if($ds->url) <li>{{ $ds->source_name ?: 'Datasheet' }}</li> @endif
                        @empty
                            <li style="color: #94A3B8;">No external datasheets linked</li>
                        @endforelse
                    </ul>
                </td>
                <td style="width: 50%; vertical-align: top;">
                    <p style="font-weight: bold; margin-bottom: 5px;">Other Resources:</p>
                    <ul style="padding-left: 20px; margin: 0;">
                        @forelse($part->partApplicationResources as $res)
                            @if($res->url) <li>{{ $res->title ?: 'Resource' }}</li> @endif
                        @empty
                            <li style="color: #94A3B8;">No external resources linked</li>
                        @endforelse
                    </ul>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Generated by Zero2Maker Partnumber Library &bull; {{ $part->getFullUrlAttribute() }} &bull; Page 1
    </div>
</body>
</html>
