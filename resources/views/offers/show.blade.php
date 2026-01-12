<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $offer->title }} | Toonga</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css" integrity="sha512-NhSC1YmyruXifcj/KFRWoC561YpQhZ+c5A0G4X1MGIhTQ3kJrN6GJbJt9e6zJ1M4Ml4XOk7Z8uS1cjn6dQm1tw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <style>
    body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #f6f7fb; color: #111; margin: 0; }
    .shell { max-width: 960px; margin: 24px auto; padding: 0 16px; }
    .card { background: #fff; border-radius: 14px; padding: 18px; box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08); }
    .muted { color: #6b7280; font-size: 14px; }
    .title { font-size: 24px; font-weight: 700; margin: 0 0 4px; }
    .vendor { display: inline-flex; align-items: center; gap: 8px; padding: 6px 12px; background: #eef2ff; color: #3730a3; border-radius: 999px; font-weight: 600; font-size: 13px; }
    .pill { display: inline-flex; align-items: center; gap: 6px; padding: 6px 10px; border-radius: 12px; font-size: 12px; font-weight: 600; }
    .pill-green { background: #ecfdf3; color: #166534; }
    .pill-amber { background: #fef3c7; color: #92400e; }
    .price { font-size: 22px; font-weight: 800; margin: 8px 0; }
    .grid { display: grid; gap: 14px; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); }
    .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 16px; border-radius: 12px; font-weight: 700; text-decoration: none; border: none; cursor: pointer; transition: transform 120ms ease, box-shadow 120ms ease; }
    .btn-primary { background: linear-gradient(90deg, #6d28d9, #a855f7); color: #fff; box-shadow: 0 12px 30px rgba(124, 58, 237, 0.35); }
    .btn-primary:hover { transform: translateY(-1px); }
    .list { list-style: disc; padding-left: 18px; margin: 8px 0 0; color: #374151; }
    .seat-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 10px; margin-top: 10px; }
    .seat { padding: 10px; border: 1px solid #e5e7eb; border-radius: 10px; background: #f8fafc; font-size: 13px; }
    .hero { margin-bottom: 18px; }
  </style>
</head>
<body>
  <div class="shell">
    <div class="hero">
      <div class="muted">Reel Offer</div>
      <h1 class="title">{{ $offer->title }}</h1>
      @if($vendorName)
        <div class="vendor">{{ $vendorName }}</div>
      @endif
    </div>

    <div class="card">
      <div class="grid">
        <div>
          <div class="muted">Type</div>
          <div class="pill {{ $offer->product_type === 'ticket' ? 'pill-amber' : 'pill-green' }}">
            {{ ucfirst($offer->product_type) }}
          </div>
        </div>
        <div>
          <div class="muted">Price</div>
          <div class="price">{{ strtoupper($offer->currency ?? 'RWF') }} {{ number_format($offer->price ?? 0, 0) }}</div>
        </div>
        <div>
          <div class="muted">Status</div>
          <div class="pill pill-green">{{ $offer->status ?? 'active' }}</div>
        </div>
      </div>

      <p class="muted" style="margin-top:12px;">{{ $offer->subtitle ?? $offer->description }}</p>

      @if($offer->product_type === 'product' && $offer->product)
        <hr style="border:none;border-top:1px solid #e5e7eb;margin:16px 0;">
        <h3 style="margin:0 0 6px;">Product</h3>
        <div class="muted">Name</div>
        <div style="font-weight:700;">{{ $offer->product->name }}</div>
        <div class="muted" style="margin-top:6px;">Category: {{ $offer->product->category->name ?? 'N/A' }}</div>
        <div style="margin-top:12px;">
          <a class="btn btn-primary" href="/products/{{ $offer->product->id }}">View product</a>
        </div>
      @elseif($offer->product_type === 'ticket' && $offer->ticket)
        <hr style="border:none;border-top:1px solid #e5e7eb;margin:16px 0;">
        <h3 style="margin:0 0 6px;">Ticket</h3>
        <div class="muted">Event</div>
        <div style="font-weight:700;">{{ $offer->ticket->ticket_name }}</div>
        <div class="muted" style="margin-top:6px;">
          {{ $offer->ticket->venue_name }} • {{ \Carbon\Carbon::parse($offer->ticket->event_date)->toFormattedDateString() ?? '' }}
        </div>
        <div style="margin-top:8px;" class="muted">
          Class: {{ ucfirst($offer->ticket->ticket_class ?? 'standard') }} • Mode: {{ $offer->ticket->seat_mode === 'seatmap' ? 'Seat map' : 'General admission' }}
        </div>
        <div style="margin-top:10px;">
          <ul class="list">
            @if(!empty($offer->ticket->perks))
              @foreach($offer->ticket->perks as $perk)
                <li>{{ $perk }}</li>
              @endforeach
            @endif
            @if($offer->ticket->table_zone)
              <li>Zone: {{ $offer->ticket->table_zone }}</li>
            @endif
          </ul>
        </div>
        @if($offer->ticket->seat_mode === 'seatmap')
          <div style="margin-top:12px;">
            <div class="muted">Seats</div>
            <div class="seat-list">
              @foreach($offer->ticket->seats as $seat)
                <div class="seat">
                  <div style="font-weight:700;">{{ $seat->seat_label }}</div>
                  <div class="muted">Zone: {{ $seat->zone ?? '—' }}</div>
                  <div class="muted">Status: {{ $seat->is_sold ? 'Sold' : ($seat->is_reserved ? 'Reserved' : 'Available') }}</div>
                </div>
              @endforeach
            </div>
          </div>
        @endif
        <div style="margin-top:16px;">
          <a class="btn btn-primary" href="/checkout?offer={{ $offer->id }}">Book ticket</a>
        </div>
      @endif
    </div>
  </div>
</body>
</html>
