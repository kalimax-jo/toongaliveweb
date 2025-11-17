<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <style>
    @page {
      margin: 60px 40px 60px 40px;
    }
    body {
      font-family: 'DejaVu Sans', Arial, sans-serif;
      font-size: 12px;
      color: #1f2937;
    }
    header {
      position: fixed;
      top: -40px;
      left: 0;
      right: 0;
      text-align: left;
      border-bottom: 2px solid #4c1d95;
      padding-bottom: 10px;
      margin-bottom: 20px;
    }
    footer {
      position: fixed;
      bottom: -40px;
      left: 0;
      right: 0;
      border-top: 1px solid #e5e7eb;
      text-align: right;
      font-size: 10px;
      padding-top: 8px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    th, td {
      border: 1px solid #e5e7eb;
      padding: 8px;
      text-align: left;
    }
    th {
      background: #f3f4f6;
      font-weight: bold;
      text-transform: uppercase;
      font-size: 11px;
    }
    .title {
      font-size: 20px;
      font-weight: bold;
      color: #4c1d95;
    }
    .meta {
      font-size: 12px;
      color: #6b7280;
    }
  </style>
</head>
<body>
  <header>
    <div class="title">Toonga · {{ $title }}</div>
    <div class="meta">Generated on {{ $generatedAt->toDayDateTimeString() }}</div>
    @if(!empty($logo))
      <div style="position:absolute; top:-10px; right:0;">
        <img src="{{ $logo }}" alt="Toonga Logo" style="height:38px;" />
      </div>
    @endif
  </header>

  <footer>
    Toonga · {{ $generatedAt->toDateString() }}
  </footer>

  <main>
    <table>
      <thead>
        <tr>
          @foreach($headers as $header)
            <th>{{ ucfirst(str_replace('_', ' ', $header)) }}</th>
          @endforeach
        </tr>
      </thead>
      <tbody>
        @forelse($rows as $row)
          <tr>
            @foreach($headers as $header)
              <td>{{ $row[$header] ?? '' }}</td>
            @endforeach
          </tr>
        @empty
          <tr>
            <td colspan="{{ count($headers) }}">No data available for this report.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </main>
</body>
</html>
