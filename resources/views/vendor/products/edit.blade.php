<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edit Product - Vendor</title>
    @include('partials.vite', ['assets' => ['resources/css/app.css','resources/js/app.js']])
</head>
<body>
  <div id="app">
    <product-edit-management :product-id="{{ $id }}" :vendor-mode="true"></product-edit-management>
  </div>
</body>
</html>

