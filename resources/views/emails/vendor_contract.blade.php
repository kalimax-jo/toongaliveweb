<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $appName ?? 'Toonga' }} — Partnership Contract</title>
    <style>
      .preheader{display:none!important;visibility:hidden;opacity:0;color:transparent;height:0;width:0;overflow:hidden;mso-hide:all}
      a{color:#2563eb;text-decoration:none}
      .btn{background:#2563eb;color:#ffffff!important;border-radius:6px;padding:12px 18px;display:inline-block}
      .muted{color:#6b7280;font-size:12px}
      /* mobile */
      @media only screen and (max-width:600px){
        .container{width:100%!important}
        .px{padding-left:16px!important;padding-right:16px!important}
      }
    </style>
  </head>
  <body style="margin:0;background:#f3f4f6;">
    <span class="preheader">Review and complete your {{ $appName ?? 'Toonga' }} partnership contract.</span>
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="background:#f3f4f6">
      <tr>
        <td align="center" style="padding:24px">
          <table role="presentation" class="container" cellpadding="0" cellspacing="0" border="0" width="600" style="background:#ffffff;border-radius:10px;overflow:hidden">
            <tr>
              <td style="background:#111827;padding:16px 24px" align="left">
                <table width="100%" role="presentation"><tr>
                  <td align="left" style="vertical-align:middle">
                    @if(!empty($logoUrl))
                      <a href="{{ $appUrl ?? url('/') }}" style="display:inline-block;vertical-align:middle">
                        <img src="{{ $logoUrl }}" alt="{{ $appName ?? 'Toonga' }}" style="height:28px;max-height:28px;width:auto;display:block;border:0;outline:none">
                      </a>
                    @else
                      <a href="{{ $appUrl ?? url('/') }}" style="color:#fff;font-weight:600;font-size:16px;letter-spacing:.3px;">
                        {{ $appName ?? 'Toonga' }}
                      </a>
                    @endif
                  </td>
                </tr></table>
              </td>
            </tr>
            <tr>
              <td class="px" style="padding:28px 32px">
                <h1 style="margin:0 0 8px;font-size:20px;color:#111827;">Welcome, {{ $vendor->contact_name ?? $vendor->business_name }}!</h1>
                <p style="margin:0 0 16px;color:#374151;line-height:1.6">
                  Your partnership contract is ready. Please review the terms, accept them, download the unsigned PDF, then upload your signed copy to submit for review.
                </p>

                <p style="margin:24px 0" align="center">
                  <a href="{{ $contractUrl }}" class="btn" target="_blank">Open Your Contract</a>
                </p>

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px">
                  <tr>
                    <td style="padding:16px 20px">
                      <p style="margin:0 0 6px;color:#374151"><strong>Business:</strong> {{ $vendor->business_name }}</p>
                      <p style="margin:0 0 6px;color:#374151"><strong>Contact:</strong> {{ $vendor->contact_name }} &lt;{{ $vendor->email }}&gt;</p>
                      <p style="margin:0;color:#374151"><strong>Contract Link:</strong> <a href="{{ $contractUrl }}" target="_blank">{{ $contractUrl }}</a></p>
                      @if($contract->expires_at)
                        <p style="margin:8px 0 0" class="muted">Link expires {{ $contract->expires_at->toDayDateTimeString() }}.</p>
                      @endif
                    </td>
                  </tr>
                </table>

                <p style="margin:24px 0 0;color:#374151;line-height:1.6">
                  Need help? Reply to this email or contact our team.
                </p>
                <p class="muted" style="margin:12px 0 0">If you didn’t request this, you can safely ignore this email.</p>
              </td>
            </tr>
            <tr>
              <td align="center" style="padding:16px;background:#ffffff;border-top:1px solid #e5e7eb">
                <p class="muted" style="margin:0">© {{ date('Y') }} {{ $appName ?? 'Toonga' }}. All rights reserved.</p>
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
  </body>
  </html>
