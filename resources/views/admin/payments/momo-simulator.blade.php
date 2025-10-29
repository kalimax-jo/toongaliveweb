@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10 text-gray-900">
    <h1 class="text-2xl font-bold mb-6">MoMo Split Payment Simulator</h1>
    <p class="text-sm text-gray-600 mb-8">
        Use this tool to create a one-line test order, trigger the MoMo payment flow, and immediately apply the split logic (commission, vendor share, cashback, and miles).
        It relies on the <code>MOMO_SIMULATE_SUCCESS</code> flag to fast-forward the callback.
    </p>

    @if(!$simulationEnabled)
        <div class="mb-6 p-4 rounded border border-yellow-300 bg-yellow-50 text-yellow-800 text-sm">
            Simulation mode is currently <strong>disabled</strong>. Set <code>MOMO_SIMULATE_SUCCESS=true</code> in your <code>.env</code> and run
            <code>php artisan config:clear</code> to allow auto-completion of payments.
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded border border-red-300 bg-red-50 text-red-700 px-4 py-3 text-sm">
            <strong class="block font-medium mb-1">Simulation failed:</strong>
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white shadow rounded-lg overflow-hidden mb-10">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="font-semibold text-lg">Create Test Payment</h2>
            <p class="text-sm text-gray-500">Choose a product, quantity, and MSISDN. The simulator will build an order and run the split logic.</p>
        </div>
        <form method="POST" action="{{ route('admin.momo-simulator.run') }}" class="p-6 space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1" for="product_id">Product</label>
                    <select name="product_id" id="product_id" class="w-full rounded border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Select product</option>
                        @foreach ($products as $product)
                            @php
                                $productMeta = [
                                    'price' => (float) $product->price,
                                    'vendor' => $product->vendor?->business_name,
                                    'cashback' => [
                                        'enabled' => (bool) $product->can_have_cashback,
                                        'percentage' => $product->cashback_percentage ? (float) $product->cashback_percentage : null,
                                    ],
                                    'miles' => (bool) $product->can_have_miles,
                                    'commission_rate' => $product->commission_rate ? (float) $product->commission_rate : null,
                                ];
                            @endphp
                            <option value="{{ $product->id }}" data-product='{{ e(json_encode($productMeta)) }}'
                                @selected(old('product_id') == $product->id)>
                                {{ $product->vendor?->business_name ?? 'Vendor '.$product->vendor_id }} — {{ $product->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1" for="quantity">Quantity</label>
                        <input type="number" name="quantity" id="quantity" min="1" max="100" value="{{ old('quantity', 1) }}"
                               class="w-full rounded border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1" for="msisdn">Payer MSISDN</label>
                        <input type="tel" name="msisdn" id="msisdn" value="{{ old('msisdn', '250788123456') }}"
                               class="w-full rounded border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 px-3 py-2" placeholder="2507...">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1" for="customer_id">Customer (optional)</label>
                    <select name="customer_id" id="customer_id" class="w-full rounded border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Use my admin account ({{ auth()->user()->email }})</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>
                                {{ $customer->name }} — {{ $customer->email }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1" for="note">Internal note (optional)</label>
                    <input type="text" name="note" id="note" value="{{ old('note') }}"
                           class="w-full rounded border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 px-3 py-2"
                           placeholder="e.g. Regression test run">
                </div>
            </div>

            <div class="bg-gray-50 border border-dashed border-gray-300 rounded p-4 text-sm text-gray-700" id="product-insights">
                <p class="font-medium mb-1">Product insights</p>
                <p>Select a product to view price, commission, and reward eligibility.</p>
            </div>

            <div class="flex items-center justify-between">
                <p class="text-sm text-gray-500">A single order item will be created, and the payment will auto-complete if simulation mode is enabled.</p>
                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Run Simulation
                </button>
            </div>
        </form>
    </div>

    @if ($result)
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <div>
                    <h2 class="font-semibold text-lg">Simulation Result</h2>
                    <p class="text-sm text-gray-500">{{ $result['message'] ?? 'Review the generated records below.' }}</p>
                </div>
                @if (!empty($result['success']))
                    <span class="inline-flex items-center px-3 py-1 text-xs font-semibold bg-green-100 text-green-700 rounded-full">Success</span>
                @else
                    <span class="inline-flex items-center px-3 py-1 text-xs font-semibold bg-red-100 text-red-700 rounded-full">Warning</span>
                @endif
            </div>
            <div class="p-6 space-y-6 text-sm">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-gray-50 rounded border border-gray-200 p-4">
                        <h3 class="text-xs uppercase tracking-wide text-gray-500 mb-2">Order</h3>
                        <ul class="space-y-1">
                            <li><span class="text-gray-500">Order #</span> <span class="font-medium">{{ $result['data']['order']['order_number'] ?? 'N/A' }}</span></li>
                            <li><span class="text-gray-500">Status</span> <span class="font-medium">{{ $result['data']['order']['payment_status'] ?? 'pending' }}</span></li>
                            <li><span class="text-gray-500">Total</span> <span class="font-medium">{{ number_format($result['data']['order']['total_amount'] ?? 0, 2) }}</span></li>
                        </ul>
                    </div>
                    <div class="bg-gray-50 rounded border border-gray-200 p-4">
                        <h3 class="text-xs uppercase tracking-wide text-gray-500 mb-2">Commission Split</h3>
                        <ul class="space-y-1">
                            <li><span class="text-gray-500">Commission</span> <span class="font-medium">{{ number_format($result['data']['order']['commission_amount'] ?? 0, 2) }}</span></li>
                            <li><span class="text-gray-500">Vendor Share</span> <span class="font-medium text-green-700">{{ number_format($result['data']['order']['vendor_amount'] ?? 0, 2) }}</span></li>
                            <li><span class="text-gray-500">Toonga Net</span> <span class="font-medium text-indigo-600">{{ number_format($result['data']['order']['toonga_amount'] ?? 0, 2) }}</span></li>
                        </ul>
                    </div>
                    <div class="bg-gray-50 rounded border border-gray-200 p-4">
                        <h3 class="text-xs uppercase tracking-wide text-gray-500 mb-2">Rewards</h3>
                        <ul class="space-y-1">
                            <li><span class="text-gray-500">Cashback </span><span class="font-medium">{{ number_format($result['data']['order']['cashback_amount'] ?? 0, 2) }}</span></li>
                            <li><span class="text-gray-500">Miles </span><span class="font-medium">{{ number_format($result['data']['order']['reward_amount'] ?? 0, 2) }}</span></li>
                            <li><span class="text-gray-500">Reward Type</span> <span class="font-medium uppercase">{{ $result['data']['order']['reward_type'] ?? 'none' }}</span></li>
                        </ul>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="border border-gray-200 rounded p-4">
                        <h3 class="text-xs uppercase tracking-wide text-gray-500 mb-3">Primary Payment</h3>
                        <dl class="space-y-2">
                            <div class="flex justify-between">
                                <dt class="text-gray-500">Reference</dt>
                                <dd class="font-medium">{{ $result['data']['payment']['reference_number'] ?? '—' }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-500">External Ref</dt>
                                <dd class="font-medium">{{ $result['data']['payment']['external_reference'] ?? '—' }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-500">Status</dt>
                                <dd class="font-medium text-green-700">{{ $result['data']['payment']['status'] ?? '—' }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-500">Amount</dt>
                                <dd class="font-medium">{{ number_format($result['data']['payment']['amount'] ?? 0, 2) }} {{ $result['data']['payment']['currency'] ?? 'RWF' }}</dd>
                            </div>
                        </dl>
                        @if (!empty($result['data']['payment']['metadata']['cashback_breakdown']))
                            <div class="mt-4">
                                <h4 class="text-xs font-semibold text-gray-500 uppercase mb-2">Cashback Breakdown</h4>
                                <pre class="bg-gray-900 text-gray-100 text-xs rounded p-3 overflow-x-auto">{{ json_encode($result['data']['payment']['metadata']['cashback_breakdown'], JSON_PRETTY_PRINT) }}</pre>
                            </div>
                        @endif
                    </div>
                    <div class="border border-gray-200 rounded p-4 space-y-4">
                        <div>
                            <h3 class="text-xs uppercase tracking-wide text-gray-500 mb-2">Vendor Payment</h3>
                            @if ($result['data']['vendor_payment'])
                                <ul class="text-sm space-y-1">
                                    <li><span class="text-gray-500">ID</span> <span class="font-medium">{{ $result['data']['vendor_payment']['id'] }}</span></li>
                                    <li><span class="text-gray-500">Amount</span> <span class="font-medium text-green-700">{{ number_format($result['data']['vendor_payment']['amount'] ?? 0, 2) }}</span></li>
                                    <li><span class="text-gray-500">Status</span> <span class="font-medium">{{ $result['data']['vendor_payment']['status'] ?? 'pending' }}</span></li>
                                </ul>
                            @else
                                <p class="text-gray-500">No vendor payout record created.</p>
                            @endif
                        </div>
                        <div>
                            <h3 class="text-xs uppercase tracking-wide text-gray-500 mb-2">Cashback Payment</h3>
                            @if ($result['data']['cashback_payment'])
                                <ul class="text-sm space-y-1">
                                    <li><span class="text-gray-500">ID</span> <span class="font-medium">{{ $result['data']['cashback_payment']['id'] }}</span></li>
                                    <li><span class="text-gray-500">Amount</span> <span class="font-medium text-purple-700">{{ number_format($result['data']['cashback_payment']['amount'] ?? 0, 2) }}</span></li>
                                    <li><span class="text-gray-500">Status</span> <span class="font-medium">{{ $result['data']['cashback_payment']['status'] ?? 'pending' }}</span></li>
                                </ul>
                            @else
                                <p class="text-gray-500">No monetary cashback payout generated.</p>
                            @endif
                        </div>
                        <div>
                            <h3 class="text-xs uppercase tracking-wide text-gray-500 mb-2">Miles Payment</h3>
                            @if ($result['data']['miles_payment'])
                                <ul class="text-sm space-y-1">
                                    <li><span class="text-gray-500">ID</span> <span class="font-medium">{{ $result['data']['miles_payment']['id'] }}</span></li>
                                    <li><span class="text-gray-500">Miles</span> <span class="font-medium text-blue-700">{{ number_format($result['data']['miles_payment']['amount'] ?? 0, 0) }}</span></li>
                                    <li><span class="text-gray-500">Status</span> <span class="font-medium">{{ $result['data']['miles_payment']['status'] ?? 'completed' }}</span></li>
                                </ul>
                            @else
                                <p class="text-gray-500">Miles record pending queue processing (run <code>php artisan queue:work</code>).</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const productSelect = document.getElementById('product_id');
    const quantityInput = document.getElementById('quantity');
    const insights = document.getElementById('product-insights');

    const formatCurrency = (value) => new Intl.NumberFormat('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }).format(Number(value || 0));

    const renderInsights = () => {
        const option = productSelect.options[productSelect.selectedIndex];
        const dataset = option ? option.getAttribute('data-product') : null;
        if (!dataset) {
            insights.innerHTML = '<p class="font-medium mb-1">Product insights</p><p>Select a product to view price, commission, and reward eligibility.</p>';
            return;
        }

        const meta = JSON.parse(dataset);
        const quantity = Number(quantityInput.value || 1);
        const total = (meta.price || 0) * quantity;
        const cashbackEnabled = meta.cashback?.enabled;
        const cashbackPct = meta.cashback?.percentage;
        const milesEnabled = Boolean(meta.miles);
        const commissionRate = meta.commission_rate ?? 'Default';

        insights.innerHTML = `
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="font-semibold text-gray-800">${option.text}</p>
                    <p class="text-xs text-gray-500">Vendor: ${meta.vendor || 'N/A'}</p>
                </div>
                <div class="mt-3 sm:mt-0 text-sm text-right">
                    <p class="text-gray-500">Unit price</p>
                    <p class="font-medium">${formatCurrency(meta.price)} ${meta.currency || 'RWF'}</p>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-4 text-xs uppercase tracking-wide text-gray-500">
                <div class="bg-white border border-gray-200 rounded p-3">
                    <p class="text-gray-500">Estimated Total</p>
                    <p class="text-lg font-semibold text-gray-900">${formatCurrency(total)}</p>
                </div>
                <div class="bg-white border border-gray-200 rounded p-3">
                    <p class="text-gray-500">Cashback</p>
                    <p class="text-sm font-semibold ${cashbackEnabled ? 'text-purple-700' : 'text-gray-400'}">
                        ${cashbackEnabled ? (cashbackPct ? cashbackPct + '% per line' : 'Enabled (default %)') : 'Disabled'}
                    </p>
                </div>
                <div class="bg-white border border-gray-200 rounded p-3">
                    <p class="text-gray-500">Miles</p>
                    <p class="text-sm font-semibold ${milesEnabled ? 'text-blue-600' : 'text-gray-400'}">
                        ${milesEnabled ? 'Enabled' : 'Disabled'}
                    </p>
                </div>
            </div>
            <p class="mt-3 text-xs text-gray-500">Commission rate: <span class="font-semibold text-gray-700">${commissionRate === 'Default' ? 'Vendor / setting default' : commissionRate + '%'}</span></p>
        `;
    };

    productSelect.addEventListener('change', renderInsights);
    quantityInput.addEventListener('input', renderInsights);

    renderInsights();
});
</script>
@endpush
