<div>
  <h3 class="font-semibold mb-3 text-gray-100">Delivery Addresses</h3>
  @if(session('success'))
    <div class="p-3 rounded bg-emerald-900/20 text-emerald-400 border border-emerald-800/50 mb-3">{{ session('success') }}</div>
  @endif

  @php
    $addresses = $addresses ?? collect();
    $editAddress = $editAddress ?? null;
  @endphp

  <div class="space-y-4">
    @if($addresses->isEmpty())
      <div class="text-sm text-gray-400">You have no saved addresses. Add one below.</div>
    @else
      <ul class="space-y-3">
        @foreach($addresses as $addr)
          <li class="p-3 border border-neutral-700 bg-neutral-800 rounded flex items-start justify-between">
            <div>
              <div class="font-medium text-gray-100">{{ $addr->label ?? ($addr->address_line1 ?? ($addr->street_address ?? 'Address')) }}</div>
              <div class="text-xs text-gray-400">
                {{ $addr->address_line1 ?? ($addr->street_address ?? '') }}
                @if(!empty($addr->address_line2))
                  {{ ', ' . $addr->address_line2 }}
                @endif
                @if(!empty($addr->city) || !empty($addr->state) || !empty($addr->district) || !empty($addr->postal_code) || !empty($addr->country))
                  <span class="text-gray-500"> • </span>
                  {{ $addr->city ?? '' }}
                  @if(!empty($addr->state))
                    {{ ($addr->city ? ', ' : '') . $addr->state }}
                  @elseif(!empty($addr->district))
                    {{ ($addr->city ? ', ' : '') . $addr->district }}
                  @endif
                  @if(!empty($addr->postal_code))
                    {{ ' ' . $addr->postal_code }}
                  @endif
                  @if(!empty($addr->country))
                    {{ ' • ' . $addr->country }}
                  @endif
                @endif
              </div>
              @if(!empty($addr->phone))
                <div class="text-xs text-gray-500">{{ $addr->phone }}</div>
              @endif
            </div>
            <div class="flex items-center gap-2">
              @unless($addr->is_default)
                <form method="POST" action="{{ route('account.address.default', ['id' => $addr->id]) }}">
                  @csrf
                  <button class="px-3 py-1 text-sm bg-neutral-700 text-gray-300 border border-neutral-600 rounded hover:bg-neutral-600">Set default</button>
                </form>
              @else
                <span class="px-2 py-1 text-xs bg-emerald-900/20 text-emerald-400 rounded border border-emerald-800/50">Default</span>
              @endunless

              <a href="{{ url('/account?tab=address&edit='.$addr->id) }}" class="px-3 py-1 text-sm bg-neutral-700 text-gray-300 border border-neutral-600 rounded hover:bg-neutral-600">Edit</a>

              <form method="POST" action="{{ route('account.address.destroy', ['id' => $addr->id]) }}" data-confirm="Delete this address?">
                @csrf
                @method('DELETE')
                <button class="px-3 py-1 text-sm bg-neutral-700 border border-red-800/50 rounded text-red-400 hover:bg-red-900/20">Remove</button>
              </form>
            </div>
          </li>
        @endforeach
      </ul>
    @endif
  </div>

  <div class="mt-6 p-4 border border-neutral-700 rounded bg-neutral-800">
    <h4 class="font-semibold mb-3 text-gray-100">{{ $editAddress ? 'Edit address' : 'Add a new address' }}</h4>
    <form method="POST" action="{{ $editAddress ? route('account.address.update', ['id' => $editAddress->id]) : route('account.address.store') }}">
      @csrf
      @if($editAddress)
        @method('PUT')
      @endif

      <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <div>
          <label class="block text-sm text-gray-300 mb-2">Label (Home, Office)</label>
          <input type="text" name="label" value="{{ old('label', $editAddress->label ?? '') }}">
        </div>
        <div>
          <label class="block text-sm text-gray-300 mb-2">Phone</label>
          <input type="tel" name="phone" value="{{ old('phone', $editAddress->phone ?? '') }}">
        </div>
      </div>

      <div class="mt-3">
        <label class="block text-sm text-gray-300 mb-2">Address line 1</label>
        <input type="text" name="address_line1" value="{{ old('address_line1', $editAddress->address_line1 ?? '') }}" required>
      </div>

      <div class="mt-3">
        <label class="block text-sm text-gray-300 mb-2">Address line 2</label>
        <input type="text" name="address_line2" value="{{ old('address_line2', $editAddress->address_line2 ?? '') }}">
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mt-3">
        <input type="text" name="city" placeholder="City" value="{{ old('city', $editAddress->city ?? '') }}">
        <input type="text" name="state" placeholder="State" value="{{ old('state', $editAddress->state ?? '') }}">
        <input type="text" name="postal_code" placeholder="Postal code" value="{{ old('postal_code', $editAddress->postal_code ?? '') }}">
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mt-3">
        <input type="text" name="country" placeholder="Country" value="{{ old('country', $editAddress->country ?? '') }}">
        <label class="inline-flex items-center gap-2 mt-2 text-gray-300"><input type="checkbox" name="is_default" value="1" {{ old('is_default', $editAddress->is_default ?? false) ? 'checked' : '' }}> Set as default</label>
      </div>

      <div class="mt-4">
        <button class="px-4 py-2 bg-amber-400 text-black rounded hover:bg-amber-300 font-medium">{{ $editAddress ? 'Update address' : 'Add address' }}</button>
        @if($editAddress)
          <a href="/account?tab=address" class="ml-3 text-sm text-gray-400 hover:text-gray-300">Cancel</a>
        @endif
      </div>
    </form>
  </div>
</div>
