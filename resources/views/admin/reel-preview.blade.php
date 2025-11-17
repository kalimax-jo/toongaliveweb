<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Reel Preview - Toonga Admin</title>
    @include('partials.vite', ['assets' => ['resources/css/app.css','resources/js/app.js']])
    @php
        $reelData = [
            'id' => $reel->id,
            'title' => $reel->title,
            'video_url' => $reel->video_url,
            'video_type' => $reel->video_type,
            'status' => $reel->status ?? 'pending',
            'product' => $reel->product ?? null
        ];
    @endphp
    <script>
        window.reelData = @json($reelData);
    </script>
</head>
<body>
    @php
        $mode = request()->routeIs('sales.*') ? 'sales' : 'admin';
    @endphp
    <div id="app">
        <admin-reel-preview mode="{{ $mode }}"></admin-reel-preview>
    </div>
</body>
</html>
