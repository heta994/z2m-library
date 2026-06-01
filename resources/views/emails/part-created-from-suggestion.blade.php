<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your suggested part is now in the library</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif; line-height: 1.65; color: #334155; margin: 0; padding: 0; background-color: #f8fafc; }
        .wrapper { max-width: 560px; margin: 0 auto; padding: 32px 20px; }
        .card { background: #fff; border-radius: 16px; box-shadow: 0 4px 24px rgba(11, 43, 74, 0.08); border: 1px solid #e2e8f0; }
        .header { background: #0B2B4A; color: #fff; padding: 32px 28px; text-align: center; }
        .body { padding: 32px 28px; }
        .info-box { background: #f0fdf4; border-left: 4px solid #10B981; border-radius: 0 10px 10px 0; padding: 18px 20px; margin: 20px 0; }
        .btn { display: inline-block; margin: 20px 0 0; padding: 12px 24px; background: #0B2B4A; color: #fff; text-decoration: none; font-weight: 600; font-size: 14px; border-radius: 10px; }
        .footer { padding: 20px 28px; font-size: 11px; color: #94a3b8; text-align: center; border-top: 1px solid #f1f5f9; background: #fafbfc; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="card">
            <div class="header">
                <h1 style="margin:0; font-size:1.25rem; font-weight:800;">Zero2Maker</h1>
                <p style="margin:16px 0 0; font-size:1rem; font-weight:600;">Your suggested part was created</p>
            </div>
            <div class="body">
                <p>Hello {{ $suggestion->from_name }},</p>
                <p>The part you suggested has been created and approved. It is now live in the Z2M PartNumber library.</p>
                <div class="info-box">
                    <div style="font-size:11px; text-transform:uppercase; color:#64748B;">Part number</div>
                    <div style="font-size:15px; font-weight:600;">{{ $part->part_number }}</div>
                    <div style="font-size:11px; text-transform:uppercase; color:#64748B; margin-top:10px;">Name</div>
                    <div style="font-size:15px; font-weight:600;">{{ $part->name }}</div>
                </div>
                <p>Thank you for contributing. <a href="{{ $part->full_url }}" class="btn">View part</a></p>
                <p>Best regards,<br><strong>Z2M PartNumber Team</strong></p>
            </div>
            <div class="footer">This is an automated notification from Z2M PartNumber.</div>
        </div>
    </div>
</body>
</html>
