<template>
  <admin-layout
    page-title="Payment Testing"
    page-description="Test MTN MoMo collection + disbursement using live credentials"
    active-page="Payment Testing"
  >
    <div class="max-w-5xl mx-auto space-y-6">
      <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
        <strong>Warning:</strong> This page will hit the live MTN MoMo APIs using your current
        <code>.env</code> credentials. Only use real numbers and approved test amounts.
      </div>

      <div class="grid gap-6 lg:grid-cols-2">
        <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 space-y-4">
          <div>
            <h2 class="text-lg font-semibold text-gray-900">Collection (Request to Pay)</h2>
            <p class="text-xs text-gray-500">Ask a customer to approve payment on their phone.</p>
          </div>
          <div class="grid gap-3">
            <label class="text-xs font-semibold text-gray-700">Amount ({{ currency }})</label>
            <input v-model="collection.amount" type="number" min="1" step="1" class="rounded-md border-gray-300 px-3 py-2 text-sm">
          </div>
          <div class="grid gap-3">
            <label class="text-xs font-semibold text-gray-700">Customer MSISDN</label>
            <input v-model="collection.msisdn" type="tel" placeholder="2507xxxxxxxx" class="rounded-md border-gray-300 px-3 py-2 text-sm">
          </div>
          <div class="grid gap-3">
            <label class="text-xs font-semibold text-gray-700">External ID (optional)</label>
            <input v-model="collection.externalId" type="text" placeholder="ORDER-123" class="rounded-md border-gray-300 px-3 py-2 text-sm">
          </div>
          <button
            type="button"
            class="w-full rounded-md bg-emerald-500 py-2 text-sm font-semibold text-white hover:bg-emerald-600 disabled:opacity-60"
            :disabled="collection.loading"
            @click="sendCollection"
          >
            {{ collection.loading ? 'Sending...' : 'Send Request to Pay' }}
          </button>
          <pre class="min-h-[120px] rounded-lg bg-gray-900 p-3 text-xs text-gray-100 overflow-x-auto">{{ collection.output }}</pre>
          <div class="grid gap-3">
            <label class="text-xs font-semibold text-gray-700">Check Status (reference ID)</label>
            <div class="flex gap-2">
              <input v-model="collection.statusRef" type="text" class="flex-1 rounded-md border-gray-300 px-3 py-2 text-sm" placeholder="UUID">
              <button type="button" class="rounded-md bg-gray-800 px-3 text-sm font-semibold text-white" @click="checkCollectionStatus">
                Check
              </button>
            </div>
          </div>
          <pre class="min-h-[120px] rounded-lg bg-gray-900 p-3 text-xs text-gray-100 overflow-x-auto">{{ collection.statusOutput }}</pre>
        </section>

        <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 space-y-4">
          <div>
            <h2 class="text-lg font-semibold text-gray-900">Disbursement (Transfer)</h2>
            <p class="text-xs text-gray-500">Send payout to a vendor or customer.</p>
          </div>
          <div class="grid gap-3">
            <label class="text-xs font-semibold text-gray-700">Amount ({{ currency }})</label>
            <input v-model="disbursement.amount" type="number" min="1" step="1" class="rounded-md border-gray-300 px-3 py-2 text-sm">
          </div>
          <div class="grid gap-3">
            <label class="text-xs font-semibold text-gray-700">Payee MSISDN</label>
            <input v-model="disbursement.msisdn" type="tel" placeholder="2507xxxxxxxx" class="rounded-md border-gray-300 px-3 py-2 text-sm">
          </div>
          <div class="grid gap-3">
            <label class="text-xs font-semibold text-gray-700">External ID (optional)</label>
            <input v-model="disbursement.externalId" type="text" placeholder="PAYOUT-123" class="rounded-md border-gray-300 px-3 py-2 text-sm">
          </div>
          <div class="grid gap-3">
            <label class="text-xs font-semibold text-gray-700">Payer Message (optional)</label>
            <input v-model="disbursement.payerMessage" type="text" placeholder="Toonga payout test" class="rounded-md border-gray-300 px-3 py-2 text-sm">
          </div>
          <div class="grid gap-3">
            <label class="text-xs font-semibold text-gray-700">Payee Note (optional)</label>
            <input v-model="disbursement.payeeNote" type="text" placeholder="Toonga payout" class="rounded-md border-gray-300 px-3 py-2 text-sm">
          </div>
          <button
            type="button"
            class="w-full rounded-md bg-indigo-600 py-2 text-sm font-semibold text-white hover:bg-indigo-700 disabled:opacity-60"
            :disabled="disbursement.loading"
            @click="sendDisbursement"
          >
            {{ disbursement.loading ? 'Sending...' : 'Send Transfer' }}
          </button>
          <pre class="min-h-[120px] rounded-lg bg-gray-900 p-3 text-xs text-gray-100 overflow-x-auto">{{ disbursement.output }}</pre>
          <div class="grid gap-3">
            <label class="text-xs font-semibold text-gray-700">Check Status (reference ID)</label>
            <div class="flex gap-2">
              <input v-model="disbursement.statusRef" type="text" class="flex-1 rounded-md border-gray-300 px-3 py-2 text-sm" placeholder="UUID">
              <button type="button" class="rounded-md bg-gray-800 px-3 text-sm font-semibold text-white" @click="checkDisbursementStatus">
                Check
              </button>
            </div>
          </div>
          <pre class="min-h-[120px] rounded-lg bg-gray-900 p-3 text-xs text-gray-100 overflow-x-auto">{{ disbursement.statusOutput }}</pre>
        </section>
      </div>

      <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 space-y-4">
        <div>
          <h2 class="text-lg font-semibold text-gray-900">Auth Token (optional)</h2>
          <p class="text-xs text-gray-500">Fetch the OAuth token for collection or disbursement.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
          <select v-model="token.channel" class="rounded-md border-gray-300 px-3 py-2 text-sm">
            <option value="collection">Collection</option>
            <option value="disbursement">Disbursement</option>
          </select>
          <button
            type="button"
            class="rounded-md bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800 disabled:opacity-60"
            :disabled="token.loading"
            @click="fetchToken"
          >
            {{ token.loading ? 'Loading...' : 'Fetch Token' }}
          </button>
        </div>
        <textarea class="w-full min-h-[120px] rounded-md border border-gray-200 bg-gray-50 p-3 text-xs" readonly>{{ token.output }}</textarea>
      </section>
    </div>
  </admin-layout>
</template>

<script>
export default {
  name: 'PaymentTesting',
  data() {
    return {
      currency: window?.__MOMO_CURRENCY__ || 'RWF',
      collection: {
        amount: 100,
        msisdn: '',
        externalId: '',
        output: '',
        statusRef: '',
        statusOutput: '',
        loading: false
      },
      disbursement: {
        amount: 100,
        msisdn: '',
        externalId: '',
        payerMessage: '',
        payeeNote: '',
        output: '',
        statusRef: '',
        statusOutput: '',
        loading: false
      },
      token: {
        channel: 'collection',
        output: '',
        loading: false
      }
    }
  },
  methods: {
    async postJson(url, payload) {
      const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      const res = await fetch(url, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': csrf
        },
        body: JSON.stringify(payload)
      })
      const text = await res.text()
      let body = {}
      try {
        body = text ? JSON.parse(text) : {}
      } catch (e) {
        body = { status: res.status, error: text || 'Request failed' }
      }
      if (!res.ok) {
        throw body
      }
      return body
    },
    pretty(data) {
      return JSON.stringify(data, null, 2)
    },
    async fetchToken() {
      this.token.loading = true
      this.token.output = 'Loading...'
      try {
        const data = await this.postJson('/admin/tools/momo-test/token', { channel: this.token.channel })
        this.token.output = this.pretty(data)
      } catch (err) {
        this.token.output = this.pretty(err)
      } finally {
        this.token.loading = false
      }
    },
    async sendCollection() {
      this.collection.loading = true
      this.collection.output = 'Loading...'
      try {
        const data = await this.postJson('/admin/tools/momo-test/request', {
          amount: this.collection.amount,
          msisdn: this.collection.msisdn,
          external_id: this.collection.externalId
        })
        this.collection.output = this.pretty(data)
        this.collection.statusRef = data.reference_id || ''
      } catch (err) {
        this.collection.output = this.pretty(err)
      } finally {
        this.collection.loading = false
      }
    },
    async checkCollectionStatus() {
      this.collection.statusOutput = 'Loading...'
      try {
        const data = await this.postJson('/admin/tools/momo-test/status', {
          reference_id: this.collection.statusRef
        })
        this.collection.statusOutput = this.pretty(data)
      } catch (err) {
        this.collection.statusOutput = this.pretty(err)
      }
    },
    async sendDisbursement() {
      this.disbursement.loading = true
      this.disbursement.output = 'Loading...'
      try {
        const data = await this.postJson('/admin/tools/momo-test/disbursement', {
          amount: this.disbursement.amount,
          msisdn: this.disbursement.msisdn,
          external_id: this.disbursement.externalId,
          payer_message: this.disbursement.payerMessage,
          payee_note: this.disbursement.payeeNote
        })
        this.disbursement.output = this.pretty(data)
        this.disbursement.statusRef = data.reference_id || ''
      } catch (err) {
        this.disbursement.output = this.pretty(err)
      } finally {
        this.disbursement.loading = false
      }
    },
    async checkDisbursementStatus() {
      this.disbursement.statusOutput = 'Loading...'
      try {
        const data = await this.postJson('/admin/tools/momo-test/disbursement/status', {
          reference_id: this.disbursement.statusRef
        })
        this.disbursement.statusOutput = this.pretty(data)
      } catch (err) {
        this.disbursement.statusOutput = this.pretty(err)
      }
    }
  }
}
</script>
