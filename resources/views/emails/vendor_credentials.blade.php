<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $appName }} — Vendor Account Credentials</title>
    <style>
      a{color:#2563eb;text-decoration:none}
      .btn{background:#2563eb;color:#ffffff!important;border-radius:6px;padding:12px 18px;display:inline-block}
      .muted{color:#6b7280;font-size:12px}
    </style>
  </head>
  <body style="margin:0;background:#f3f4f6;">
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="background:#f3f4f6">
      <tr>
        <td align="center" style="padding:24px">
          <table role="presentation" width="600" style="background:#ffffff;border-radius:10px;overflow:hidden">
            <tr>
              <td style="background:#111827;padding:16px 24px" align="left">
                @if(!empty($logoUrl))
                  <img src="{{ $logoUrl }}" alt="{{ $appName }}" style="height:28px;max-height:28px;width:auto;display:block;border:0;outline:none">
                @else
                  <span style="color:#fff;font-weight:600;font-size:16px;letter-spacing:.3px;">{{ $appName }}</span>
                @endif
              </td>
            </tr>
            <tr>
              <td style="padding:28px 32px">
                <h1 style="margin:0 0 8px;font-size:20px;color:#111827;">You're Approved! 🎉</h1>
                <p style="margin:0 0 16px;color:#374151;line-height:1.6">
                  Hello {{ $vendor->contact_name ?? $vendor->business_name }}, your vendor account has been approved. Use the credentials below to sign in and access your vendor portal.
                </p>

                @if(!empty($setupUrl))
                  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;margin:16px 0 20px">
                    <tr><td style="padding:16px 20px">
                      <p style="margin:0 0 6px;color:#374151"><strong>Email:</strong> {{ $user->email }}</p>
                      <p style="margin:0 0 6px;color:#374151">To finish setup, please create your password using the link below:</p>
                      <p style="margin:8px 0 0" align="center"><a href="{{ $setupUrl }}" class="btn" target="_blank">Set Your Password</a></p>
                      <p class="muted" style="margin:8px 0 0">This link expires in 24 hours for your security.</p>
                    </td></tr>
                  </table>
                @else
                  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;margin:16px 0 20px">
                    <tr><td style="padding:16px 20px">
                      <p style="margin:0 0 6px;color:#374151"><strong>Login URL:</strong> <a href="{{ $loginUrl }}" target="_blank">{{ $loginUrl }}</a></p>
                      <p style="margin:0 0 6px;color:#374151"><strong>Email:</strong> {{ $user->email }}</p>
                      <p style="margin:0;color:#374151"><strong>Temporary Password:</strong> {{ $temporaryPassword }}</p>
                      <p class="muted" style="margin:8px 0 0">For security, please change your password after logging in.</p>
                    </td></tr>
                  </table>
                @endif

                <p style="margin:0 0 16px;color:#374151;line-height:1.6">Next steps:</p>
                <ol style="margin:0 0 16px 18px;color:#374151;line-height:1.6">
                  @if(!empty($setupUrl))
                    <li>Open the password setup link</li>
                    <li>Create your password</li>
                    <li>Sign in and complete your profile</li>
                  @else
                    <li>Open the login link</li>
                    <li>Sign in with your email and temporary password</li>
                    <li>Update your password and profile details</li>
                  @endif
                </ol>

                <p style="margin:24px 0 0;color:#374151;line-height:1.6">Need help? Reply to this email and our team will assist.</p>
                <p class="muted" style="margin:12px 0 0">If you didn’t expect this message, you can ignore it.</p>
              </td>
            </tr>
            <tr>
              <td align="center" style="padding:16px;background:#ffffff;border-top:1px solid #e5e7eb">
                <p class="muted" style="margin:0">© {{ date('Y') }} {{ $appName }}. All rights reserved.</p>
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
  </body>
  </html>
