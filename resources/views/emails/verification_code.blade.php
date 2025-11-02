<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Your Verification Code</title>
</head>
<body style="font-family: ui-sans-serif, -apple-system, Segoe UI, Roboto, Helvetica, Arial; background:#0a0a0a; color:#e5e7eb; margin:0; padding:24px;">
  <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
    <tr>
      <td align="center">
        <table width="560" cellpadding="0" cellspacing="0" role="presentation" style="background:#111827;border:1px solid #1f2937;border-radius:16px; overflow:hidden;">
          <tr>
            <td style="padding:24px 24px 8px 24px;">
              <div style="color:#f59e0b; font-weight:800; letter-spacing:.04em;">TOONGA</div>
              <h1 style="margin:8px 0 0; font-size:20px; color:#f9fafb;">Email Verification</h1>
            </td>
          </tr>
          <tr>
            <td style="padding:8px 24px 0 24px; color:#d1d5db;">
              <p style="margin:0 0 12px;">@if(!empty($name)) Hi {{ $name }}, @else Hi there, @endif</p>
              <p style="margin:0 0 12px;">Use the code below to verify your email for Toonga.</p>
            </td>
          </tr>
          <tr>
            <td align="center" style="padding:8px 24px 16px 24px;">
              <div style="display:inline-block; font-size:28px; letter-spacing:6px; background:#f59e0b; color:#000; padding:12px 18px; border-radius:10px; font-weight:700;">
                {{ $code }}
              </div>
            </td>
          </tr>
          <tr>
            <td style="padding:0 24px 24px 24px; color:#9ca3af; font-size:14px;">
              This code expires in {{ $expiresMinutes }} minutes. If you did not request this, you can safely ignore this email.
            </td>
          </tr>
        </table>
        <p style="color:#6b7280; font-size:12px; margin-top:16px;">&copy; {{ date('Y') }} Toonga. All rights reserved.</p>
      </td>
    </tr>
  </table>
</body>
</html>

