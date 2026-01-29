<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Toonga Stock - {{ config('app.name', 'Toonga') }}</title>
    @include('partials.vite', ['assets' => ['resources/css/app.css','resources/js/app.js']])
</head>
<body class="bg-gray-50">
    <div id="app">
        <admin-toonga-stock></admin-toonga-stock>
    </div>
</body>
</html>
