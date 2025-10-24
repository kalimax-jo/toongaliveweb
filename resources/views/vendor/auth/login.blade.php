<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Vendor Login</title>
  @if(file_exists(public_path('build/manifest.json')) || env('VITE_DEV_SERVER'))
    @vite(['resources/css/app.css','resources/js/app.js'])
  @else
    <link rel="stylesheet" href="/css/app.css">
  @endif
  <style>
    /* Minimal centering fallback */
    .login-wrap{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:2rem}
    .card{max-width:420px;width:100%;background:#fff;padding:2rem;border-radius:.5rem;box-shadow:0 6px 24px rgba(0,0,0,.08)}
    body{background:#f4f6f8;font-family:Inter,ui-sans-serif,system-ui}
  </style>
</head>
<body>
  <div class="login-wrap">
    <div class="card">
      <h2 class="text-2xl font-semibold mb-4">Vendor Sign in</h2>

      @if($errors->any())
        <div class="mb-4 text-sm text-red-600">
          {{ $errors->first() }}
        </div>
      @endif

      <form method="POST" action="{{ route('vendor.login.submit') }}">
        @csrf

        <div class="mb-3">
          <label class="block text-sm font-medium text-gray-700">Email</label>
          <input name="email" value="{{ old('email') }}" required class="w-full border rounded px-3 py-2 mt-1" />
        </div>

        <div class="mb-3">
          <label class="block text-sm font-medium text-gray-700">Password</label>
          <input name="password" type="password" required class="w-full border rounded px-3 py-2 mt-1" />
        </div>

        <div class="flex items-center justify-between mb-4">
          <label class="flex items-center text-sm"><input type="checkbox" name="remember" class="mr-2"> Remember me</label>
          <a href="#" class="text-sm text-blue-600">Forgot?</a>
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded">Sign in</button>
      </form>
    </div>
  </div>
</body>
</html>
