<div>
  <h3 class="font-semibold mb-3">Delivery Addresses</h3>
  @if(session('success'))
    <div class="p-3 rounded bg-emerald-50 text-emerald-700 mb-3">{{ session('success') }}</div>
  @endif

  @php
    $addresses = $addresses ?? collect();
    $editAddress = $editAddress ?? null;
  @endphp

  <div class="space-y-4">
    @if($addresses->isEmpty())
      <div class="text-sm text-gray-600">You have no saved addresses. Add one below.</div>
    @else
      <ul class="space-y-3">
        @foreach($addresses as $addr)
          <li class="p-3 border rounded flex items-start justify-between">
            <div>
              <div class="font-medium">{{ $addr->label ?? ($addr->address_line1) }}</div>
              <div class="text-xs text-gray-600">{{ $addr->address_line1 }} {{ $addr->address_line2 ? ', '.$addr->address_line2 : '' }} • {{ $addr->city }} {{ $addr->postal_code }}</div>
              <div class="text-xs text-gray-500">{{ $addr->phone }}</div>
            </div>
            <div class="flex items-center gap-2">
              @unless($addr->is_default)
                <form method="POST" action="{{ route('account.address.default', ['id' => $addr->id]) }}">
                  @csrf
                  <button class="px-3 py-1 text-sm bg-white border rounded">Set default</button>
                </form>
              @else
                <span class="px-2 py-1 text-xs bg-emerald-50 text-emerald-700 rounded border">Default</span>
              @endunless

              <a href="{{ url('/account?tab=address&edit='.$addr->id) }}" class="px-3 py-1 text-sm bg-white border rounded">Edit</a>

              <form method="POST" action="{{ route('account.address.delete', ['id' => $addr->id]) }}" onsubmit="return confirm('Delete this address?');">
                @csrf
                @method('DELETE')
                <button class="px-3 py-1 text-sm bg-white border rounded text-red-600">Remove</button>
              </form>
            </div>
          </li>
        @endforeach
      </ul>
    @endif
  </div>

  <div class="mt-6 p-4 border rounded bg-white">
    <h4 class="font-semibold mb-3">{{ $editAddress ? 'Edit address' : 'Add a new address' }}</h4>
    <form method="POST" action="{{ $editAddress ? route('account.address.update', ['id' => $editAddress->id]) : route('account.address.store') }}">
      @csrf
      @if($editAddress)
        @method('PUT')
      @endif

      <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <div>
          <label class="block text-sm text-gray-700">Label (Home, Office)</label>
          <input name="label" value="{{ old('label', $editAddress->label ?? '') }}" class="w-full border rounded px-3 py-2">
        </div>
        <div>
          <label class="block text-sm text-gray-700">Phone</label>
          <input name="phone" value="{{ old('phone', $editAddress->phone ?? '') }}" class="w-full border rounded px-3 py-2">
        </div>
      </div>

      <div class="mt-3">
        <label class="block text-sm text-gray-700">Address line 1</label>
        <input name="address_line1" value="{{ old('address_line1', $editAddress->address_line1 ?? '') }}" required class="w-full border rounded px-3 py-2">
      </div>

      <div class="mt-3">
        <label class="block text-sm text-gray-700">Address line 2</label>
        <input name="address_line2" value="{{ old('address_line2', $editAddress->address_line2 ?? '') }}" class="w-full border rounded px-3 py-2">
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mt-3">
        <input name="city" placeholder="City" value="{{ old('city', $editAddress->city ?? '') }}" class="w-full border rounded px-3 py-2">
        <input name="state" placeholder="State" value="{{ old('state', $editAddress->state ?? '') }}" class="w-full border rounded px-3 py-2">
        <input name="postal_code" placeholder="Postal code" value="{{ old('postal_code', $editAddress->postal_code ?? '') }}" class="w-full border rounded px-3 py-2">
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mt-3">
        <input name="country" placeholder="Country" value="{{ old('country', $editAddress->country ?? '') }}" class="w-full border rounded px-3 py-2">
        <label class="inline-flex items-center gap-2 mt-2"><input type="checkbox" name="is_default" value="1" {{ old('is_default', $editAddress->is_default ?? false) ? 'checked' : '' }}> Set as default</label>
      </div>

      <div class="mt-4">
        <button class="px-4 py-2 bg-indigo-600 text-white rounded">{{ $editAddress ? 'Update address' : 'Add address' }}</button>
        @if($editAddress)
          <a href="/account?tab=address" class="ml-3 text-sm text-gray-600">Cancel</a>
        @endif
      </div>
    </form>
  </div>
</div>
