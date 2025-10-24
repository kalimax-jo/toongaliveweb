<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Create Product - Vendor</title>
    @include('partials.vite', ['assets' => ['resources/css/app.css','resources/js/app.js']])
    <script>window.vendorMode = true;</script>
</head>
<body>
  <div id="app">
    <product-create-management :vendor-mode="true"></product-create-management>
  </div>
</body>
</html>

