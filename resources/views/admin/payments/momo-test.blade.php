@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10 text-gray-900">
    <h1 class="text-2xl font-bold mb-6">MTN MoMo Sandbox Tester</h1>

    <div class="grid gap-6">
        <div class="bg-white rounded shadow overflow-hidden">
            <div class="px-6 py-4 border-b">
                <h2 class="font-semibold">1. Fetch OAuth Token</h2>
                <p class="text-sm text-gray-500">Request a collection or disbursement token using the credentials defined in <code>.env</code>.</p>
            </div>
            <div class="p-6 space-y-4">
                <div class="flex items-center gap-3">
                    <label class="text-sm font-medium">Channel</label>
                    <select id="token-channel" class="rounded border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 px-3 py-2">
                        <option value="collection">Collection</option>
                        <option value="disbursement">Disbursement</option>
                    </select>
                    <button id="token-button" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-500 text-sm">Fetch Token</button>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Token</label>
                    <textarea id="token-output" class="mt-1 w-full h-24 rounded border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 text-xs" readonly></textarea>
                </div>
            </div>
        </div>

        <div class="bg-white rounded shadow overflow-hidden">
            <div class="px-6 py-4 border-b">
                <h2 class="font-semibold">2. Send Request to Pay</h2>
                <p class="text-sm text-gray-500">Trigger a sandbox payment request. Approve it via the MTN Developer Portal or the simulated flow.</p>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Amount</label>
                        <input id="rtp-amount" type="number" min="1" step="1" value="1000" class="mt-1 w-full rounded border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">MSISDN</label>
                        <input id="rtp-msisdn" type="tel" value="250788123456" class="mt-1 w-full rounded border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">External ID (optional)</label>
                        <input id="rtp-external-id" type="text" placeholder="TEST-..." class="mt-1 w-full rounded border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 px-3 py-2">
                    </div>
                </div>
                <button id="rtp-button" class="px-4 py-2 bg-yellow-400 rounded font-medium hover:bg-yellow-300">Send Request to Pay</button>
                <div id="rtp-result" class="space-y-2 text-sm"></div>
            </div>
        </div>

        <div class="bg-white rounded shadow overflow-hidden">
            <div class="px-6 py-4 border-b">
                <h2 class="font-semibold">3. Check Request Status</h2>
                <p class="text-sm text-gray-500">Inspect the status of a previously generated reference ID.</p>
            </div>
            <div class="p-6 space-y-4">
                <div class="flex flex-col md:flex-row md:items-center gap-3">
                    <input id="status-reference" type="text" class="flex-1 rounded border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 px-3 py-2" placeholder="Reference UUID">
                    <button id="status-button" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-500 text-sm">Check Status</button>
                </div>
                <pre id="status-output" class="bg-gray-900 text-gray-100 text-xs rounded p-4 overflow-x-auto"></pre>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const tokenBtn = document.getElementById('token-button');
    const tokenChannel = document.getElementById('token-channel');
    const tokenOutput = document.getElementById('token-output');

    const rtpBtn = document.getElementById('rtp-button');
    const rtpAmount = document.getElementById('rtp-amount');
    const rtpMsisdn = document.getElementById('rtp-msisdn');
    const rtpExternal = document.getElementById('rtp-external-id');
    const rtpResult = document.getElementById('rtp-result');

    const statusInput = document.getElementById('status-reference');
    const statusBtn = document.getElementById('status-button');
    const statusOutput = document.getElementById('status-output');

    const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    tokenBtn.addEventListener('click', async () => {
        tokenBtn.disabled = true;
        tokenOutput.value = 'Fetching token...';
        try {
            const res = await fetch("{{ route('admin.momo-test.token') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({ channel: tokenChannel.value })
            });
            const data = await res.json();
            if (!res.ok) throw data;
            tokenOutput.value = data.token ?? 'No token returned';
        } catch (error) {
            tokenOutput.value = (error?.message) ? `Error: ${error.message}` : 'Request failed';
        } finally {
            tokenBtn.disabled = false;
        }
    });

    rtpBtn.addEventListener('click', async () => {
        rtpBtn.disabled = true;
        rtpResult.innerHTML = '<div class="text-sm text-gray-600">Sending request...</div>';
        try {
            const payload = {
                amount: Number(rtpAmount.value || 0),
                msisdn: rtpMsisdn.value.trim(),
                external_id: rtpExternal.value.trim() || null,
            };
            const res = await fetch("{{ route('admin.momo-test.request') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if (!res.ok) throw data;
            const ref = data.reference_id;
            statusInput.value = ref;
            rtpResult.innerHTML = `
                <div class="text-green-700 bg-green-50 border border-green-200 rounded px-3 py-2">
                    Request accepted (HTTP ${data.status_code}). Reference ID:<br>
                    <code class="text-xs">${ref}</code>
                </div>
            `;
        } catch (error) {
            const msg = error?.errors ? Object.values(error.errors).flat().join(' ') : (error?.message || 'Request failed.');
            rtpResult.innerHTML = `<div class="text-red-700 bg-red-50 border border-red-200 rounded px-3 py-2">Error: ${msg}</div>`;
        } finally {
            rtpBtn.disabled = false;
        }
    });

    statusBtn.addEventListener('click', async () => {
        statusBtn.disabled = true;
        statusOutput.textContent = 'Fetching status...';
        try {
            const res = await fetch("{{ route('admin.momo-test.status') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({
                    reference_id: statusInput.value.trim(),
                }),
            });
            const data = await res.json();
            if (!res.ok) throw data;
            statusOutput.textContent = JSON.stringify(data, null, 2);
        } catch (error) {
            const msg = error?.errors ? Object.values(error.errors).flat().join(' ') : (error?.message || 'Status request failed.');
            statusOutput.textContent = msg;
        } finally {
            statusBtn.disabled = false;
        }
    });
});
</script>
@endpush
