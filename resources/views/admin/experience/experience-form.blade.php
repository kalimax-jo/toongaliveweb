<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Experience Form - Toonga Admin</title>
    @include('partials.vite', ['assets' => ['resources/css/app.css','resources/js/app.js']])
    @if(isset($siteSettings))
        <script>
            window.siteSettings = @json($siteSettings);
        </script>
    @endif
</head>
<body>
    <div id="app">
        <experience-form experience-id="{{ $id ?? '' }}"></experience-form>
    </div>
</body>
</html>
