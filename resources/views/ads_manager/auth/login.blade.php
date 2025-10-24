<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Ads Manager Login</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="antialiased bg-gray-50">
  <div class="min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md bg-white p-6 rounded shadow">
      <h2 class="text-xl font-semibold mb-4">Ads Manager Sign in</h2>
      @if($errors->any())<div class="mb-3 text-red-600">{{ $errors->first() }}</div>@endif
      <form method="POST" action="{{ route('ads.login.submit') }}">
        @csrf
        <label class="block mb-2">Email</label>
        <input name="email" value="{{ old('email') }}" required class="w-full border rounded px-3 py-2 mb-3" />
        <label class="block mb-2">Password</label>
        <input name="password" type="password" required class="w-full border rounded px-3 py-2 mb-4" />
        <button class="w-full bg-yellow-600 text-white py-2 rounded">Sign in</button>
      </form>
    </div>
  </div>
</body>
</html>
