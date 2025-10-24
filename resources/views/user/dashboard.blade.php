<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>My Account - Toonga</title>
  @include('partials.vite', ['assets' => ['resources/css/app.css','resources/js/app.js']])
  <style>
    body { margin: 0; font-family: Inter, system-ui, -apple-system, sans-serif; }
  </style>
</head>
<body class="bg-gray-50">
  <!-- Header -->
  <header class="bg-white shadow-sm border-b sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
      <div class="flex items-center gap-4">
        <a href="/" class="flex items-center gap-2 text-xl font-bold text-gray-900 hover:text-purple-600 transition-colors">
          <svg class="w-8 h-8 text-purple-600" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5z"/>
          </svg>
          Toonga
        </a>
        <span class="text-gray-400">|</span>
        <span class="text-gray-600">My Account</span>
      </div>
      
      <div class="flex items-center gap-4">
        <span class="text-sm text-gray-600 hidden sm:block">{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}" class="inline">
          @csrf
          <button type="submit" class="flex items-center gap-2 px-4 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition-colors font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
            </svg>
            Sign Out
          </button>
        </form>
      </div>
    </div>
  </header>
  @php
    $user = auth()->user();
    $um = \App\Models\UserMiles::where('user_id', $user->id)->first();
    $miles = $um ? [
      'available_miles' => (float) $um->available_miles,
      'total_miles' => (float) $um->total_miles,
      'expired_miles' => (float) $um->expired_miles,
    ] : ['available_miles' => 0, 'total_miles' => 0, 'expired_miles' => 0];

    $ordersQuery = \App\Models\Order::where('user_id', $user->id);
    $ordersList = $ordersQuery->latest()->take(5)
      ->get(['id','order_number','total_amount','status','payment_status','created_at'])
      ->map(function($o){
        return [
          'id' => $o->id,
          'order_number' => $o->order_number,
          'total_amount' => (float) $o->total_amount,
          'status' => $o->status,
          'payment_status' => $o->payment_status,
          'created_at' => optional($o->created_at)->toISOString(),
        ];
      })->values();

    $stats = [
      'total_orders' => (int) $ordersQuery->count(),
      'paid_orders' => (int) \App\Models\Order::where('user_id', $user->id)->where('payment_status','paid')->count(),
      'cashback' => 0,
    ];
  @endphp
    @php
    $user = auth()->user();
    $userMiles = \App\Models\UserMiles::where('user_id', $user->id)->first();
    $milesData = $userMiles ? [
      'available_miles' => (float) $userMiles->available_miles,
      'total_miles' => (float) $userMiles->total_miles,
      'expired_miles' => (float) $userMiles->expired_miles,
    ] : ['available_miles' => 0, 'total_miles' => 0, 'expired_miles' => 0];

    $ordersQuery = \App\Models\Order::where('user_id', $user->id);
    $recentOrders = $ordersQuery->latest()->take(5)
      ->get(['id','order_number','total_amount','status','payment_status','created_at'])
      ->map(function($o){
        return [
          'id' => $o->id,
          'order_number' => $o->order_number,
          'total_amount' => (float) $o->total_amount,
          'status' => $o->status,
          'payment_status' => $o->payment_status,
          'created_at' => optional($o->created_at)->toISOString(),
        ];
      })->values();

    $stats = [
      'total_orders' => (int) $ordersQuery->count(),
      'paid_orders' => (int) \App\Models\Order::where('user_id', $user->id)->where('payment_status','paid')->count(),
      'cashback' => 0,
    ];

    $dashboardData = [
      'user' => [
        'name' => $user->name,
        'email' => $user->email,
        'phone' => $user->phone ?? null,
        'created_at' => optional($user->created_at)->toISOString(),
      ],
      'miles' => $milesData,
      'stats' => $stats,
      'orders' => $recentOrders,
    ];
  @endphp
  <script>
    window.__USER_DASHBOARD__ = @json($dashboardData);
  </script>
  <div id="app">
    <user-dashboard></user-dashboard>
  </div>
</body>
</html>

