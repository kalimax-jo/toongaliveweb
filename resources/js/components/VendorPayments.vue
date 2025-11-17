<template>
  <VendorLayout pageTitle="Payments & Payouts" pageDescription="Track disbursements, pending payouts, and commissions">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
      <div class="bg-white rounded-lg shadow-sm p-5 border border-gray-200">
        <p class="text-sm text-gray-500">Total Received</p>
        <p class="text-2xl font-semibold text-gray-900 mt-2">{{ formatCurrency(summary.total_received) }}</p>
      </div>
      <div class="bg-white rounded-lg shadow-sm p-5 border border-gray-200">
        <p class="text-sm text-gray-500">Pending / Processing</p>
        <p class="text-2xl font-semibold text-amber-600 mt-2">{{ formatCurrency(summary.pending_amount) }}</p>
      </div>
      <div class="bg-white rounded-lg shadow-sm p-5 border border-gray-200">
        <p class="text-sm text-gray-500">Last Completed Payout</p>
        <p class="text-lg font-medium text-gray-900 mt-2">{{ summary.last_payout_at ? formatDate(summary.last_payout_at) : '—' }}</p>
      </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
      <div class="p-5 border-b border-gray-100 flex flex-col lg:flex-row gap-4 lg:items-center lg:justify-between">
        <div class="flex flex-col sm:flex-row gap-3 flex-1">
          <input
            v-model="filters.search"
            @keyup.enter="applyFilters"
            type="search"
            placeholder="Search reference or notes"
            class="w-full sm:max-w-xs px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
          />
          <select v-model="filters.status" class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm" @change="applyFilters">
            <option value="all">All Statuses</option>
            <option value="completed">Completed</option>
            <option value="pending">Pending</option>
            <option value="processing">Processing</option>
            <option value="failed">Failed</option>
            <option value="cancelled">Cancelled</option>
          </select>
          <select v-model="filters.type" class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm" @change="applyFilters">
            <option value="all">All Types</option>
            <option value="vendor_share">My Payment</option>
            <option value="commission">Toonga Commission</option>
          </select>
        </div>
          <div class="flex flex-wrap gap-2">
            <button @click="download('payments')" class="inline-flex items-center px-4 py-2 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50">
              Download CSV
            </button>
          </div>
      </div>

      <div v-if="loading" class="p-10 text-center text-gray-500">Loading payments…</div>

      <div v-else class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Reference</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Type</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Amount</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Status</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Method</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Completed</th>
              <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500">Details</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 text-sm bg-white">
            <tr v-for="payment in payments" :key="payment.id" class="hover:bg-gray-50">
              <td class="px-4 py-3 font-medium text-gray-900">{{ payment.reference }}</td>
              <td class="px-4 py-3 uppercase tracking-wide text-xs text-gray-600">{{ typeLabel(payment.type) }}</td>
              <td class="px-4 py-3 font-semibold text-gray-900">{{ formatCurrency(payment.amount) }}</td>
              <td class="px-4 py-3">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium" :class="statusClass(payment.status)">
                  {{ statusLabel(payment.status) }}
                </span>
              </td>
              <td class="px-4 py-3 text-gray-600">{{ payment.method ? payment.method.replace('_',' ') : '—' }}</td>
              <td class="px-4 py-3 text-gray-600">{{ payment.completed_at ? formatDate(payment.completed_at) : formatDate(payment.created_at) }}</td>
              <td class="px-4 py-3 text-right">
                <button
                  class="inline-flex items-center rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50"
                  @click="openPaymentDetails(payment)"
                >
                  <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12s-3.75 6.75-9.75 6.75S2.25 12 2.25 12zM12 15a3 3 0 100-6 3 3 0 000 6z" />
                  </svg>
                  <span class="sr-only">View details</span>
                </button>
              </td>
            </tr>
            <tr v-if="payments.length === 0">
              <td colspan="7" class="px-4 py-12 text-center text-gray-500">No payments found for the selected filters.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="p-4 border-t border-gray-100 flex flex-col sm:flex-row gap-2 sm:items-center sm:justify-between">
        <div class="text-sm text-gray-500">Page {{ pagination.page }} of {{ pagination.lastPage }} &middot; {{ pagination.total }} records</div>
        <div class="flex items-center gap-2">
          <button @click="changePage(pagination.page - 1)" :disabled="pagination.page === 1" class="px-3 py-1.5 rounded border text-sm"
            :class="pagination.page === 1 ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'border-gray-300 text-gray-700 hover:bg-gray-50'">
            Previous
          </button>
          <button @click="changePage(pagination.page + 1)" :disabled="pagination.page === pagination.lastPage" class="px-3 py-1.5 rounded border text-sm"
            :class="pagination.page === pagination.lastPage ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'border-gray-300 text-gray-700 hover:bg-gray-50'">
            Next
          </button>
        </div>
      </div>
    </div>

    <transition name="fade">
      <div
        v-if="showDetailModal"
        class="fixed inset-0 z-50 flex items-start justify-center bg-gray-900/70 px-4 py-10"
        role="dialog"
        aria-modal="true"
        @click.self="closePaymentDetails"
      >
        <div class="w-full max-w-3xl rounded-2xl bg-white shadow-2xl overflow-hidden">
          <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
            <div>
              <p class="text-xs uppercase tracking-[0.35em] text-gray-400">Payment reference</p>
              <p class="text-lg font-semibold text-gray-900">
                {{ selectedPayment?.reference || 'Payment details' }}
              </p>
            </div>
            <button class="rounded-full p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100" @click="closePaymentDetails">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
          <div class="space-y-6 px-6 py-6" v-if="selectedPayment">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div class="rounded-2xl border border-gray-100 p-4">
                <p class="text-xs uppercase tracking-[0.35em] text-gray-400">Amount</p>
                <p class="mt-2 text-2xl font-semibold text-gray-900">
                  {{ formatCurrency(selectedPayment.amount, selectedPayment.currency) }}
                </p>
                <p class="text-xs text-gray-500 mt-1">{{ typeLabel(selectedPayment.type) }}</p>
              </div>
              <div class="rounded-2xl border border-gray-100 p-4">
                <p class="text-xs uppercase tracking-[0.35em] text-gray-400">Status</p>
                <p class="mt-2 text-base font-semibold text-gray-900">{{ statusLabel(selectedPayment.status) }}</p>
                <p class="text-xs text-gray-500 mt-1">
                  {{ selectedPayment.completed_at ? `Completed on ${formatDate(selectedPayment.completed_at)}` : `Created on ${formatDate(selectedPayment.created_at)}` }}
                </p>
              </div>
            </div>
            <div class="rounded-2xl border border-amber-100 p-5 space-y-4">
              <div>
                <p class="text-xs uppercase tracking-[0.35em] text-amber-500/80">Toonga split</p>
                <p class="text-sm text-gray-600">
                  Showing the original commission applied to this product and what remains for you.
                </p>
              </div>
              <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-xl bg-gray-50 p-4">
                  <p class="text-xs uppercase tracking-[0.35em] text-gray-500">Toonga commission</p>
                  <p class="mt-2 text-xl font-semibold text-gray-900">{{ formatPercent(detailShare.toongaRate) }}</p>
                  <p v-if="detailShare.toongaAmount !== null" class="text-sm text-gray-600">
                    {{ formatCurrency(detailShare.toongaAmount, selectedPayment.currency) }}
                  </p>
                  <p v-else class="text-xs text-gray-400">Amount calculated from payment data</p>
                </div>
                <div class="rounded-xl bg-gray-50 p-4">
                  <p class="text-xs uppercase tracking-[0.35em] text-gray-500">Your share</p>
                  <p class="mt-2 text-xl font-semibold text-gray-900">{{ formatPercent(detailShare.vendorRate) }}</p>
                  <p v-if="detailShare.vendorAmount !== null" class="text-sm text-gray-600">
                    {{ formatCurrency(detailShare.vendorAmount, selectedPayment.currency) }}
                  </p>
                  <p v-else class="text-xs text-gray-400">Amount calculated from payment data</p>
                </div>
              </div>
              <div class="space-y-1 text-xs text-gray-500">
                <p v-if="detailShare.orderTotal !== null">
                  Based on order value of {{ formatCurrency(detailShare.orderTotal, selectedPayment.currency) }}.
                </p>
                <p v-if="detailShare.cashbackRate">
                  Cashback funded from Toonga share: {{ formatPercent(detailShare.cashbackRate) }}.
                </p>
                <p v-if="selectedPayment.description">{{ selectedPayment.description }}</p>
              </div>
            </div>
          </div>
          <div v-else class="px-6 py-10 text-center text-sm text-gray-500">Select a payment to view details.</div>
        </div>
      </div>
    </transition>
  </VendorLayout>
</template>

<script>
import axios from 'axios'
import VendorLayout from './VendorLayout.vue'

export default {
  name: 'VendorPayments',
  components: { VendorLayout },
  data() {
    return {
      payments: [],
      loading: false,
      summary: {
        total_received: 0,
        pending_amount: 0,
        last_payout_at: null,
      },
      filters: {
        status: 'all',
        type: 'all',
        search: '',
      },
      pagination: {
        page: 1,
        perPage: 15,
        lastPage: 1,
        total: 0,
      },
      showDetailModal: false,
      selectedPayment: null,
    }
  },
  mounted() {
    this.fetchPayments()
  },
  methods: {
    async fetchPayments() {
      this.loading = true
      try {
        const { data } = await axios.get('/api/vendor/payments', {
          params: {
            page: this.pagination.page,
            per_page: this.pagination.perPage,
            status: this.filters.status,
            type: this.filters.type,
            search: this.filters.search,
          },
          withCredentials: true,
        })
        this.summary = data.summary || this.summary
        const payload = data.payments
        if (payload && Array.isArray(payload.data)) {
          this.payments = payload.data
          this.pagination.lastPage = payload.last_page || 1
          this.pagination.total = payload.total || this.payments.length
          this.pagination.perPage = payload.per_page || this.pagination.perPage
        } else {
          this.payments = Array.isArray(payload) ? payload : []
          this.pagination.lastPage = 1
          this.pagination.total = this.payments.length
        }
      } catch (error) {
        console.error('Failed to load payments', error)
        this.payments = []
      } finally {
        this.loading = false
      }
    },
    applyFilters() {
      this.pagination.page = 1
      this.fetchPayments()
    },
    changePage(page) {
      if (page < 1 || page > this.pagination.lastPage) return
      this.pagination.page = page
      this.fetchPayments()
    },
    download(type) {
      window.location.href = `/api/vendor/reports/download?type=${type}`
    },
    formatCurrency(value, currency = 'RWF') {
      const amount = Number(value || 0)
      const label = currency || 'RWF'
      return `${label} ${amount.toLocaleString()}`
    },
    formatDate(date) {
      if (!date) return '—'
      const d = new Date(date)
      return isNaN(d.getTime()) ? '—' : d.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
    },
    statusLabel(status) {
      const map = {
        completed: 'Completed',
        pending: 'Pending',
        processing: 'Processing',
        failed: 'Failed',
        cancelled: 'Cancelled',
      }
      const key = String(status || '').toLowerCase()
      return map[key] || key || 'Unknown'
    },
    statusClass(status) {
      const key = String(status || '').toLowerCase()
      return {
        'bg-green-100 text-green-800': key === 'completed',
        'bg-yellow-100 text-yellow-800': key === 'pending' || key === 'processing',
        'bg-red-100 text-red-800': key === 'failed' || key === 'cancelled',
        'bg-gray-100 text-gray-800': !key,
      }
    },
    typeLabel(type) {
      const key = String(type || '').toLowerCase()
      if (key === 'vendor_share') return 'My Payment'
      if (key === 'commission') return 'Toonga Commission'
      return key ? key.replace('_', ' ') : 'Payment'
    },
    openPaymentDetails(payment) {
      this.selectedPayment = payment ? { ...payment } : null
      this.showDetailModal = true
    },
    closePaymentDetails() {
      this.showDetailModal = false
      this.selectedPayment = null
    },
    formatPercent(value) {
      if (value === null || value === undefined) return '—'
      const num = Number(value)
      if (!isFinite(num)) return '—'
      return `${num.toFixed(num % 1 === 0 ? 0 : 1)}%`
    },
    normalizeMetadata(metadata) {
      if (!metadata) return {}
      if (typeof metadata === 'string') {
        try {
          const parsed = JSON.parse(metadata)
          return parsed && typeof parsed === 'object' ? parsed : {}
        } catch (error) {
          return {}
        }
      }
      return typeof metadata === 'object' ? metadata : {}
    },
    normalizePercent(value) {
      if (value === null || value === undefined) return null
      if (typeof value === 'string') {
        const cleaned = value.replace('%', '').trim()
        if (cleaned === '') return null
        value = Number(cleaned)
      }
      const num = Number(value)
      if (!isFinite(num)) return null
      if (num > 0 && num <= 1) {
        return +(num * 100).toFixed(2)
      }
      return +num.toFixed(2)
    },
    shareBreakdown(payment) {
      if (!payment) {
        return {
          toongaRate: 0,
          vendorRate: 0,
          toongaAmount: null,
          vendorAmount: null,
          orderTotal: null,
          cashbackRate: null,
        }
      }
      const meta = this.normalizeMetadata(payment.metadata)
      const toongaRate =
        this.normalizePercent(
          meta.commission_rate ??
            meta.toonga_rate ??
            meta.platform_rate ??
            meta.platform_share ??
            meta.platform_percentage ??
            meta.toonga_percent
        ) ?? 0
      let vendorRate = this.normalizePercent(meta.vendor_rate)
      if (vendorRate === null) {
        vendorRate = Math.max(0, +(100 - toongaRate).toFixed(2))
      }

      const vendorAmountMeta = meta.vendor_amount ?? meta.vendor_share_amount
      const toongaAmountMeta = meta.toonga_amount_net ?? meta.commission_amount ?? meta.toonga_amount
      let orderTotal =
        meta.order_total ??
        meta.order_amount ??
        meta.total_amount ??
        meta.gross_amount ??
        meta.source_amount ??
        (vendorAmountMeta !== undefined && toongaAmountMeta !== undefined
          ? Number(vendorAmountMeta) + Number(toongaAmountMeta)
          : null)
      orderTotal = orderTotal !== null && orderTotal !== undefined ? Number(orderTotal) : null

      const computeShareAmount = (rate, fallback) => {
        if (fallback !== undefined && fallback !== null) return Number(fallback)
        if (orderTotal !== null && rate !== null) {
          return (orderTotal * rate) / 100
        }
        return null
      }

      const vendorAmount =
        computeShareAmount(vendorRate, vendorAmountMeta !== undefined ? vendorAmountMeta : payment.type === 'vendor_share' ? payment.amount : null) ??
        null
      const toongaAmount =
        computeShareAmount(
          toongaRate,
          toongaAmountMeta !== undefined ? toongaAmountMeta : payment.type === 'commission' ? payment.amount : null
        ) ?? null

      const cashbackRate =
        this.normalizePercent(meta.cashback_percentage ?? meta.cashback_rate ?? meta.cashback_share) ??
        (meta.cashback_amount && orderTotal
          ? this.normalizePercent(Number(meta.cashback_amount) / Number(orderTotal))
          : null)

      return {
        toongaRate,
        vendorRate,
        toongaAmount,
        vendorAmount,
        orderTotal,
        cashbackRate,
      }
    },
  },
  computed: {
    detailShare() {
      return this.shareBreakdown(this.selectedPayment)
    },
  },
}
</script>
