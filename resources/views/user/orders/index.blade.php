<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>My Orders — Toonga</title>

  @include('partials.vite', ['assets' => ['resources/css/app.css','resources/js/app.js']])
  <style> 
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
    body{font-family:'Plus Jakarta Sans','Inter',system-ui,-apple-system,sans-serif;background:#f9fafb} 
  </style>
</head>
<body class="bg-gray-50 text-gray-900">
  <header class="sticky top-0 z-50 bg-white/90 backdrop-blur border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
      <a href="/" class="flex items-center gap-2 text-xl font-bold text-gray-900">
        <span class="text-indigo-600">Toonga</span>
      </a>
      <div class="flex items-center gap-3">
        <span class="hidden sm:inline text-sm text-gray-600">{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="px-3 py-2 text-sm rounded-lg bg-red-50 text-red-600 hover:bg-red-100">Sign out</button>
        </form>
      </div>
    </div>
  </header>

  <div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-6">
      <a href="/account" class="text-sm text-indigo-600 hover:underline">‹ Back to account</a>
      <h1 class="text-2xl font-semibold mt-3">My Orders</h1>
      <p class="text-sm text-gray-500">A list of orders you've placed on Toonga.</p>
    </div>

    <div class="bg-white rounded-lg border border-gray-100 p-6">
      @if($orders->isEmpty())
        <div class="text-center py-12 text-gray-600">
          You have no orders yet.
        </div>
      @else
        @include('user.orders._table')
      @endif
    </div>
  </div>
</body>
</html>
