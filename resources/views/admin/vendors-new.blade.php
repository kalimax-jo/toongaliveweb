<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $siteSettings['site_name'] ?? 'Toonga' }} - Vendor Management (New)</title>
    
    <!-- Favicon -->
    @if(isset($siteSettings['favicon']) && $siteSettings['favicon'])
        <link rel="icon" type="image/x-icon" href="/storage/{{ $siteSettings['favicon'] }}">
    @else
        <link rel="icon" type="image/x-icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%232563eb'><path d='M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'/></svg>">
    @endif
    
    <!-- Meta Description -->
    <meta name="description" content="Vendor Management (New) - {{ $siteSettings['site_description'] ?? 'Toonga Marketplace Admin' }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div id="app">
        <vendor-management-new></vendor-management-new>
    </div>
    
    <script>
        // Pass site settings to Vue app
        window.siteSettings = @json($siteSettings);
    </script>
</body>
</html>