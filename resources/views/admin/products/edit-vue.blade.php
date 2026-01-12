@php $siteSettings = $siteSettings ?? \App\Models\Setting::getPublicSettings(); @endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $siteSettings['site_name'] ?? 'Toonga' }} - Edit Product</title>
    
    <!-- Favicon -->
    
    @include('partials.favicon', ['siteSettings' => $siteSettings ?? []])
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    
    <!-- Styles / Scripts -->
    @include('partials.vite', ['assets' => ['resources/css/app.css','resources/js/app.js']])
</head>
<body class="antialiased">
    <div id="app">
        <product-edit-management :product-id="{{ $id }}"></product-edit-management>
    </div>
</body>
</html>

