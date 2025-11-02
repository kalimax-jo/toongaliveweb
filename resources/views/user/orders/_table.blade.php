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
            <a href="/orders/{{ $order->id }}" class="text-amber-400 hover:text-amber-300">View</a>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>

<div class="mt-4">
  {{ $orders->links() }}
</div>
