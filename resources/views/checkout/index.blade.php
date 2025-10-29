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
        <div class="p-6 space-y-5">
          <div>
            <div class="text-sm text-gray-500">Signed in as</div>
            <div class="font-medium">{{ $user->name }} ({{ $user->email }})</div>
          </div>
          @php
            $pm = null;
            try {
              $momo = collect(); $bank = collect(); $cards = collect();
              if (\Illuminate\Support\Facades\Schema::hasTable('user_momo_accounts')) {
                $momo = \App\Models\UserMomoAccount::where('user_id', $user->id)->where('is_default', true)->get();
              }
              if (\Illuminate\Support\Facades\Schema::hasTable('user_bank_accounts')) {
                $bank = \App\Models\UserBankAccount::where('user_id', $user->id)->where('is_default', true)->get();
              }
              if (\Illuminate\Support\Facades\Schema::hasTable('user_cards')) {
                $cards = \App\Models\UserCard::where('user_id', $user->id)->where('is_default', true)->get();
              }

              $pm = $momo->first() ?? $bank->first() ?? $cards->first();
            } catch (\Throwable $e) { $pm = null; }
          @endphp
          @if ($pm)
            <div class="text-sm text-gray-700">
              Using saved payment: <span class="font-medium">{{ strtoupper($pm->provider ?? $pm->bank_name ?? $pm->brand ?? 'payment') }}</span>
              @if (!empty($pm->last4)) (**** {{ $pm->last4 }}) @endif
            </div>
          @else
            <div class="text-sm text-gray-500">You can add and reuse MTN MoMo numbers from your account settings.</div>
          @endif
          <a href="{{ route('user.account') }}#payments" class="text-indigo-600 text-sm">Manage payment methods</a>
          <div class="flex items-center justify-between pt-3 border-t">
            <div class="text-lg font-semibold">Total</div>
            <div class="text-lg font-semibold">RWF {{ number_format($cart['total'], 0) }}</div>
          </div>

          <form id="checkout-payment-form" action="{{ route('checkout.pay') }}" method="POST" class="space-y-4">
            @csrf
            <div>
              <label for="checkout-msisdn" class="block text-sm font-medium text-gray-700">MTN MoMo Number</label>
              <input
                id="checkout-msisdn"
                name="msisdn"
                type="tel"
                inputmode="numeric"
                pattern="(?:\+?2507|07)\d{7,8}"
                required
                value="{{ old('msisdn', preg_replace('/\s+/', '', $pm->phone ?? $user->phone ?? '')) }}"
                placeholder="07XXXXXXXX"
                class="mt-1 w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2"
              >
              <p class="text-xs text-gray-500 mt-1">Enter the MTN Rwanda number that will approve the payment request.</p>
            </div>

            <div id="checkout-error" class="hidden text-sm text-red-600 bg-red-50 border border-red-200 rounded px-3 py-2"></div>
            <div id="checkout-status" class="hidden text-sm text-gray-700 bg-yellow-50 border border-yellow-200 rounded px-3 py-2"></div>
            <div id="checkout-success" class="hidden text-sm text-green-700 bg-green-50 border border-green-200 rounded px-3 py-2"></div>

            <button type="submit" class="w-full px-4 py-3 bg-yellow-400 rounded font-medium hover:bg-yellow-300 transition disabled:opacity-75 disabled:cursor-not-allowed">
              Confirm and Pay with MTN MoMo
            </button>
          </form>
        </div>
      </div>
    </div>
  @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('checkout-payment-form');
  if (!form) return;

  const submitBtn = form.querySelector('button[type="submit"]');
  const errorBox = document.getElementById('checkout-error');
  const statusBox = document.getElementById('checkout-status');
  const successBox = document.getElementById('checkout-success');
  const statusTemplate = statusBox ? statusBox.textContent : '';
  let pollTimer = null;

  const showBox = (box, message) => {
    if (!box) return;
    box.textContent = message;
    box.classList.remove('hidden');
  };

  const hideBox = (box) => {
    if (!box) return;
    box.classList.add('hidden');
    box.textContent = '';
  };

  const resetFeedback = () => {
    hideBox(errorBox);
    hideBox(statusBox);
    hideBox(successBox);
  };

  const enableButton = () => {
    submitBtn.disabled = false;
    submitBtn.textContent = 'Confirm and Pay with MTN MoMo';
  };

  const disableButton = () => {
    submitBtn.disabled = true;
    submitBtn.textContent = 'Sending request…';
  };

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    resetFeedback();
    disableButton();

    if (pollTimer) {
      clearInterval(pollTimer);
      pollTimer = null;
    }

    const formData = new FormData(form);

    try {
      const response = await fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: { 'Accept': 'application/json' },
        credentials: 'same-origin',
      });
      const payload = await response.json();

      if (!response.ok) {
        const message = extractErrorMessage(payload) || 'Unable to start the payment, please try again.';
        showBox(errorBox, message);
        enableButton();
        return;
      }

      showBox(statusBox, payload.message || 'Payment request sent. Waiting for confirmation…');
      pollPaymentStatus(payload.status_url, formData.get('_token'));
    } catch (error) {
      console.error(error);
      showBox(errorBox, 'Network error while contacting the payment gateway. Please try again.');
      enableButton();
    }
  });

  function extractErrorMessage(payload) {
    if (!payload) return null;
    if (payload.message && !payload.errors) return payload.message;
    if (payload.errors) {
      const firstKey = Object.keys(payload.errors)[0];
      if (firstKey && payload.errors[firstKey]?.length) {
        return payload.errors[firstKey][0];
      }
    }
    return null;
  }

  function pollPaymentStatus(url, token) {
    if (!url) {
      enableButton();
      return;
    }

    pollTimer = setInterval(async () => {
      try {
        const resp = await fetch(url, {
          headers: { 'Accept': 'application/json' },
          credentials: 'same-origin',
        });
        if (!resp.ok) return;

        const data = await resp.json();

        if (data.status === 'completed') {
          clearInterval(pollTimer);
          pollTimer = null;
          hideBox(statusBox);
          showBox(successBox, 'Payment confirmed! Thank you for shopping with Toonga.');
          await clearCart(token);
          enableButton();
        } else if (['failed', 'cancelled'].includes(data.status)) {
          clearInterval(pollTimer);
          pollTimer = null;
          hideBox(statusBox);
          const reason = data.failure_reason || 'The payment request was not approved.';
          showBox(errorBox, reason);
          enableButton();
        } else {
          showBox(statusBox, 'Waiting for MTN confirmation…');
        }
      } catch (err) {
        console.error(err);
      }
    }, 4000);
  }

  async function clearCart(token) {
    try {
      await fetch('{{ route('cart.clear') }}', {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': token,
        },
        credentials: 'same-origin',
      });
    } catch (e) {
      console.warn('Failed to clear cart after payment', e);
    }
  }
});
</script>
@endpush
