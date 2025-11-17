<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Driver Support - Toonga</title>
    @include('partials.vite', ['assets' => ['resources/css/app.css','resources/js/app.js']])
</head>
<body class="bg-slate-50">
    <div id="app">
        <driver-support></driver-support>
    </div>
</body>
</html>
