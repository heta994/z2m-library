<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Parts Export - {{ date('Y-m-d') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: 20px;
            color: #333;
        }
        h1 {
            font-size: 18px;
            margin-bottom: 10px;
            color: #0A1A25;
        }
        .meta {
            font-size: 9px;
            color: #666;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background-color: #0B2B4A;
            color: white;
            padding: 8px;
            text-align: left;
            font-size: 9px;
            font-weight: bold;
        }
        td {
            padding: 6px;
            border-bottom: 1px solid #E5E9F0;
            font-size: 8px;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <h1>Parts Export</h1>
    <div class="meta">
        <p>Generated: {{ date('Y-m-d H:i:s') }}</p>
        <p>Total Parts: {{ $parts->count() }}</p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th style="width: 50px;">Image</th>
                <th>Part Number</th>
                <th>Name</th>
                <th>Category</th>
                <th>Manufacturer</th>
                <th>Description</th>
                <th>Specification</th>
                <th>Tags</th>
            </tr>
        </thead>
        <tbody>
            @foreach($parts as $index => $part)
                @if($index > 0 && $index % 25 == 0)
                    <tr class="page-break"></tr>
                @endif
                <tr>
                    <td style="text-align: center;">
                        @php
                            $pdfImg = $part->resolvePdfExportImageDataUri();
                        @endphp
                        @if($pdfImg)
                            <img src="{{ $pdfImg }}" width="35" height="35" style="object-fit: contain; background: white; border: 1px solid #eee;">
                        @else
                            <span style="color: #ccc; font-size: 7px;">No Image</span>
                        @endif
                    </td>
                    <td style="font-weight: bold;">{{ $part->part_number }}</td>
                    <td>{{ $part->name }}</td>
                    <td>{{ $part->category?->display_name ?? 'N/A' }}</td>
                    <td>
                        @php
                            $displayMfr = 'N/A';
                            if ($part->partManufacturers->count() > 0) {
                                $displayMfr = $part->partManufacturers->pluck('manufacturer_name')->join(', ');
                            } elseif ($part->manufacturer) {
                                $displayMfr = $part->manufacturer->name;
                            }
                        @endphp
                        {{ $displayMfr }}
                    </td>
                    <td>{{ strip_tags($part->description ?? '') }}</td>
                    <td>{{ strip_tags($part->specification ?? '') }}</td>
                    <td>{{ $part->tags->pluck('name')->join(' • ') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>


