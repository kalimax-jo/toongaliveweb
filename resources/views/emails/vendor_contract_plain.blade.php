{{ $appName ?? 'Toonga' }} — Partnership Contract

Hello {{ $vendor->contact_name ?? $vendor->business_name }},

Your partnership contract is ready. Please review the terms, accept them, download the unsigned PDF, then upload your signed copy to submit for review.

Open your contract:
{{ $contractUrl }}

Business: {{ $vendor->business_name }}
Contact: {{ $vendor->contact_name }} <{{ $vendor->email }}>
@if($contract->expires_at)
Expires: {{ $contract->expires_at->toDayDateTimeString() }}
@endif

If you didn’t request this, you can ignore this message.

— {{ $appName ?? 'Toonga' }} Team

