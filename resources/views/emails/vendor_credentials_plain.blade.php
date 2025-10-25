{{ $appName }} — Vendor Account Credentials

Hello {{ $vendor->contact_name ?? $vendor->business_name }},

Your vendor account has been approved.

@if(!empty($setupUrl))
Set your password:
{{ $setupUrl }}

Email: {{ $user->email }}
This link expires in 24 hours.
@else
Login URL: {{ $loginUrl }}
Email: {{ $user->email }}
Temporary Password: {{ $temporaryPassword }}
For security, please change your password after your first login.
@endif

— {{ $appName }} Team
