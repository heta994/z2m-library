<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Z2M PartNumber</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; line-height: 1.65; color: #334155; margin: 0; padding: 0; background-color: #f8fafc; }
        .wrapper { max-width: 560px; margin: 0 auto; padding: 32px 20px; }
        .card { background: #ffffff; border-radius: 16px; box-shadow: 0 4px 24px rgba(11, 43, 74, 0.08); overflow: hidden; border: 1px solid #e2e8f0; }
        .header { background: #0B2B4A; color: #ffffff; padding: 32px 28px; text-align: center; }
        .header .brand { font-size: 1.5rem; font-weight: 800; letter-spacing: -0.02em; margin: 0 0 4px; }
        .header .tagline { font-size: 0.75rem; opacity: 0.85; letter-spacing: 0.08em; text-transform: lowercase; margin: 0; }
        .header .accent { height: 4px; background: #10B981; margin: 20px auto 0; width: 48px; border-radius: 2px; }
        .body { padding: 32px 28px; }
        .body p { margin: 0 0 18px; font-size: 15px; }
        .body p:last-of-type { margin-bottom: 0; }
        .greeting { font-size: 1.125rem; color: #0F172A; margin-bottom: 20px !important; }
        .highlight { color: #0B2B4A; font-weight: 700; }
        .role-badge { display: inline-block; background: linear-gradient(135deg, #0B2B4A 0%, #1e3a5f 100%); color: #fff; padding: 6px 14px; border-radius: 20px; font-size: 0.8125rem; font-weight: 600; margin: 6px 0; text-transform: capitalize; letter-spacing: 0.02em; }
        .divider { height: 1px; background: #e2e8f0; margin: 24px 0; }
        .signature { margin-top: 24px; }
        .signature strong { color: #0B2B4A; font-size: 0.9375rem; }
        .footer { padding: 20px 28px; font-size: 11px; color: #94a3b8; text-align: center; border-top: 1px solid #f1f5f9; background: #fafbfc; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="card">
            <div class="header">
                <h1 class="brand" style="margin: 0 0 4px; font-size: 1.5rem; font-weight: 800; letter-spacing: -0.02em; color: #ffffff;">Zero2Maker</h1>
                <p class="tagline" style="color: rgba(255,255,255,0.9);">design · make · learn</p>
                <div class="accent"></div>
                <p style="margin: 20px 0 0; font-size: 1rem; font-weight: 600;">Welcome</p>
            </div>
            <div class="body">
                <p class="greeting">Hello <span class="highlight">{{ $user->name }}</span>,</p>
                @if($requestedRole ?? null)
                    <p>Thank you for joining <strong>Z2M PartNumber</strong>. Your account is set up and you’ve requested access as a <span class="role-badge">{{ $requestedRole === 'vendor' ? 'Vendor' : 'Reviewer' }}</span>.</p>
                    <p>An admin will review your request shortly. You’ll receive an email when you’re approved. You can sign in anytime to explore the part library; once approved, you’ll be able to submit parts and connect with the community.</p>
                @else
                    <p>Thank you for joining <strong>Z2M PartNumber</strong>. Your account is set up.</p>
                    <p>You can sign in anytime to explore the part library, submit parts, and connect with the community. If you need help, we’re here for you.</p>
                @endif
                <div class="divider"></div>
                <p>We’re glad to have you on board.</p>
                <p class="signature">Best regards,<br><strong>Z2M PartNumber Team</strong></p>
            </div>
            <div class="footer">
                This is an automated message from Z2M PartNumber. Please do not reply directly to this email.
            </div>
        </div>
    </div>
</body>
</html>
