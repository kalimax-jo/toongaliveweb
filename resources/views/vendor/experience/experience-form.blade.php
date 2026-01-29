<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Vendor Experience Form - Toonga</title>
    @include('partials.vite', ['assets' => ['resources/css/app.css','resources/js/app.js']])
</head>
<body>
    <div id="app">
        <vendor-experience-form @if(!empty($id)) experience-id="{{ $id }}" @endif></vendor-experience-form>
    </div>
</body>
</html>
