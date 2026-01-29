<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
      body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #1f2937; }
      h1 { font-size: 18px; margin: 0 0 4px 0; }
      .muted { color: #6b7280; font-size: 11px; }
      .summary { margin-top: 8px; padding: 8px 10px; border: 1px solid #e5e7eb; background: #f9fafb; }
      .summary span { display: inline-block; margin-right: 14px; }
      table { width: 100%; border-collapse: collapse; margin-top: 12px; }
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
      <span>Items: <strong>{{ $summary['items_count'] ?? 0 }}</strong></span>
      <span>Total in: <strong>{{ $summary['total_in'] ?? 0 }}</strong></span>
      <span>Total out: <strong>{{ $summary['total_out'] ?? 0 }}</strong></span>
      <span>Remaining: <strong>{{ $summary['total_remaining'] ?? 0 }}</strong></span>
      <span>Value in: <strong>{{ number_format($summary['total_value_in'] ?? 0, 0) }} RWF</strong></span>
      <span>Value out: <strong>{{ number_format($summary['total_value_out'] ?? 0, 0) }} RWF</strong></span>
    </div>

    <table>
      <thead>
        <tr>
          <th>Item</th>
          <th>Category</th>
          <th class="right">Unit price</th>
          <th class="right">In qty</th>
          <th class="right">Out qty</th>
          <th class="right">Remaining</th>
          <th class="right">Value in</th>
          <th class="right">Value out</th>
        </tr>
      </thead>
      <tbody>
        @forelse($rows as $row)
          <tr>
            <td>{{ $row['item'] }}</td>
            <td>{{ $row['category'] }}</td>
            <td class="right">{{ number_format($row['unit_price'] ?? 0, 0) }} RWF</td>
            <td class="right">{{ $row['in_qty'] ?? 0 }}</td>
            <td class="right">{{ $row['out_qty'] ?? 0 }}</td>
            <td class="right">{{ $row['remaining_qty'] ?? 0 }}</td>
            <td class="right">{{ number_format($row['value_in'] ?? 0, 0) }} RWF</td>
            <td class="right">{{ number_format($row['value_out'] ?? 0, 0) }} RWF</td>
          </tr>
        @empty
          <tr>
            <td colspan="8">No stock movements found.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </body>
</html>
