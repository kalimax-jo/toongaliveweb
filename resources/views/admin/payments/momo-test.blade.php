<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Payment Testing - Toonga Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        window.__MOMO_CURRENCY__ = @json(config('services.momo.currency', 'RWF'));
    </script>
</head>
<body>
    <div id="app">
        <payment-testing></payment-testing>
    </div>

</body>
</html>
