<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Manage Reel Offer</title>
    @include('partials.vite', ['assets' => ['resources/css/app.css','resources/js/app.js']])
</head>
<body class="bg-gray-100">
    <div id="app">
        <nightlife-management mode="admin" :initial-reel-id="{{ $reelId }}"></nightlife-management>
    </div>
</body>
</html>
