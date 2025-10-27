@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">
  <h1 class="text-2xl font-bold mb-6">Your Cart</h1>

  @if (session('success'))
    <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
  @endif
  @if (session('error'))
    <div class="mb-4 p-3 rounded bg-red-100 text-red-800">{{ session('error') }}</div>
  @endif

  @if (empty($cart['items']))
    <div class="bg-white rounded shadow p-6 text-gray-600">Your cart is empty.</div>
  @else
    <div class="bg-white rounded shadow overflow-hidden">
      <table class="min-w-full">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Item</th>
            <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700">Price</th>
            <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700">Qty</th>
            <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700">Subtotal</th>
          </tr>
        </thead>
        <tbody class="divide-y">
          @foreach ($cart['items'] as $item)
            <tr>
              <td class="px-4 py-3">
                <div class="flex items-center gap-3">
                  <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-12 h-12 rounded object-cover">
                  <div>
                    <div class="font-medium">{{ $item['name'] }}</div>
                  </div>
                </div>
              </td>
              <td class="px-4 py-3 text-right">RWF {{ number_format($item['price'], 0) }}</td>
              <td class="px-4 py-3 text-right">{{ $item['quantity'] }}</td>
              <td class="px-4 py-3 text-right">RWF {{ number_format($item['subtotal'], 0) }}</td>
            </tr>
          @endforeach
        </tbody>
        <tfoot class="bg-gray-50">
          <tr>
            <td class="px-4 py-3" colspan="3">
              <form method="POST" action="{{ route('cart.clear') }}">
                @csrf
                <button class="px-4 py-2 text-sm text-gray-600 hover:text-gray-900">Clear cart</button>
              </form>
            </td>
            <td class="px-4 py-3 text-right text-lg font-semibold">Total: RWF {{ number_format($cart['total'], 0) }}</td>
          </tr>
        </tfoot>
      </table>
    </div>

    <div class="mt-6 flex justify-end">
      <form method="POST" action="{{ route('checkout.start') }}">
        @csrf
        <button class="px-6 py-3 bg-yellow-400 rounded font-medium hover:bg-yellow-300">
          Proceed to Checkout
        </button>
      </form>
    </div>
  @endif
</div>
@endsection
