<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Experience Invoice {{ $booking->booking_ref }}</title>
    <style>
        @page { margin: 22px 24px; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #1f2937; }
        .brand-dark { background: #0f2a1f; color: #fff; }
        .brand-accent { color: #0f2a1f; }
        .header { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .header td { vertical-align: middle; padding: 10px 12px; }
        .logo { width: 92px; }
        .title { text-align: right; font-size: 18px; font-weight: 700; letter-spacing: 0.5px; }
        .meta { margin-top: 8px; font-size: 10px; color: #374151; }
        .meta-row { display: table; width: 100%; }
        .meta-cell { display: table-cell; width: 50%; }
        .section { margin: 8px 0; }
        .section h3 { margin: 0 0 4px; font-size: 11px; text-transform: uppercase; letter-spacing: 0.6px; border-bottom: 1px solid #e5e7eb; padding-bottom: 3px; color: #0f2a1f; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #e5e7eb; padding: 4px 6px; }
        th { background: #f3f4f6; text-align: left; font-size: 10px; }
        .text-right { text-align: right; }
        .muted { color: #6b7280; }
        .totals td { border: none; padding: 2px 0; }
        .totals .label { text-align: right; padding-right: 8px; color: #4b5563; }
        .badge { display: inline-block; padding: 1px 6px; border-radius: 10px; border: 1px solid #d1d5db; font-size: 9px; background: #f9fafb; }
        .no-break { page-break-inside: avoid; }
        .two-col { display: table; width: 100%; table-layout: fixed; }
        .two-col .col { display: table-cell; vertical-align: top; padding-right: 10px; }
        .two-col .col:last-child { padding-right: 0; }
        .summary { background: #f9fafb; border: 1px solid #e5e7eb; padding: 8px 10px; }
        .footer { margin-top: 10px; border-top: 1px solid #e5e7eb; padding-top: 6px; font-size: 9px; color: #6b7280; }
    </style>
</head>
<body>
    @php
        $currencyCode = $booking->currency ?? 'RWF';
        $paymentStatus = $payment->status ?? ($booking->status === 'paid' ? 'paid' : $booking->status);
        $paymentMethod = $payment->provider ?? null;
    @endphp

    <table class="header brand-dark">
        <tr>
            <td>
                @if(!empty($logoData))
                    <img src="{{ $logoData }}" alt="Logo" class="logo">
                @else
                    <div class="muted">{{ $siteName ?? 'Toonga' }}</div>
                @endif
            </td>
            <td class="title">EXPERIENCE INVOICE</td>
        </tr>
    </table>

    <div class="meta summary no-break">
        <div class="meta-row">
            <div class="meta-cell">
                <div><strong>Invoice #:</strong> {{ $booking->booking_ref }}</div>
                <div><strong>Date:</strong> {{ optional($booking->created_at)->format('M j, Y H:i') }}</div>
            </div>
            <div class="meta-cell" style="text-align:right;">
                <div><strong>Booking Status:</strong> <span class="badge">{{ strtoupper($booking->status ?? 'pending') }}</span></div>
                <div><strong>Payment Status:</strong> <span class="badge">{{ strtoupper($paymentStatus ?? 'pending') }}</span></div>
                @if(!empty($paymentMethod))
                    <div><strong>Method:</strong> {{ strtoupper($paymentMethod) }}</div>
                @endif
            </div>
        </div>
        @if(!empty($payment?->provider_reference))
            <div style="margin-top:4px;"><strong>Payment Ref:</strong> {{ $payment->provider_reference }}</div>
        @endif
    </div>

    <div class="section no-break">
        <div class="two-col">
            <div class="col">
                <h3>Bill To</h3>
                <div><strong>Name:</strong> {{ $booking->user_name ?? 'N/A' }}</div>
                <div><strong>Email:</strong> {{ $booking->user_email ?? 'N/A' }}</div>
                <div><strong>Phone:</strong> {{ $booking->user_phone ?? 'N/A' }}</div>
            </div>
            <div class="col">
                <h3>Vendor</h3>
                <div><strong>Business:</strong> {{ $booking->vendor_name ?? 'N/A' }}</div>
                <div class="muted">Toonga Experience Partner</div>
            </div>
        </div>
        <div style="margin-top:6px;">
            <h3>Experience</h3>
            <div><strong>Title:</strong> {{ $booking->experience_title ?? 'N/A' }}</div>
            <div><strong>Mode:</strong> {{ strtoupper($booking->experience_booking_mode ?? 'slot') }}</div>
        </div>
    </div>

    <div class="section no-break">
        <h3>Slot & Table</h3>
        <table>
            <thead>
                <tr>
                    <th>Slot</th>
                    <th>Guests</th>
                    <th>Table</th>
                    <th>Venue</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $booking->slot_start_at }} → {{ $booking->slot_end_at }}</td>
                    <td>{{ $booking->guests_count }}</td>
                    <td>{{ $table ? $table->table_code . ' — ' . $table->table_name : 'N/A' }}</td>
                    <td>{{ $table->venue_name ?? 'N/A' }}</td>
                </tr>
            </tbody>
        </table>
        @if($table)
            <div class="muted" style="margin-top:6px;">Zone: {{ $table->zone ?? 'General' }} • Table Status: {{ strtoupper($table->status ?? 'paid') }}</div>
        @endif
    </div>

    <div class="section no-break">
        <h3>Charges</h3>
        <table>
            <thead>
                <tr>
                    <th style="width:52%;">Item Description</th>
                    <th class="text-right">Price</th>
                    <th class="text-right">Qty</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $booking->experience_title ?? 'Experience' }}</td>
                    <td class="text-right">{{ $currencyCode }} {{ number_format((float) ($booking->subtotal ?? 0), 2) }}</td>
                    <td class="text-right">1</td>
                    <td class="text-right">{{ $currencyCode }} {{ number_format((float) ($booking->subtotal ?? 0), 2) }}</td>
                </tr>
                @foreach($addons as $addon)
                    <tr>
                        <td>{{ $addon->addon_name }}</td>
                        <td class="text-right">{{ $currencyCode }} {{ number_format((float) $addon->unit_price, 2) }}</td>
                        <td class="text-right">{{ $addon->qty }}</td>
                        <td class="text-right">{{ $currencyCode }} {{ number_format((float) $addon->line_total, 2) }}</td>
                    </tr>
                @endforeach
                @if(!count($addons))
                    <tr>
                        <td colspan="4" class="muted">No add-ons.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <div class="section no-break">
        <div class="two-col">
            <div class="col">
                <h3>Payment Info</h3>
                <div><strong>Method:</strong> {{ strtoupper($paymentMethod ?? 'N/A') }}</div>
                <div><strong>Status:</strong> {{ strtoupper($paymentStatus ?? 'pending') }}</div>
                @if($ticket)
                    <div style="margin-top:6px;"><strong>Ticket:</strong> {{ strtoupper($ticket->status ?? 'valid') }}</div>
                    <div class="muted" style="margin-top:2px;">Token: {{ $ticket->qr_token }}</div>
                @endif
            </div>
            <div class="col">
                <h3>Totals</h3>
                <table class="totals">
                    <tr>
                        <td class="label">Subtotal:</td>
                        <td class="text-right">{{ $currencyCode }} {{ number_format((float) ($booking->subtotal ?? 0), 2) }}</td>
                    </tr>
                    <tr>
                        <td class="label">Add-ons:</td>
                        <td class="text-right">{{ $currencyCode }} {{ number_format((float) ($booking->addons_total ?? 0), 2) }}</td>
                    </tr>
                    <tr>
                        <td class="label">Fees:</td>
                        <td class="text-right">{{ $currencyCode }} {{ number_format((float) ($booking->fees_total ?? 0), 2) }}</td>
                    </tr>
                    <tr>
                        <td class="label"><strong>Total:</strong></td>
                        <td class="text-right"><strong>{{ $currencyCode }} {{ number_format((float) ($booking->total ?? 0), 2) }}</strong></td>
                    </tr>
                    <tr>
                        <td class="label">Commission:</td>
                        <td class="text-right">{{ $currencyCode }} {{ number_format((float) ($booking->commission_amount ?? 0), 2) }}</td>
                    </tr>
                    <tr>
                        <td class="label">Vendor Share:</td>
                        <td class="text-right">{{ $currencyCode }} {{ number_format((float) ($booking->vendor_amount ?? 0), 2) }}</td>
                    </tr>
                    <tr>
                        <td class="label">Toonga Net:</td>
                        <td class="text-right">{{ $currencyCode }} {{ number_format((float) ($booking->toonga_amount ?? 0), 2) }}</td>
                    </tr>
                    <tr>
                        <td class="label">Cashback:</td>
                        <td class="text-right">{{ $currencyCode }} {{ number_format((float) ($booking->cashback_amount ?? 0), 2) }}</td>
                    </tr>
                    <tr>
                        <td class="label">Miles:</td>
                        <td class="text-right">{{ number_format((float) ($booking->miles_earned ?? 0), 0) }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="footer">
        {{ $siteAddress ? $siteAddress . ' • ' : '' }}
        {{ $siteEmail ? $siteEmail . ' • ' : '' }}
        {{ $sitePhone ?? '' }}
    </div>
</body>
</html>
