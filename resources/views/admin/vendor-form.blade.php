<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $siteSettings['site_name'] ?? 'Toonga' }} - Vendor Management</title>
        
        <!-- Favicon -->
        
        @include('partials.favicon', ['siteSettings' => $siteSettings ?? []])
        
        <!-- Meta Description -->
        <meta name="description" content="Vendor Management - {{ $siteSettings['site_description'] ?? 'Toonga Marketplace Admin' }}">
        
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
        
        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div id="app">
            <vendor-form @if(isset($id)) :vendor-id="{{ $id }}" @endif></vendor-form>
        </div>
    
        <script>
            // Pass site settings to Vue app
            window.siteSettings = @json($siteSettings);
        </script>
    </body>
</html>
