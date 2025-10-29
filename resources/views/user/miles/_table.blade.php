<div>
  <div class="mb-4">
    <div class="text-sm text-gray-600">Available miles: <span class="font-semibold text-indigo-600">{{ number_format($milesData['available_miles'] ?? 0) }}</span></div>
  </div>

  @if($milesTransactions->isEmpty())
    <div class="text-center py-12 text-gray-600">No miles transactions yet.</div>
  @else
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="text-left text-xs text-gray-500 border-b">
          <tr>
            <th class="py-2">Date</th>
            <th class="py-2">Type</th>
            <th class="py-2">Amount</th>
            <th class="py-2">Balance</th>
            <th class="py-2">Notes</th>
          </tr>
        </thead>
        <tbody>
          @foreach($milesTransactions as $tx)
            <tr class="border-b last:border-b-0">
              <td class="py-3">{{ $tx->created_at->format('M j, Y') }}</td>
              <td class="py-3">{{ ucfirst($tx->type) }}</td>
              <td class="py-3">{{ number_format($tx->amount, 2) }}</td>
              <td class="py-3">{{ number_format($tx->balance_after, 2) }}</td>
              <td class="py-3">{{ $tx->description ?? '—' }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="mt-4">{{ $milesTransactions->links() }}</div>
  @endif
</div>
