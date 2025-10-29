<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>My Account — Toonga</title>

  @include('partials.vite', ['assets' => ['resources/css/app.css','resources/js/app.js']])

  <style>
    body { margin:0; font-family:Inter,system-ui,-apple-system,sans-serif; background-color:#f9fafb; }
    .nav-link-active { color:#6B4EFF; border-color:#6B4EFF; }
  </style>

  @php
    $user = auth()->user();

    $userMiles = \App\Models\UserMiles::where('user_id', $user->id)->first();
    $milesData = $userMiles ? [
      'available_miles' => (float) $userMiles->available_miles,
      'total_miles' => (float) $userMiles->total_miles,
      'expired_miles' => (float) $userMiles->expired_miles,
    ] : ['available_miles' => 0, 'total_miles' => 0, 'expired_miles' => 0];

    $stats = [
      'total_orders' => \App\Models\Order::where('user_id',$user->id)->count() ?? 0,
      'cashback' => 0
    ];

    // Active tab (payments by default)
    $activeTab = request('tab', 'payments');

  // If the orders tab is active, preload the user's orders for inline rendering
  if ($activeTab === 'orders') {
    try {
      $orders = \App\Models\Order::where('user_id', $user->id)
        ->orderByDesc('created_at')
        ->withCount('orderItems')
        ->paginate(15);
    } catch (\Throwable $e) {
      $orders = collect();
    }
  }

  // If the miles tab is active, preload miles transactions
  if ($activeTab === 'miles') {
    try {
      $milesTransactions = \App\Models\MilesTransaction::where('user_id', $user->id)
        ->orderByDesc('created_at')
        ->paginate(15);
    } catch (\Throwable $e) {
      $milesTransactions = collect();
    }
  }

  // If saved-reels tab is active, preload saved reels
  if ($activeTab === 'saved-reels') {
    try {
      $savedReels = \App\Models\ReelSave::with('reel')
        ->where('user_id', $user->id)
        ->orderByDesc('created_at')
        ->paginate(12);
    } catch (\Throwable $e) {
      $savedReels = collect();
    }
  }

  // If deliveries tab is active, preload recent orders as deliveries
  if ($activeTab === 'deliveries') {
    try {
      $deliveries = \App\Models\Order::where('user_id', $user->id)
        ->orderByDesc('created_at')
        ->withCount('orderItems')
        ->paginate(15);
    } catch (\Throwable $e) {
      $deliveries = collect();
    }
  }

  // Address and password tabs are simple panels; no complex preload required.
  if ($activeTab === 'address') {
    try {
      $addresses = \App\Models\UserAddress::where('user_id', $user->id)
        ->orderByDesc('is_default')
        ->get();

      $editAddress = null;
      if ($editId = request('edit')) {
        $editAddress = $addresses->firstWhere('id', (int)$editId) ?? \App\Models\UserAddress::where('user_id',$user->id)->find($editId);
      }
    } catch (\Throwable $e) {
      $addresses = collect();
      $editAddress = null;
    }
  }
  @endphp
</head>

<body class="bg-gray-50 text-gray-900">
  <!-- Header -->
  <header class="sticky top-0 z-50 bg-white/90 backdrop-blur border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
      <a href="/" class="flex items-center gap-2 text-xl font-bold text-gray-900">
        <span class="text-indigo-600">Toonga</span>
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
      <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 sticky top-24">
        <!-- Profile Header -->
        <div class="mb-4">
          <div class="flex items-center gap-3">
            <div class="rounded-full bg-gray-100 w-12 h-12 flex items-center justify-center text-lg font-semibold text-gray-700">
              {{ strtoupper(substr($user->name,0,1)) }}
            </div>
            <div>
              <div class="text-sm text-gray-700 font-semibold">{{ $user->name }}</div>
              <div class="text-xs text-gray-500">{{ $user->email }}</div>
            </div>
          </div>

          <!-- Miles summary -->
          <div class="mt-3 text-sm text-gray-600">
            🔥 <span class="font-semibold text-indigo-600">{{ number_format($milesData['available_miles']) }}</span> Miles available
          </div>

          <!-- Compact stats -->
          <div class="mt-4 grid grid-cols-3 text-center border-t border-gray-100 pt-3 text-xs">
            <div>
              <div class="font-semibold text-gray-900">{{ $stats['total_orders'] }}</div>
              <div class="text-gray-500">Orders</div>
            </div>
            <div>
              <div class="font-semibold text-gray-900">{{ number_format($milesData['total_miles']) }}</div>
              <div class="text-gray-500">Total Miles</div>
            </div>
            <div>
              <div class="font-semibold text-gray-900">{{ $stats['cashback'] }} RWF</div>
              <div class="text-gray-500">Cashback</div>
            </div>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="border-t border-gray-100 pt-4">
          <div class="text-xs font-semibold text-gray-500 mb-2">⚡ Quick Actions</div>
            <div class="grid grid-cols-2 gap-2">
            <a href="/account?tab=orders" class="text-sm text-center py-2 rounded bg-gray-50 hover:bg-indigo-50 border border-gray-100">My Orders</a>
            <a href="/account?tab=deliveries" class="text-sm text-center py-2 rounded bg-gray-50 hover:bg-indigo-50 border border-gray-100">My Deliveries</a>
            <a href="/account?tab=miles" class="text-sm text-center py-2 rounded bg-gray-50 hover:bg-indigo-50 border border-gray-100">My Miles</a>
            <a href="/account?tab=saved-reels" class="text-sm text-center py-2 rounded bg-gray-50 hover:bg-indigo-50 border border-gray-100">My Saved Reels</a>
          </div>
        </div>

          <!-- Compact Menu (duplicate of header tabs + key account links) -->
          <div class="mt-4 border-t border-gray-100 pt-4">
            <div class="text-xs font-semibold text-gray-500 mb-2">🔗 Menu</div>
            <ul class="text-sm space-y-2 text-gray-700">
              <li><a href="/account?tab=payments" class="flex items-center gap-2 hover:text-indigo-600">💳 Payments</a></li>
              <li><a href="/account?tab=orders" class="flex items-center gap-2 hover:text-indigo-600">📦 Orders</a></li>
              <li><a href="/account?tab=miles" class="flex items-center gap-2 hover:text-indigo-600">🔥 Miles</a></li>
              <li><a href="/account?tab=saved-reels" class="flex items-center gap-2 hover:text-indigo-600">🎬 Saved Reels</a></li>
              <li><a href="/account?tab=address" class="flex items-center gap-2 hover:text-indigo-600">🏠 Delivery Address</a></li>
              <li><a href="/account?tab=deliveries" class="flex items-center gap-2 hover:text-indigo-600">🚚 My Deliveries</a></li>
              <li><a href="/account?tab=reset" class="flex items-center gap-2 hover:text-indigo-600">🔐 Reset Password</a></li>
            </ul>
          </div>

        <!-- Account Section -->
        <div class="border-t border-gray-100 pt-4 mt-4">
          <div class="text-xs font-semibold text-gray-500 mb-2">🏦 Account</div>
          <ul class="text-sm space-y-2 text-gray-700">
            <li><a href="/account?tab=address" class="hover:text-indigo-600 flex items-center gap-2">📦 Delivery Address</a></li>
            <li><a href="/account" class="hover:text-indigo-600 flex items-center gap-2">💳 My Payments</a></li>
            <li><a href="/account?tab=reset" class="hover:text-indigo-600 flex items-center gap-2">🔐 Reset Password</a></li>
            <li>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-2 text-sm text-red-600 hover:underline">
                  🚪 Log Out
                </button>
              </form>
            </li>
          </ul>
        </div>

        <!-- Support Section -->
        <div class="border-t border-gray-100 pt-4 mt-4">
          <div class="text-xs font-semibold text-gray-500 mb-2">💬 Support</div>
          <ul class="text-sm space-y-2 text-gray-700">
            <li><a href="/help" class="hover:text-indigo-600 flex items-center gap-2">🆘 Help & Support</a></li>
            <li><a href="/terms" class="hover:text-indigo-600 flex items-center gap-2">📃 Terms & Privacy</a></li>
          </ul>
        </div>
      </div>
    </aside>

    <!-- Main Content -->
    <main class="lg:col-span-3 space-y-6">
      <!-- Dashboard overview cards (moved above tabs) -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
          <a href="/account?tab=orders" class="block p-4 bg-white rounded-lg border border-gray-100 hover:shadow">
            <div class="text-sm text-gray-500">Orders</div>
            <div class="mt-2 text-2xl font-semibold text-gray-900">{{ number_format($stats['total_orders'] ?? 0) }}</div>
            <div class="text-xs text-gray-500 mt-1">View your recent orders</div>
          </a>

          <a href="/account?tab=miles" class="block p-4 bg-white rounded-lg border border-gray-100 hover:shadow">
            <div class="text-sm text-gray-500">Miles</div>
            <div class="mt-2 text-2xl font-semibold text-indigo-600">{{ number_format($milesData['available_miles'] ?? 0) }}</div>
            <div class="text-xs text-gray-500 mt-1">Available miles</div>
          </a>

          <a href="/account?tab=payments" class="block p-4 bg-white rounded-lg border border-gray-100 hover:shadow">
            <div class="text-sm text-gray-500">Cashback</div>
            <div class="mt-2 text-2xl font-semibold text-gray-900">{{ number_format($stats['cashback'] ?? 0) }} RWF</div>
            <div class="text-xs text-gray-500 mt-1">Your available cashback</div>
          </a>
        </div>

      <!-- Page Navigation Tabs -->
        <nav class="border-b border-gray-200 mb-6">
        <ul class="flex flex-wrap gap-6 text-sm font-medium">
          <li>
            <a href="/account?tab=payments" class="pb-2 border-b-2 {{ $activeTab === 'payments' ? 'nav-link-active' : 'border-transparent hover:border-gray-300' }}">Payments</a>
          </li>
          <li>
            <a href="/account?tab=orders" class="pb-2 border-b-2 {{ $activeTab === 'orders' ? 'nav-link-active' : 'border-transparent hover:border-gray-300' }}">Orders</a>
          </li>
          <li>
            <a href="/account?tab=miles" class="pb-2 border-b-2 {{ $activeTab === 'miles' ? 'nav-link-active' : 'border-transparent hover:border-gray-300' }}">Miles</a>
          </li>
          <li>
            <a href="/account?tab=saved-reels" class="pb-2 border-b-2 {{ $activeTab === 'saved-reels' ? 'nav-link-active' : 'border-transparent hover:border-gray-300' }}">Saved Reels</a>
          </li>
          <li>
            <a href="/account?tab=address" class="pb-2 border-b-2 {{ $activeTab === 'address' ? 'nav-link-active' : 'border-transparent hover:border-gray-300' }}">Delivery Address</a>
          </li>
          <li>
            <a href="/account?tab=deliveries" class="pb-2 border-b-2 {{ $activeTab === 'deliveries' ? 'nav-link-active' : 'border-transparent hover:border-gray-300' }}">My Deliveries</a>
          </li>
          <li>
            <a href="/account?tab=reset" class="pb-2 border-b-2 {{ $activeTab === 'reset' ? 'nav-link-active' : 'border-transparent hover:border-gray-300' }}">Reset Password</a>
          </li>
        </ul>
      </nav>

  <!-- Payment Section (existing content preserved) -->
  @if($activeTab === 'payments')
  <section id="payments" class="space-y-6">
        <h2 class="text-lg font-semibold">Payments</h2>
        <p class="text-sm text-gray-600">View recent payments, cashback and pay outstanding orders from here. Saved payment methods are listed below.</p>

        @php
          try {
            $recentPayments = \App\Models\Order::where('user_id', $user->id)
              ->orderByDesc('created_at')
              ->take(10)
              ->get();
          } catch (\Throwable $e) {
            $recentPayments = collect();
          }
        @endphp

        <div class="bg-white rounded-lg border border-gray-100 p-6">
          <h3 class="font-semibold mb-3">Recent payments</h3>
          @if($recentPayments->isEmpty())
            <div class="text-sm text-gray-600">No recent payments or paid orders found.</div>
          @else
            <ul class="divide-y">
              @foreach($recentPayments as $rp)
                <li class="py-3 flex items-center justify-between">
                  <div>
                    <div class="font-medium">Order #{{ $rp->id }} • {{ $rp->status ?? '—' }}</div>
                    <div class="text-xs text-gray-500">{{ $rp->created_at?->format('M d, Y H:i') }} • {{ number_format($rp->total_amount ?? ($rp->amount ?? 0)) }} RWF</div>
                  </div>
                  <div class="flex items-center gap-2">
                    <a href="/orders/{{ $rp->id }}" class="text-sm text-indigo-600">View</a>
                    @if(empty($rp->is_paid) && empty($rp->payment_status))
                      <a href="/checkout?order={{ $rp->id }}" class="text-sm px-3 py-1 bg-indigo-600 text-white rounded">Pay</a>
                    @endif
                  </div>
                </li>
              @endforeach
            </ul>
          @endif
        </div>

        <!-- (moved) dashboard overview cards are shown above the tabs -->

        @if ($errors->any())
          <div class="p-3 rounded-lg bg-red-50 text-red-700 border border-red-200">
            <div class="font-semibold mb-1 text-sm">Please fix the following:</div>
            <ul class="list-disc pl-5 text-sm">@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
          </div>
        @endif

        @if (session('success'))
          <div class="p-3 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200">{{ session('success') }}</div>
        @endif

        @php
          try {
            $momo = \Illuminate\Support\Facades\Schema::hasTable('user_momo_accounts') ? \App\Models\UserMomoAccount::where('user_id', $user->id)->orderByDesc('is_default')->get() : collect();
            $cards = \Illuminate\Support\Facades\Schema::hasTable('user_cards') ? \App\Models\UserCard::where('user_id', $user->id)->orderByDesc('is_default')->get() : collect();
            $methods = $momo->map(fn($m) => (object)array_merge($m->toArray(), ['type' => 'mobile_money']))
              ->concat($cards->map(fn($c) => (object)array_merge($c->toArray(), ['type' => 'card'])));
          } catch (\Throwable $e) {
            $methods = collect();
          }
        @endphp

        @if ($methods->isNotEmpty())
          <div class="bg-white rounded-lg border border-gray-100 p-6">
            <h3 class="font-semibold mb-4">Saved Payment Methods</h3>
            <ul class="space-y-3">
              @foreach ($methods as $m)
                <li class="flex items-center justify-between gap-4">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gray-50 border border-gray-200 flex items-center justify-center text-sm font-medium text-gray-700">
                      @if($m->type === 'card')
                        {{ strtoupper($m->brand ?? 'CC') }}
                      @else
                        MM
                      @endif
                    </div>
                    <div class="text-sm">
                      <div class="font-medium text-gray-900">{{ $m->account_name ?? ($m->name ?? ($m->masked ?? ($m->provider ?? 'Payment method'))) }}</div>
                      <div class="text-xs text-gray-500">
                        @if($m->type === 'card')
                          **** **** **** {{ $m->last4 ?? '----' }}
                        @else
                          {{ $m->provider ?? 'Mobile Money' }} ••••{{ $m->last4 ?? '----' }}
                        @endif
                      </div>
                    </div>
                    @if($m->is_default)
                      <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">Default</span>
                    @endif
                  </div>

                  <div class="flex items-center gap-2">
                    @unless($m->is_default)
                      <form method="POST" action="{{ route('account.payment.default', ['id' => $m->id]) }}">
                        @csrf
                        <button type="submit" class="text-sm px-3 py-1 bg-white border border-gray-200 rounded hover:bg-gray-50">Set default</button>
                      </form>
                    @endunless

                    <form method="POST" action="{{ route('account.payment.delete', ['id' => $m->id]) }}" onsubmit="return confirm('Remove this payment method?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="text-sm px-3 py-1 bg-white border border-red-100 text-red-600 rounded hover:bg-red-50">Remove</button>
                    </form>
                  </div>
                </li>
              @endforeach
            </ul>
          </div>
        @endif

        <!-- Add Mobile Money -->
        <div class="bg-white rounded-lg border border-gray-100 p-6">
          <h3 class="font-semibold mb-4">Add Mobile Money</h3>
          <form method="POST" action="{{ route('account.payment.save') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="type" value="mobile_money">
            <div>
              <label class="block text-sm font-medium text-gray-700">Account Name</label>
              <input name="account_name" value="{{ old('account_name') }}" class="w-full border rounded px-3 py-2" placeholder="e.g. My MTN Account">
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700">Provider</label>
                <select name="provider" class="w-full border rounded px-3 py-2">
                  <option value="">Select provider</option>
                  <option value="mtn">MTN MoMo</option>
                  <option value="airtel">Airtel Money</option>
                </select>
              </div>
              <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Mobile Money Number</label>
                <input name="account_number" placeholder="07XXXXXXXX" class="w-full border rounded px-3 py-2">
              </div>
            </div>
            <div class="flex items-center gap-3">
              <input type="checkbox" name="is_default" value="1" id="momo_default">
              <label for="momo_default" class="text-sm text-gray-700">Set as default</label>
            </div>
            <div><button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Add Mobile Money</button></div>
          </form>
        </div>

        <!-- Add Card -->
        <div class="bg-white rounded-lg border border-gray-100 p-6 mt-6">
          <h3 class="font-semibold mb-4">Add Card</h3>
          <form method="POST" action="{{ route('account.payment.save') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="type" value="card">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700">Card Brand</label>
                <select name="provider" class="w-full border rounded px-3 py-2">
                  <option value="">Select brand</option>
                  <option value="visa">Visa</option>
                  <option value="mastercard">Mastercard</option>
                </select>
              </div>
              <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Last 4 Digits or token</label>
                <input name="account_number" placeholder="1234" class="w-full border rounded px-3 py-2">
              </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
              <input name="expiry_month" placeholder="MM" class="w-full border rounded px-3 py-2">
              <input name="expiry_year" placeholder="YYYY" class="w-full border rounded px-3 py-2">
            </div>
            <div class="flex items-center gap-3">
              <input type="checkbox" name="is_default" value="1" id="card_default">
              <label for="card_default" class="text-sm text-gray-700">Set as default</label>
            </div>
            <div><button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Add Card</button></div>
          </form>
        </div>
      </section>
      @endif

      @if($activeTab === 'orders')
      <section id="orders" class="space-y-6">
        <h2 class="text-lg font-semibold">Order History</h2>
        <div class="bg-white rounded-lg border border-gray-100 p-6">
          @if(empty($orders) || $orders->isEmpty())
            <div class="text-center py-12 text-gray-600">You have no orders yet.</div>
          @else
            @include('user.orders._table')
          @endif
        </div>
      </section>
      @endif

      @if($activeTab === 'miles')
      <section id="miles" class="space-y-6">
        <h2 class="text-lg font-semibold">Miles</h2>
        <div class="bg-white rounded-lg border border-gray-100 p-6">
          @include('user.miles._table')
        </div>
      </section>
      @endif

      @if($activeTab === 'saved-reels')
      <section id="saved-reels" class="space-y-6">
        <h2 class="text-lg font-semibold">Saved Reels</h2>
        <div class="bg-white rounded-lg border border-gray-100 p-6">
          @include('user.saved_reels._grid')
        </div>
      </section>
      @endif

      @if($activeTab === 'deliveries')
      <section id="deliveries" class="space-y-6">
        <h2 class="text-lg font-semibold">My Deliveries</h2>
        <div class="bg-white rounded-lg border border-gray-100 p-6">
          @include('user.deliveries._list')
        </div>
      </section>
      @endif

      @if($activeTab === 'address')
      <section id="address" class="space-y-6">
        <h2 class="text-lg font-semibold">Delivery Address</h2>
        <div class="bg-white rounded-lg border border-gray-100 p-6">
          @include('user.address._panel')
        </div>
      </section>
      @endif

      @if($activeTab === 'reset')
      <section id="reset" class="space-y-6">
        <h2 class="text-lg font-semibold">Reset Password</h2>
        <div class="bg-white rounded-lg border border-gray-100 p-6">
          @include('user.password._panel')
        </div>
      </section>
      @endif
    </main>
  </div>
</body>
</html>
