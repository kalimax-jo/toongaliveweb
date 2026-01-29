<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
      body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #1f2937; }
      h1 { font-size: 18px; margin: 0 0 4px 0; }
      h2 { font-size: 14px; margin: 16px 0 8px 0; }
      .muted { color: #6b7280; font-size: 11px; }
      .summary { margin-top: 8px; padding: 8px 10px; border: 1px solid #e5e7eb; background: #f9fafb; }
      .summary span { display: inline-block; margin-right: 14px; }
      table { width: 100%; border-collapse: collapse; margin-top: 8px; }
      th, td { border: 1px solid #e5e7eb; padding: 6px 8px; text-align: left; vertical-align: top; }
      th { background: #f3f4f6; font-size: 11px; text-transform: uppercase; letter-spacing: 0.04em; }
      .right { text-align: right; }
    </style>
  </head>
  <body>
    <h1>{{ $title }}</h1>
    <div class="muted">
      Generated: {{ $generatedAt }}<br>
      Period: {{ $range['start'] ?? 'All time' }} @if(!empty($range['end'])) to {{ $range['end'] }} @endif
    </div>

    <div class="summary">
      <span>Total deliveries: <strong>{{ $summary['deliveries'] ?? 0 }}</strong></span>
      <span>Total pay: <strong>{{ number_format($summary['pay_total'] ?? 0, 0) }} RWF</strong></span>
      <span>Total bonus: <strong>{{ number_format($summary['bonus_total'] ?? 0, 0) }} RWF</strong></span>
      <span>Total earned: <strong>{{ number_format($summary['total_earned'] ?? 0, 0) }} RWF</strong></span>
    </div>

    <h2>Driver totals</h2>
    <table>
      <thead>
        <tr>
          <th>Driver</th>
          <th>Deliveries</th>
          <th class="right">Delivery pay</th>
          <th class="right">Bonus</th>
          <th class="right">Total earned</th>
        </tr>
      </thead>
      <tbody>
        @forelse($drivers as $row)
          <tr>
            <td>{{ $row['driver']['name'] ?? 'Unknown' }}</td>
            <td>{{ $row['deliveries'] ?? 0 }}</td>
            <td class="right">{{ number_format($row['pay_total'] ?? 0, 0) }} RWF</td>
            <td class="right">{{ number_format($row['bonus_total'] ?? 0, 0) }} RWF</td>
            <td class="right">{{ number_format($row['total_earned'] ?? 0, 0) }} RWF</td>
          </tr>
        @empty
          <tr>
            <td colspan="5">No driver totals available.</td>
          </tr>
        @endforelse
      </tbody>
    </table>

    <h2>Delivered orders</h2>
    <table>
      <thead>
        <tr>
          <th>Order</th>
          <th>Delivered at</th>
          <th>Destination</th>
          <th>Driver</th>
          <th class="right">Delivery pay</th>
          <th class="right">Bonus</th>
          <th class="right">Total earned</th>
        </tr>
      </thead>
      <tbody>
        @forelse($deliveries as $delivery)
          <tr>
            <td>{{ $delivery['order_number'] ?? $delivery['id'] }}</td>
            <td>{{ $delivery['delivered_at'] }}</td>
            <td>{{ $delivery['destination'] ?? '' }}</td>
            <td>{{ $delivery['driver']['name'] ?? 'Unknown' }}</td>
            <td class="right">{{ number_format($delivery['delivery_pay_final'] ?? 0, 0) }} RWF</td>
            <td class="right">{{ number_format($delivery['delivery_bonus_final'] ?? 0, 0) }} RWF</td>
            <td class="right">{{ number_format(($delivery['delivery_pay_final'] ?? 0) + ($delivery['delivery_bonus_final'] ?? 0), 0) }} RWF</td>
          </tr>
        @empty
          <tr>
            <td colspan="7">No deliveries for this period.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </body>
</html>
