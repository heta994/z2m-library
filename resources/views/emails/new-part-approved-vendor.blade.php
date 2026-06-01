<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New part added – add your details</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; line-height: 1.65; color: #334155; margin: 0; padding: 0; background-color: #f8fafc; }
        .wrapper { max-width: 560px; margin: 0 auto; padding: 32px 20px; }
        .card { background: #ffffff; border-radius: 16px; box-shadow: 0 4px 24px rgba(11, 43, 74, 0.08); overflow: hidden; border: 1px solid #e2e8f0; }
        .header { background: #0B2B4A; color: #ffffff; padding: 32px 28px; text-align: center; }
        .header .brand { font-size: 1.25rem; font-weight: 800; letter-spacing: -0.02em; margin: 0 0 4px; }
        .header .tagline { font-size: 0.7rem; opacity: 0.85; letter-spacing: 0.08em; text-transform: lowercase; margin: 0; }
        .header .accent { height: 4px; background: #10B981; margin: 16px auto 0; width: 48px; border-radius: 2px; }
        .header .title { margin: 16px 0 0; font-size: 1rem; font-weight: 600; }
        .body { padding: 32px 28px; }
        .body p { margin: 0 0 18px; font-size: 15px; }
        .greeting { font-size: 1.125rem; color: #0F172A; margin-bottom: 20px !important; }
        .info-box { background: #EFF6FF; border-left: 4px solid #0B2B4A; border-radius: 0 10px 10px 0; padding: 18px 20px; margin: 20px 0; }
        .info-box .label { font-size: 11px; text-transform: uppercase; letter-spacing: 0.06em; color: #64748B; margin-bottom: 4px; }
        .info-box .value { font-size: 15px; font-weight: 600; color: #0F172A; }
        .btn { display: inline-block; margin: 20px 0 0; padding: 12px 24px; background: #0B2B4A; color: #ffffff !important; text-decoration: none; font-weight: 600; font-size: 14px; border-radius: 10px; }
        .btn:hover { background: #0a2340; }
        .divider { height: 1px; background: #e2e8f0; margin: 24px 0; }
        .signature strong { color: #0B2B4A; font-size: 0.9375rem; }
        .footer { padding: 20px 28px; font-size: 11px; color: #94a3b8; text-align: center; border-top: 1px solid #f1f5f9; background: #fafbfc; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="card">
            <div class="header">
                <h1 class="brand" style="margin: 0 0 4px; font-size: 1.25rem; font-weight: 800; letter-spacing: -0.02em; color: #ffffff;">Zero2Maker</h1>
                <p class="tagline" style="color: rgba(255,255,255,0.9);">design · make · learn</p>
                <div class="accent"></div>
                <p class="title">New part added to the library</p>
            </div>
            <div class="body">
                <p class="greeting">Hello,</p>
                <p>A new part has been approved and published in the Z2M PartNumber library.</p>
                <div class="info-box">
                    <div class="label">Part number</div>
                    <div class="value">{{ $part->part_number }}</div>
                    <div class="label" style="margin-top: 10px;">Name</div>
                    <div class="value">{{ $part->name }}</div>
                </div>
                <p>If you stock or sell this part, you can add your details (your SKU and product link) so customers can find you.</p>
                <a href="{{ $addDetailsUrl }}" class="btn">Add your listing</a>
                <div class="divider"></div>
                <p>Best regards,<br><strong>Z2M PartNumber Team</strong></p>
            </div>
            <div class="footer">
                This is an automated notification from Z2M PartNumber.
            </div>
        </div>
    </div>
</body>
</html>
