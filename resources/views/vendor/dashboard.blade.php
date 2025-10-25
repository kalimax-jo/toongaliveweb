<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $vendorName }} — Vendor Dashboard | {{ config('app.name', 'Toonga') }}</title>
    @include('partials.vite', ['assets' => ['resources/css/app.css','resources/js/app.js']])
    <script>window.VENDOR_DASHBOARD = true;</script>
    </head>
<body>
    <div id="app">
        <vendor-dashboard></vendor-dashboard>
    </div>
</body>
</html>
