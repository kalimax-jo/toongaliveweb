<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Slot Inventory - Toonga Admin</title>
    @include('partials.vite', ['assets' => ['resources/css/app.css','resources/js/app.js']])
    @if(isset($siteSettings))
        <script>
            window.siteSettings = @json($siteSettings);
        </script>
    @endif
</head>
<body>
    <div id="app">
        <experience-slot-inventory></experience-slot-inventory>
    </div>
</body>
</html>
