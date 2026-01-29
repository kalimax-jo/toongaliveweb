<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Toonga - Experience</title>
  <link rel="icon" type="image/png" href="{{ asset('image/logo.png') }}">
  <link rel="shortcut icon" type="image/png" href="{{ asset('image/logo.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('image/logo.png') }}">
  @include('partials.vite', ['assets' => [
    'resources/css/app.css',
    'resources/js/app.js',
    'resources/js/pages/Categories/Experience/ExperienceLanding.vue',
  ]])
</head>
<body>
  <div id="app">
    <experience-landing></experience-landing>
  </div>
</body>
</html>
