<div class="overflow-x-auto">
  <table class="w-full text-sm">
    <thead class="text-left text-xs text-gray-500 border-b">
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
        <tr class="border-b last:border-b-0">
          <td class="py-3 font-medium">#{{ $order->order_number ?? $order->id }}</td>
          <td class="py-3">{{ $order->order_items_count ?? $order->orderItems->count() }} items</td>
          <td class="py-3">{{ $order->getFormattedTotal() }}</td>
          <td class="py-3">{{ ucfirst($order->status ?? '—') }}</td>
          <td class="py-3">{{ ucfirst($order->payment_status ?? '—') }}</td>
          <td class="py-3">{{ $order->created_at->format('M j, Y') }}</td>
          <td class="py-3">
            <a href="/orders/{{ $order->id }}" class="text-indigo-600 hover:underline">View</a>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>

<div class="mt-4">
  {{ $orders->links() }}
</div>
