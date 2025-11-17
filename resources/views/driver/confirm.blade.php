<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Confirm Delivery - Toonga Driver</title>
    @include('partials.vite', ['assets' => ['resources/css/app.css','resources/js/app.js']])
</head>
<body class="bg-slate-100 min-h-screen">
    <div id="app" class="py-10">
        <driver-confirm-delivery token="{{ $token }}"></driver-confirm-delivery>
    </div>
</body>
</html>
