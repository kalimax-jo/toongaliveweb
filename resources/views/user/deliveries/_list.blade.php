<div>
  @if($deliveries->isEmpty())
    <div class="text-center py-12 text-gray-600">You have no deliveries yet.</div>
  @else
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="text-left text-xs text-gray-500 border-b">
          <tr>
            <th class="py-2">Order</th>
            <th class="py-2">Items</th>
            <th class="py-2">Total</th>
            <th class="py-2">Delivery Status</th>
            <th class="py-2">Delivered At</th>
            <th class="py-2">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($deliveries as $order)
            <tr class="border-b last:border-b-0">
              <td class="py-3 font-medium">#{{ $order->order_number ?? $order->id }}</td>
              <td class="py-3">{{ $order->order_items_count ?? $order->orderItems->count() }} items</td>
              <td class="py-3">{{ $order->getFormattedTotal() }}</td>
              <td class="py-3">{{ ucfirst($order->status ?? '—') }}</td>
              <td class="py-3">{{ $order->updated_at ? $order->updated_at->format('M j, Y') : '—' }}</td>
              <td class="py-3"><a href="/orders/{{ $order->id }}" class="text-indigo-600 hover:underline">View</a></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="mt-4">{{ $deliveries->links() }}</div>
  @endif
</div>
