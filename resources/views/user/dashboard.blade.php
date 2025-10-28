<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>My Account — Toonga</title>

  @include('partials.vite', ['assets' => ['resources/css/app.css','resources/js/app.js']])

  <style>
    body {
      margin: 0;
      font-family: Inter, system-ui, -apple-system, sans-serif;
      background-color: #f9fafb;
    }
  </style>

  @php
    $user = auth()->user();

    // --- Dashboard Summary Data ---
    $userMiles = \App\Models\UserMiles::where('user_id', $user->id)->first();
    $milesData = $userMiles ? [
      'available_miles' => (float) $userMiles->available_miles,
      'total_miles' => (float) $userMiles->total_miles,
      'expired_miles' => (float) $userMiles->expired_miles,
    ] : ['available_miles' => 0, 'total_miles' => 0, 'expired_miles' => 0];

    $ordersQuery = \App\Models\Order::where('user_id', $user->id);
    $recentOrders = $ordersQuery->latest()->take(5)
      ->get(['id','order_number','total_amount','status','payment_status','created_at']);

    $stats = [
      'total_orders' => (int) $ordersQuery->count(),
      'paid_orders' => (int) \App\Models\Order::where('user_id', $user->id)
        ->where('payment_status','paid')->count(),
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
      'orders' => $recentOrders->map(fn($o) => [
        'id' => $o->id,
        'order_number' => $o->order_number,
        'total_amount' => (float) $o->total_amount,
        'status' => $o->status,
        'payment_status' => $o->payment_status,
        'created_at' => optional($o->created_at)->toISOString(),
      ])->values(),
    ];
  @endphp

  <script>
    window.__USER_DASHBOARD__ = @json($dashboardData);
  </script>
</head>

<body class="bg-gray-50 text-gray-900">
  <!-- Header -->
  <header class="sticky top-0 z-50 bg-white/90 backdrop-blur border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
      <a href="/" class="flex items-center gap-2 text-xl font-bold text-gray-900 hover:text-indigo-600">
        <span class="w-9 h-9 rounded-xl bg-indigo-600 inline-flex items-center justify-center text-white shadow-sm shadow-indigo-500/30 ring-1 ring-white/20">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 2 2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5z"/>
          </svg>
        </span>
        <span class="tracking-tight">Toonga</span>
      </a>

      <div class="flex items-center gap-3">
        <span class="hidden sm:inline text-sm text-gray-600">{{ $user->name }}</span>

        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button
            class="px-3 py-2 text-sm rounded-lg bg-red-50 text-red-600 hover:bg-red-100 border border-red-100">
            Sign out
          </button>
        </form>
      </div>
    </div>
  </header>

  <!-- Page Layout -->
  <div class="max-w-7xl mx-auto px-4 py-8 grid grid-cols-1 lg:grid-cols-4 gap-8">

    <!-- Sidebar -->
    <aside class="lg:col-span-1">
      <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 sticky top-24">
        <div class="mb-5">
          <div class="text-xs text-gray-500 uppercase tracking-wide">Signed in as</div>
          <div class="font-semibold text-gray-900 leading-tight">{{ $user->name }}</div>
          <div class="text-sm text-gray-500 truncate">{{ $user->email }}</div>
        </div>

        <nav class="space-y-1 text-sm font-medium text-gray-700">
          <a href="#dashboard" class="block px-3 py-2 rounded-lg bg-gray-100 text-gray-900 flex items-center justify-between">
            <span>My Dashboard</span>
            <span class="text-[10px] px-2 py-0.5 rounded bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100">Live</span>
          </a>
          <a href="#orders" class="block px-3 py-2 rounded-lg hover:bg-gray-50">Orders</a>
          <a href="#payments" class="block px-3 py-2 rounded-lg hover:bg-gray-50">Payment Methods</a>
          <a href="#profile" class="block px-3 py-2 rounded-lg hover:bg-gray-50">Profile</a>
        </nav>
      </div>
    </aside>

    <!-- Main content -->
    <main class="lg:col-span-3 space-y-10">

      <!-- Vue Dashboard -->
      <section id="dashboard" class="bg-white border border-gray-200 rounded-xl shadow-sm p-4">
        <div id="app"><user-dashboard></user-dashboard></div>
      </section>

      <!-- Orders -->
      <section id="orders" class="space-y-4">
        <h2 class="text-lg font-semibold text-gray-900 tracking-tight">Recent Orders</h2>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
          <div class="px-6 py-4 border-b border-gray-200 font-medium text-gray-800 flex items-center justify-between">
            <span>Order History</span>
            <span class="text-xs text-gray-500">
              Total: {{ $stats['total_orders'] }} • Paid: {{ $stats['paid_orders'] }}
            </span>
          </div>
          <div class="p-6">
            @if ($recentOrders->isEmpty())
              <div class="text-gray-500 text-sm text-center py-10">You haven’t placed any orders yet.</div>
            @else
              <div class="overflow-x-auto -mx-6 md:mx-0">
                <table class="min-w-[500px] md:min-w-full text-sm divide-y divide-gray-200">
                  <thead class="bg-gray-50 text-left text-gray-500 text-[11px] uppercase tracking-wide font-medium">
                    <tr>
                      <th class="py-2 pr-4 pl-6">Order</th>
                      <th class="py-2 pr-4">Total</th>
                      <th class="py-2 pr-4">Status</th>
                      <th class="py-2 pr-6 text-right md:text-left">Date</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-100 text-gray-700 bg-white">
                    @foreach ($recentOrders as $o)
                      <tr class="hover:bg-gray-50/60">
                        <td class="py-3 pr-4 pl-6 font-medium text-gray-900">#{{ $o->order_number }}</td>
                        <td class="py-3 pr-4">RWF {{ number_format($o->total_amount, 0) }}</td>
                        <td class="py-3 pr-4">
                          <span class="inline-flex items-center px-2 py-1 rounded-lg text-[11px] font-medium leading-none
                            @if (strtolower($o->payment_status) === 'paid')
                              bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200
                            @elseif (strtolower($o->status) === 'pending')
                              bg-amber-50 text-amber-700 ring-1 ring-amber-200
                            @else
                              bg-gray-100 text-gray-700 ring-1 ring-gray-300
                            @endif">
                            {{ strtolower($o->payment_status) === 'paid' ? 'Paid' : ucfirst($o->status) }}
                          </span>
                        </td>
                        <td class="py-3 pr-6 text-right md:text-left">{{ optional($o->created_at)->format('Y-m-d H:i') }}</td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            @endif
          </div>
        </div>
      </section>

      <!-- Payment Methods -->
      @php
        $pm = null; $methods = collect();
        try {
          if (\Illuminate\Support\Facades\Schema::hasTable('user_payment_methods')) {
            $pm = \App\Models\UserPaymentMethod::where('user_id', auth()->id())->where('is_default', true)->first();
            $methods = \App\Models\UserPaymentMethod::where('user_id', auth()->id())
              ->orderByDesc('is_default')->orderBy('created_at','desc')->get();
          }
        } catch (\Throwable $e) {
          $pm = null;
          $methods = collect();
        }
      @endphp

      <section id="payments" class="space-y-4">
        @if ($errors->any())
          <div class="p-3 rounded-lg bg-red-50 text-red-700 border border-red-200 shadow-sm">
            <div class="font-semibold mb-1 text-sm">Please fix the following:</div>
            <ul class="list-disc pl-5 text-sm">
              @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        @if (session('success'))
          <div class="p-3 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-sm text-sm font-medium">
            {{ session('success') }}
          </div>
        @endif

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
          <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <div class="font-semibold text-gray-900">Payment Methods</div>
          </div>

          <div class="p-6 space-y-8">

            <!-- Add or update payment method -->
            <form method="POST" action="{{ route('account.payment.save') }}" class="space-y-5" id="pm-form">
              @csrf

              <!-- Payment Type -->
              <div class="flex flex-wrap items-center gap-4 text-sm font-medium text-gray-700">
                <label class="flex items-center gap-2 cursor-pointer">
                  <input type="radio" name="type" value="mobile_money" checked onchange="pmToggle(this.value)" />
                  <span>Mobile Money</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                  <input type="radio" name="type" value="card" onchange="pmToggle(this.value)" />
                  <span>Card</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                  <input type="radio" name="type" value="bank" onchange="pmToggle(this.value)" />
                  <span>Bank</span>
                </label>
              </div>

              <!-- Mobile Money -->
              <div id="pm-mobile" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                  <label class="block text-sm text-gray-600 mb-1 font-medium">Provider</label>
                  <select name="provider" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    <option value="mtn">MTN MoMo</option>
                    <option value="airtel">Airtel Money</option>
                  </select>
                </div>
                <div class="md:col-span-2">
                  <label class="block text-sm text-gray-600 mb-1 font-medium">Mobile Money Number</label>
                  <input name="account_number" placeholder="07XXXXXXXX"
                         class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" />
                </div>
              </div>

              <!-- Card -->
              <div id="pm-card" class="grid grid-cols-1 md:grid-cols-3 gap-4" style="display:none">
                <div>
                  <label class="block text-sm text-gray-600 mb-1 font-medium">Card Brand</label>
                  <select name="provider" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    <option value="visa">Visa</option>
                    <option value="mastercard">Mastercard</option>
                  </select>
                </div>
                <div class="md:col-span-2">
                  <label class="block text-sm text-gray-600 mb-1 font-medium">Last 4 Digits</label>
                  <input name="account_number" placeholder="1234"
                         class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" />
                </div>
              </div>

              <!-- Bank -->
              <div id="pm-bank" class="grid grid-cols-1 md:grid-cols-3 gap-4" style="display:none">
                <div>
                  <label class="block text-sm text-gray-600 mb-1 font-medium">Bank</label>
                  <input name="provider" placeholder="Bank name"
                         class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" />
                </div>
                <div class="md:col-span-2">
                  <label class="block text-sm text-gray-600 mb-1 font-medium">Account Number</label>
                  <input name="account_number" placeholder="Account #"
                         class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" />
                </div>
              </div>

              <div class="flex justify-end">
                <button
                  class="px-4 py-2.5 bg-indigo-600 text-white rounded-lg text-sm font-medium hover:bg-indigo-500 shadow-sm">
                  Save Payment Method
                </button>
              </div>
            </form>

            <script>
              function pmToggle(v) {
                ['pm-mobile', 'pm-card', 'pm-bank'].forEach(id => {
                  const el = document.getElementById(id);
                  const show = (id === 'pm-' + v);
                  el.style.display = show ? '' : 'none';
                  if (!show) {
                    el.querySelectorAll('input,select').forEach(input => input.value = '');
                  }
                });
              }
            </script>
          </div>
        </div>
      </section>

      <!-- Profile -->
      <section id="profile" class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <h2 class="text-lg font-semibold text-gray-900 tracking-tight mb-2">Profile</h2>
        <p class="text-sm text-gray-600">Coming soon: manage your profile details here.</p>
      </section>

    </main>
  </div>
</body>
</html>
