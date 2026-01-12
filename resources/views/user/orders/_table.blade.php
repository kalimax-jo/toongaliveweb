<div class="overflow-x-auto">
  <table class="w-full text-sm">
    <thead class="text-left text-xs text-gray-500 border-b border-neutral-700">
      <tr>
        <th class="py-2">Order</th>
        <th class="py-2">Items</th>
        <th class="py-2">Total</th>
        <th class="py-2">Status</th>
        <th class="py-2">Payment</th>
        <th class="py-2">Placed</th>
        <th class="py-2">Action</th>
      </tr>
    </thead>
    <tbody>
      @foreach($orders as $order)
        <tr class="border-b border-neutral-800 last:border-b-0">
          <td class="py-3 font-medium text-gray-100">#{{ $order->order_number ?? $order->id }}</td>
          <td class="py-3 text-gray-300">{{ $order->order_items_count ?? $order->orderItems->count() }} items</td>
          <td class="py-3 text-gray-100">{{ $order->getFormattedTotal() }}</td>
          <td class="py-3 text-gray-300">{{ ucfirst($order->status ?? '—') }}</td>
          <td class="py-3 text-gray-300">{{ ucfirst($order->payment_status ?? '—') }}</td>
          <td class="py-3 text-gray-400">{{ $order->created_at->format('M j, Y') }}</td>
          <td class="py-3">
            <div class="flex items-center gap-3">
              <button
                type="button"
                class="text-amber-400 hover:text-amber-300"
                data-invoice-toggle="{{ $order->id }}"
              >
                View
              </button>
              <a href="{{ route('account.orders.invoice', $order->id) }}" class="text-blue-400 hover:text-blue-300">
                PDF
              </a>
            </div>
          </td>
        </tr>
        <tr class="border-b border-neutral-800 bg-neutral-900/40 hidden" data-invoice-row="{{ $order->id }}">
          <td colspan="7" class="py-4">
            <div class="rounded-xl border border-neutral-800 bg-neutral-950/60 p-4 text-sm">
              <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
                <div>
                  <div class="text-gray-400 text-xs">Invoice</div>
                  <div class="text-lg font-semibold text-gray-100">#{{ $order->order_number ?? $order->id }}</div>
                </div>
                <div class="flex items-center gap-3 text-xs">
                  <span class="px-2 py-1 rounded-full border border-neutral-700 text-gray-300">Order: {{ ucfirst($order->status ?? 'pending') }}</span>
                  <span class="px-2 py-1 rounded-full border border-neutral-700 text-gray-300">Payment: {{ ucfirst($order->payment_status ?? 'pending') }}</span>
                </div>
              </div>

              <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-4">
                <div class="rounded-lg border border-neutral-800 p-3">
                  <div class="text-xs text-gray-500 mb-2">Customer</div>
                  <div class="text-gray-200 font-medium">{{ $order->user->name ?? data_get($order, 'billing_address.name', 'N/A') }}</div>
                  <div class="text-gray-400">{{ $order->user->email ?? data_get($order, 'billing_address.email', 'N/A') }}</div>
                  <div class="text-gray-400">{{ $order->user->phone ?? data_get($order, 'billing_address.phone', 'N/A') }}</div>
                </div>
                <div class="rounded-lg border border-neutral-800 p-3">
                  <div class="text-xs text-gray-500 mb-2">Billing Address</div>
                  <div class="text-gray-300">
                    @if(is_array($order->billing_address))
                      {{ implode(', ', array_filter($order->billing_address)) }}
                    @else
                      {{ $order->billing_address ?? 'N/A' }}
                    @endif
                  </div>
                </div>
                <div class="rounded-lg border border-neutral-800 p-3">
                  <div class="text-xs text-gray-500 mb-2">Shipping Address</div>
                  <div class="text-gray-300">
                    @if(is_array($order->shipping_address))
                      {{ implode(', ', array_filter($order->shipping_address)) }}
                    @else
                      {{ $order->shipping_address ?? 'N/A' }}
                    @endif
                  </div>
                </div>
              </div>

              <div class="overflow-x-auto rounded-lg border border-neutral-800 mb-4">
                <table class="w-full text-xs">
                  <thead class="bg-neutral-900 text-gray-400">
                    <tr>
                      <th class="py-2 px-3 text-left">Product</th>
                      <th class="py-2 px-3 text-left">Status</th>
                      <th class="py-2 px-3 text-right">Qty</th>
                      <th class="py-2 px-3 text-right">Unit</th>
                      <th class="py-2 px-3 text-right">Total</th>
                    </tr>
                  </thead>
                  <tbody class="text-gray-200">
                    @foreach(($order->orderItems ?? []) as $item)
                      <tr class="border-t border-neutral-800">
                        <td class="py-2 px-3">
                          {{ $item->product_name ?? $item->product->name ?? 'N/A' }}
                        </td>
                        <td class="py-2 px-3 text-gray-400">
                          {{ strtoupper($item->product->status ?? $item->product->product_status ?? 'N/A') }}
                        </td>
                        <td class="py-2 px-3 text-right">{{ $item->quantity }}</td>
                        <td class="py-2 px-3 text-right">{{ number_format((float) $item->price, 2) }}</td>
                        <td class="py-2 px-3 text-right">{{ number_format((float) $item->total, 2) }}</td>
                      </tr>
                    @endforeach
                    @if(empty($order->orderItems) || ($order->orderItems ?? collect())->isEmpty())
                      <tr class="border-t border-neutral-800">
                        <td colspan="5" class="py-3 px-3 text-center text-gray-500">No items found.</td>
                      </tr>
                    @endif
                  </tbody>
                </table>
              </div>

              <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
                <div class="text-gray-400 text-xs">
                  Placed: {{ $order->created_at?->format('M j, Y H:i') }}
                </div>
                <div class="text-sm text-gray-200 space-y-1">
                  <div class="flex items-center justify-between gap-6">
                    <span class="text-gray-400">Subtotal</span>
                    <span>{{ number_format((float) $order->subtotal, 2) }}</span>
                  </div>
                  <div class="flex items-center justify-between gap-6 text-base font-semibold">
                    <span>Total</span>
                    <span>{{ number_format((float) $order->total_amount, 2) }}</span>
                  </div>
                </div>
                <div>
                  <a href="{{ route('account.orders.invoice', $order->id) }}" class="inline-flex items-center px-4 py-2 rounded-lg bg-amber-500 text-black text-xs font-semibold hover:bg-amber-400">
                    Download PDF
                  </a>
                </div>
              </div>
            </div>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>

<div class="mt-4">
  {{ $orders->links() }}
</div>

<script>
  document.querySelectorAll('[data-invoice-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const id = btn.getAttribute('data-invoice-toggle');
      const row = document.querySelector(`[data-invoice-row="${id}"]`);
      if (!row) return;
      row.classList.toggle('hidden');
    });
  });
</script>
