<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Reels & Offers - Sales Portal</title>
  @include('partials.vite', ['assets' => ['resources/css/app.css','resources/js/app.js']])
</head>
<body class="bg-gray-50">
  <div id="app">
    <nightlife-management mode="sales"></nightlife-management>
  </div>
</body>
</html>
