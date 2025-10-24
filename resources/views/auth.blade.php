<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Toonga') }} - Authentication</title>
    @include('partials.vite', ['assets' => ['resources/css/app.css','resources/js/bootstrap-auth.js']])
</head>
<body>
    <div id="app"></div>
</body>
</html>
