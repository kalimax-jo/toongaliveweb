@php($siteSettings = $siteSettings ?? \App\Models\Setting::getPublicSettings())
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Experience Booking Detail - Toonga Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>
  <body class="bg-gray-100">
    <div id="app">
      <experience-booking-detail booking-id="{{ $id }}"></experience-booking-detail>
    </div>
  </body>
</html>
