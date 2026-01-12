<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $order->order_number ?? $order->id }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #222; }
        .header { display: table; width: 100%; margin-bottom: 16px; }
        .header .cell { display: table-cell; vertical-align: middle; }
        .logo { width: 120px; }
        .title { text-align: right; font-size: 20px; font-weight: bold; }
        .meta { margin-top: 8px; font-size: 11px; color: #555; }
        .section { margin: 16px 0; }
        .section h3 { margin: 0 0 6px; font-size: 13px; border-bottom: 1px solid #ddd; padding-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 6px 8px; }
        th { background: #f5f5f5; text-align: left; font-size: 11px; }
        .text-right { text-align: right; }
        .muted { color: #666; }
        .totals td { border: none; padding: 3px 0; }
        .totals .label { text-align: right; padding-right: 8px; }
        .badge { display: inline-block; padding: 2px 6px; border-radius: 10px; border: 1px solid #ccc; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="cell">
            @if(!empty($logoData))
                <img src="{{ $logoData }}" alt="Logo" class="logo">
            @else
                <div class="muted">Toonga</div>
            @endif
        </div>
        <div class="cell title">Invoice</div>
    </div>

    <div class="meta">
        <div><strong>Invoice #:</strong> {{ $order->order_number ?? $order->id }}</div>
        <div><strong>Date:</strong> {{ optional($order->created_at)->format('M j, Y H:i') }}</div>
        <div><strong>Order Status:</strong> <span class="badge">{{ strtoupper($order->status ?? 'pending') }}</span></div>
        <div><strong>Payment Status:</strong> <span class="badge">{{ strtoupper($order->payment_status ?? 'pending') }}</span></div>
        @if(!empty($order->payment_method))
            <div><strong>Payment Method:</strong> {{ strtoupper($order->payment_method) }}</div>
        @endif
        @if(!empty($order->payment_reference))
            <div><strong>Payment Reference:</strong> {{ $order->payment_reference }}</div>
        @endif
    </div>

    <div class="section">
        <h3>Customer</h3>
        <div><strong>Name:</strong> {{ $order->user->name ?? data_get($order, 'billing_address.name', 'N/A') }}</div>
        <div><strong>Email:</strong> {{ $order->user->email ?? data_get($order, 'billing_address.email', 'N/A') }}</div>
        <div><strong>Phone:</strong> {{ $order->user->phone ?? data_get($order, 'billing_address.phone', 'N/A') }}</div>
    </div>

    <div class="section">
        <h3>Vendor</h3>
        <div><strong>Business:</strong> {{ $order->vendor->business_name ?? 'N/A' }}</div>
        <div><strong>Email:</strong> {{ $order->vendor->email ?? 'N/A' }}</div>
        <div><strong>Phone:</strong> {{ $order->vendor->phone ?? 'N/A' }}</div>
    </div>

    <div class="section">
        <h3>Addresses</h3>
        <table>
            <thead>
                <tr>
                    <th>Billing Address</th>
                    <th>Shipping Address</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        @if(is_array($order->billing_address))
                            {{ implode(', ', array_filter($order->billing_address)) }}
                        @else
                            {{ $order->billing_address ?? 'N/A' }}
                        @endif
                    </td>
                    <td>
                        @if(is_array($order->shipping_address))
                            {{ implode(', ', array_filter($order->shipping_address)) }}
                        @else
                            {{ $order->shipping_address ?? 'N/A' }}
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="section">
        <h3>Items</h3>
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Product Status</th>
                    <th class="text-right">Qty</th>
                    <th class="text-right">Unit Price</th>
                    <th class="text-right">Line Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->orderItems as $item)
                    @php
                        $productStatus = $item->product->status ?? $item->product->product_status ?? null;
                    @endphp
                    <tr>
                        <td>{{ $item->product_name ?? $item->product->name ?? 'N/A' }}</td>
                        <td>{{ $item->product_sku ?? 'N/A' }}</td>
                        <td>{{ $productStatus ? strtoupper($productStatus) : 'N/A' }}</td>
                        <td class="text-right">{{ $item->quantity }}</td>
                        <td class="text-right">{{ $currencyCode }} {{ number_format((float) $item->price, 2) }}</td>
                        <td class="text-right">{{ $currencyCode }} {{ number_format((float) $item->total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <h3>Totals</h3>
        <table class="totals">
            <tr>
                <td class="label">Subtotal:</td>
                <td class="text-right">{{ $currencyCode }} {{ number_format((float) $order->subtotal, 2) }}</td>
            </tr>
            <tr>
                <td class="label"><strong>Total:</strong></td>
                <td class="text-right"><strong>{{ $currencyCode }} {{ number_format((float) $order->total_amount, 2) }}</strong></td>
            </tr>
            <tr>
                <td class="label">Reward Type:</td>
                <td class="text-right">{{ strtoupper($order->reward_type ?? 'none') }}</td>
            </tr>
            <tr>
                <td class="label">Reward Amount:</td>
                <td class="text-right">{{ number_format((float) ($order->reward_amount ?? 0), 2) }}</td>
            </tr>
            <tr>
                <td class="label">Cashback:</td>
                <td class="text-right">{{ $currencyCode }} {{ number_format((float) ($order->cashback_amount ?? 0), 2) }}</td>
            </tr>
        </table>
    </div>
</body>
</html>
