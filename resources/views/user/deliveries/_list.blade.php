<div>
  @if($deliveries->isEmpty())
    <div class="text-center py-12 text-gray-400">You have no deliveries yet.</div>
  @else
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="text-left text-xs text-gray-500 border-b border-neutral-700">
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
            <tr class="border-b border-neutral-800 last:border-b-0">
              <td class="py-3 font-medium text-gray-100">#{{ $order->order_number ?? $order->id }}</td>
              <td class="py-3 text-gray-300">{{ $order->order_items_count ?? $order->orderItems->count() }} items</td>
              <td class="py-3 text-gray-100">{{ $order->getFormattedTotal() }}</td>
              <td class="py-3 text-gray-300">{{ ucfirst($order->status ?? '—') }}</td>
              <td class="py-3 text-gray-400">{{ $order->updated_at ? $order->updated_at->format('M j, Y') : '—' }}</td>
              <td class="py-3"><a href="/orders/{{ $order->id }}" class="text-amber-400 hover:text-amber-300">View</a></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="mt-4">{{ $deliveries->links() }}</div>
  @endif
</div>
