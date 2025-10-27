@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10 text-gray-900">
  <h1 class="text-2xl font-bold mb-6">Checkout</h1>

  @if (empty($cart['items']))
    <div class="bg-white rounded shadow p-6">Your cart is empty. <a href="/" class="text-indigo-600">Continue shopping</a>.</div>
  @else
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Order Summary -->
      <div class="lg:col-span-2 bg-white rounded shadow overflow-hidden">
        <div class="px-6 py-4 border-b">Order Summary</div>
        <div class="p-6">
          <ul class="divide-y">
            @foreach ($cart['items'] as $item)
              <li class="py-3 flex items-center gap-3">
                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-12 h-12 rounded object-cover">
                <div class="flex-1">
                  <div class="font-medium">{{ $item['name'] }}</div>
                  <div class="text-sm text-gray-500">Qty {{ $item['quantity'] }}</div>
                </div>
                <div class="text-right">RWF {{ number_format($item['subtotal'], 0) }}</div>
              </li>
            @endforeach
          </ul>
        </div>
      </div>

      <!-- Payment -->
      <div class="bg-white rounded shadow overflow-hidden">
        <div class="px-6 py-4 border-b">Payment</div>
        <div class="p-6 space-y-4">
          <div>
            <div class="text-sm text-gray-500">Signed in as</div>
            <div class="font-medium">{{ $user->name }} ({{ $user->email }})</div>
          </div>
          @php
            $pm = null;
            try {
              if (\Illuminate\Support\Facades\Schema::hasTable('user_payment_methods')) {
                $pm = \App\Models\UserPaymentMethod::where('user_id', $user->id)->where('is_default', true)->first();
              }
            } catch (\Throwable $e) { $pm = null; }
          @endphp
          @if ($pm)
            <div class="text-sm text-gray-700">
              Using saved payment: <span class="font-medium">{{ strtoupper($pm->provider ?: $pm->type) }}</span>
              @if ($pm->last4) (**** {{ $pm->last4 }}) @endif
            </div>
          @else
            <div class="text-sm text-red-600">No saved payment method. Please add one in your account.</div>
          @endif
          <a href="{{ route('user.account') }}#payments" class="text-indigo-600 text-sm">Manage payment methods</a>
          <div class="flex items-center justify-between pt-2 border-t">
            <div class="text-lg font-semibold">Total</div>
            <div class="text-lg font-semibold">RWF {{ number_format($cart['total'], 0) }}</div>
          </div>
          <button class="w-full px-4 py-3 bg-yellow-400 rounded font-medium hover:bg-yellow-300">Confirm and Pay</button>
          <p class="text-xs text-gray-500">Payment processing is not yet integrated. This is a flow guard demo.</p>
        </div>
      </div>
    </div>
  @endif
</div>
@endsection
