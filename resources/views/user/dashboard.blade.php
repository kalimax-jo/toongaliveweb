<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Account — Toonga</title>
  @include('partials.vite', ['assets' => ['resources/css/app.css','resources/js/app.js']])
  <style> body{margin:0;font-family:Inter,system-ui,-apple-system,sans-serif} </style>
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
      ->get(['id','order_number','total_amount','status','payment_status','created_at']);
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
      'orders' => $recentOrders->map(fn($o)=>[
        'id'=>$o->id,'order_number'=>$o->order_number,'total_amount'=>(float)$o->total_amount,
        'status'=>$o->status,'payment_status'=>$o->payment_status,'created_at'=>optional($o->created_at)->toISOString()
      ])->values(),
    ];
  @endphp
  <script>window.__USER_DASHBOARD__ = @json($dashboardData);</script>
</head>
<body class="bg-gray-50">
  <!-- Header -->
  <header class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b">
    <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
      <a href="/" class="flex items-center gap-2 text-xl font-bold text-gray-900 hover:text-indigo-600">
        <span class="w-9 h-9 rounded-xl bg-indigo-600 inline-flex items-center justify-center text-white">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2 2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5z"/></svg>
        </span>
        <span>Toonga</span>
      </a>
      <div class="flex items-center gap-3">
        <span class="hidden sm:inline text-sm text-gray-600">{{ $user->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="px-3 py-2 text-sm rounded-lg bg-red-50 text-red-600 hover:bg-red-100">Sign out</button>
        </form>
      </div>
    </div>
  </header>

  <div class="max-w-7xl mx-auto px-4 py-8 grid grid-cols-1 lg:grid-cols-4 gap-8">
    <!-- Sidebar -->
    <aside class="lg:col-span-1">
      <div class="bg-white rounded-xl border shadow-sm p-4 sticky top-20">
        <div class="mb-4">
          <div class="text-sm text-gray-500">Signed in as</div>
          <div class="font-semibold text-gray-900">{{ $user->name }}</div>
          <div class="text-sm text-gray-500">{{ $user->email }}</div>
        </div>
        <nav class="space-y-1 text-sm">
          <a href="#overview" class="block px-3 py-2 rounded hover:bg-gray-50">Overview</a>
          <a href="#orders" class="block px-3 py-2 rounded hover:bg-gray-50">Orders</a>
          <a href="#payments" class="block px-3 py-2 rounded hover:bg-gray-50">Payment Methods</a>
          <a href="#profile" class="block px-3 py-2 rounded hover:bg-gray-50">Profile</a>
        </nav>
      </div>
    </aside>

    <!-- Main -->
    <main class="lg:col-span-3 space-y-8">
      <!-- Overview -->
      <section id="overview" class="space-y-4">
        <h2 class="text-xl font-semibold text-gray-900">Overview</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div class="bg-white rounded-xl border shadow-sm p-4">
            <div class="text-sm text-gray-500">Total Orders</div>
            <div class="text-2xl font-bold mt-1">{{ $stats['total_orders'] }}</div>
          </div>
          <div class="bg-white rounded-xl border shadow-sm p-4">
            <div class="text-sm text-gray-500">Paid Orders</div>
            <div class="text-2xl font-bold mt-1">{{ $stats['paid_orders'] }}</div>
          </div>
          <div class="bg-white rounded-xl border shadow-sm p-4">
            <div class="text-sm text-gray-500">Available Miles</div>
            <div class="text-2xl font-bold mt-1">{{ number_format($milesData['available_miles']) }}</div>
          </div>
        </div>
        <div class="bg-white rounded-xl border shadow-sm">
          <div class="px-6 py-4 border-b font-medium">Recent Orders</div>
          <div class="p-6">
            @if ($recentOrders->isEmpty())
              <div class="text-gray-500">No recent orders.</div>
            @else
              <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                  <thead class="text-left text-gray-500">
                    <tr>
                      <th class="py-2 pr-4">Order</th>
                      <th class="py-2 pr-4">Total</th>
                      <th class="py-2 pr-4">Status</th>
                      <th class="py-2">Date</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y">
                    @foreach ($recentOrders as $o)
                      <tr>
                        <td class="py-2 pr-4 font-medium">{{ $o->order_number }}</td>
                        <td class="py-2 pr-4">RWF {{ number_format($o->total_amount, 0) }}</td>
                        <td class="py-2 pr-4">{{ ucfirst($o->status) }} / {{ $o->payment_status }}</td>
                        <td class="py-2">{{ optional($o->created_at)->format('Y-m-d H:i') }}</td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            @endif
          </div>
        </div>
      </section>

      <!-- Vue Dashboard (optional extra) -->
      <section class="bg-white rounded-xl border shadow-sm p-4">
        <div id="app"><user-dashboard></user-dashboard></div>
      </section>

  @php
    $pm = null; $methods = collect();
    try {
      if (\Illuminate\Support\Facades\Schema::hasTable('user_payment_methods')) {
        $pm = \App\Models\UserPaymentMethod::where('user_id', auth()->id())->where('is_default', true)->first();
        $methods = \App\Models\UserPaymentMethod::where('user_id', auth()->id())->orderByDesc('is_default')->orderBy('created_at','desc')->get();
      }
    } catch (\Throwable $e) { $pm = null; $methods = collect(); }
  @endphp
  <div id="payments" class="max-w-7xl mx-auto px-4 py-2 lg:py-0 lg:col-span-3">
    @if ($errors->any())
      <div class="mb-4 p-3 rounded bg-red-50 text-red-700">
        <div class="font-semibold mb-1">Please fix the following:</div>
        <ul class="list-disc pl-5 text-sm">
          @foreach ($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif
    @if (session('success'))
      <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
    @endif
    <div class="bg-white rounded-xl border shadow-sm overflow-hidden">
      <div class="px-6 py-4 border-b flex items-center justify-between">
        <div class="font-semibold">Payment Method</div>
      </div>
      <div class="p-6 space-y-6">
        <!-- Existing methods -->
        @if ($methods->count())
          <div>
            <div class="text-sm text-gray-600 mb-2">Saved Methods</div>
            <ul class="divide-y">
              @foreach ($methods as $m)
                <li class="py-3 flex items-center justify-between">
                  <div class="flex items-center gap-3">
                    <span class="px-2 py-0.5 text-xs rounded bg-gray-100">{{ strtoupper($m->type) }}</span>
                    <div class="text-gray-800">
                      <span class="font-medium">{{ strtoupper($m->provider ?: $m->brand ?: 'PAYMENT') }}</span>
                      @if ($m->last4)
                        <span class="text-gray-500"> • **** {{ $m->last4 }}</span>
                      @elseif ($m->account_number)
                        <span class="text-gray-500"> • {{ $m->account_number }}</span>
                      @endif
                    </div>
                    @if ($m->is_default)
                      <span class="ml-2 text-xs px-2 py-0.5 rounded bg-green-100 text-green-700">Default</span>
                    @endif
                  </div>
                  <div class="flex items-center gap-2">
                    @if (!$m->is_default)
                    <form method="POST" action="{{ route('account.payment.default', $m->id) }}">
                      @csrf
                      <button class="text-sm px-3 py-1 rounded border hover:bg-gray-50">Make default</button>
                    </form>
                    @endif
                    <form method="POST" action="{{ route('account.payment.delete', $m->id) }}" onsubmit="return confirm('Remove this method?')">
                      @csrf
                      @method('DELETE')
                      <button class="text-sm px-3 py-1 rounded border text-red-600 hover:bg-red-50">Remove</button>
                    </form>
                  </div>
                </li>
              @endforeach
            </ul>
          </div>
        @endif

        <!-- Add/Update method form -->
        <form method="POST" action="{{ route('account.payment.save') }}" class="space-y-4" id="pm-form">
          @csrf
          <div class="flex items-center gap-4">
            <label class="flex items-center gap-2">
              <input type="radio" name="type" value="mobile_money" checked onchange="pmToggle(this.value)" />
              <span>Mobile Money</span>
            </label>
            <label class="flex items-center gap-2">
              <input type="radio" name="type" value="card" onchange="pmToggle(this.value)" />
              <span>Card</span>
            </label>
            <label class="flex items-center gap-2">
              <input type="radio" name="type" value="bank" onchange="pmToggle(this.value)" />
              <span>Bank</span>
            </label>
          </div>

          <!-- Mobile Money fields -->
          <div id="pm-mobile" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
              <label class="block text-sm text-gray-600 mb-1">Provider</label>
              <select name="provider" class="w-full border rounded px-3 py-2">
                <option value="mtn">MTN MoMo</option>
                <option value="airtel">Airtel Money</option>
              </select>
            </div>
            <div class="md:col-span-2">
              <label class="block text-sm text-gray-600 mb-1">Mobile Money Number</label>
              <input name="account_number" placeholder="07XXXXXXXX" class="w-full border rounded px-3 py-2" />
            </div>
          </div>

          <!-- Card fields -->
          <div id="pm-card" class="grid grid-cols-1 md:grid-cols-3 gap-4" style="display:none">
            <div>
              <label class="block text-sm text-gray-600 mb-1">Brand</label>
              <select name="provider" class="w-full border rounded px-3 py-2">
                <option value="visa">Visa</option>
                <option value="mastercard">Mastercard</option>
              </select>
            </div>
            <div class="md:col-span-2">
              <label class="block text-sm text-gray-600 mb-1">Card Last 4</label>
              <input name="account_number" placeholder="1234" class="w-full border rounded px-3 py-2" />
            </div>
          </div>

          <!-- Bank fields -->
          <div id="pm-bank" class="grid grid-cols-1 md:grid-cols-3 gap-4" style="display:none">
            <div>
              <label class="block text-sm text-gray-600 mb-1">Bank</label>
              <input name="provider" placeholder="Bank name" class="w-full border rounded px-3 py-2" />
            </div>
            <div class="md:col-span-2">
              <label class="block text-sm text-gray-600 mb-1">Account Number</label>
              <input name="account_number" placeholder="Account #" class="w-full border rounded px-3 py-2" />
            </div>
          </div>

          <div class="flex justify-end">
            <button class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-500">Save Payment Method</button>
          </div>
        </form>
        <script>
          function pmToggle(v){
            document.getElementById('pm-mobile').style.display = v==='mobile_money' ? '' : 'none';
            document.getElementById('pm-card').style.display = v==='card' ? '' : 'none';
            document.getElementById('pm-bank').style.display = v==='bank' ? '' : 'none';
          }
        </script>
      </div>
    </div>
  </div>

  <!-- Profile anchor -->
  <section id="profile" class="max-w-7xl mx-auto px-4 py-8">
    <div class="bg-white rounded-xl border shadow-sm p-6">
      <h2 class="text-lg font-semibold mb-2">Profile</h2>
      <p class="text-sm text-gray-600">Coming soon: manage profile details here. For now, contact support to change your email or phone.</p>
    </div>
  </section>

</body>
</html>
