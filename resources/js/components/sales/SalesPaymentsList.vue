<template>
  <SalesLayout pageTitle="Payments" pageDescription="Vendor payouts, cashback, commission and miles at a glance">
    <div class="space-y-8">
      <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <article
          v-for="card in statCards"
          :key="card.label"
          class="rounded-2xl border border-slate-200 bg-white p-5 flex items-start justify-between shadow-sm"
        >
          <div>
            <p class="text-xs uppercase tracking-wide text-slate-500">{{ card.label }}</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900">
              {{ card.type === 'miles' ? formatNumber(card.value) + ' mi' : formatCurrency(card.value) }}
            </p>
            <p class="text-xs text-slate-500 mt-1">{{ card.helper }}</p>
          </div>
          <div :class="['p-3 rounded-xl', card.accent]">
            <component :is="card.icon" class="w-6 h-6" />
          </div>
        </article>
      </section>

      <section class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm flex flex-col sm:flex-row gap-6 items-start">
        <div class="flex-1">
          <p class="text-xs uppercase tracking-wide text-slate-500">Miles vault</p>
          <p class="mt-2 text-3xl font-semibold text-slate-900">{{ formatNumber(miles.available) }} miles</p>
          <p class="text-sm text-slate-500">≈ {{ formatCurrency(miles.cash_value) }} redeemable value</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full sm:w-auto">
          <div class="rounded-xl border border-slate-200 p-4">
            <p class="text-xs uppercase tracking-wide text-slate-400">Conversion</p>
            <p class="text-sm font-semibold text-slate-900 mt-1">1 mile ≈ {{ formatCurrency(miles.rate) }}</p>
          </div>
          <div class="rounded-xl border border-slate-200 p-4">
            <p class="text-xs uppercase tracking-wide text-slate-400">Cash equivalent</p>
            <p class="text-sm font-semibold text-slate-900 mt-1">{{ formatCurrency(miles.available * miles.rate) }}</p>
          </div>
        </div>
      </section>

      <section class="bg-white border border-slate-200 rounded-2xl p-5 space-y-4 shadow-sm">
        <div class="flex flex-col lg:flex-row gap-4">
          <div class="relative flex-1">
            <input
              v-model="filters.search"
              @keyup.enter="applyFilters"
              type="search"
              placeholder="Search reference, note or external reference"
              class="w-full rounded-2xl border border-slate-200 py-2.5 pl-10 pr-4 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
            />
            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
            </svg>
          </div>
          <div class="flex flex-wrap gap-3">
            <select v-model="filters.status" class="rounded-2xl border border-slate-200 px-3 py-2 text-sm" @change="applyFilters">
              <option value="all">Status: All</option>
              <option value="pending">Pending</option>
              <option value="processing">Processing</option>
              <option value="completed">Completed</option>
              <option value="failed">Failed</option>
              <option value="cancelled">Cancelled</option>
            </select>
            <select v-model="filters.type" class="rounded-2xl border border-slate-200 px-3 py-2 text-sm" @change="applyFilters">
              <option value="all">Type: All</option>
              <option value="vendor_share">Vendor share</option>
              <option value="commission">Commission</option>
              <option value="cashback">Cashback</option>
              <option value="order">Order payment</option>
            </select>
            <button @click="resetFilters" class="px-4 py-2 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50">
              Reset
            </button>
          </div>
        </div>
      </section>

      <section class="bg-white border border-slate-200 rounded-2xl shadow-sm">
        <div class="p-5 border-b border-slate-100 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <p class="text-sm font-semibold text-slate-900">Payments ledger</p>
            <p class="text-xs text-slate-500">Tracking page {{ pagination.page }} of {{ pagination.lastPage }}</p>
          </div>
          <div class="text-sm text-slate-500">
            {{ formatNumber(pagination.total) }} rows
          </div>
        </div>
        <div v-if="loading" class="p-10 text-center text-slate-500 text-sm">Loading payments…</div>
        <div v-else class="overflow-x-auto">
          <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
              <tr>
                <th class="px-4 py-3 text-left font-semibold text-slate-500 uppercase text-xs">Reference</th>
                <th class="px-4 py-3 text-left font-semibold text-slate-500 uppercase text-xs">Type</th>
                <th class="px-4 py-3 text-left font-semibold text-slate-500 uppercase text-xs">Amount</th>
                <th class="px-4 py-3 text-left font-semibold text-slate-500 uppercase text-xs">Status</th>
                <th class="px-4 py-3 text-left font-semibold text-slate-500 uppercase text-xs">Completed</th>
                <th class="px-4 py-3 text-left font-semibold text-slate-500 uppercase text-xs text-right">Details</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr v-for="payment in payments" :key="payment.id" class="hover:bg-slate-50 transition-colors">
                <td class="px-4 py-3">
                  <p class="font-semibold text-slate-900">{{ payment.reference_number }}</p>
                  <p class="text-xs text-slate-500">{{ payment.description || 'No description' }}</p>
                </td>
                <td class="px-4 py-3">
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium border" :class="typeBadgeClass(payment.payment_type)">
                    {{ typeLabel(payment.payment_type) }}
                  </span>
                </td>
                <td class="px-4 py-3 font-semibold text-slate-900">{{ formatCurrency(payment.amount) }}</td>
                <td class="px-4 py-3">
                  <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold" :class="statusBadgeClass(payment.status)">
                    {{ statusLabel(payment.status) }}
                  </span>
                </td>
                <td class="px-4 py-3 text-slate-600">{{ formatDate(payment.completed_at) }}</td>
                <td class="px-4 py-3 text-right">
                  <button
                    @click="viewPaymentDetails(payment)"
                    class="inline-flex items-center rounded-xl border border-indigo-100 px-3 py-1.5 text-xs font-semibold text-indigo-600 hover:bg-indigo-50 hover:text-indigo-700"
                  >
                    View
                  </button>
                </td>
              </tr>
              <tr v-if="!payments.length">
                <td colspan="6" class="px-4 py-10 text-center text-slate-500">No payments found for this view.</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="p-4 border-t border-slate-100 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
          <div class="text-xs text-slate-500">
            Showing {{ payments.length }} of {{ formatNumber(pagination.total) }} payments
          </div>
          <div class="flex gap-2">
            <button
              @click="changePage(pagination.page - 1)"
              :disabled="pagination.page === 1"
              class="px-3 py-1.5 rounded-lg border text-sm font-medium"
              :class="pagination.page === 1 ? 'bg-slate-100 text-slate-400 cursor-not-allowed' : 'border-slate-200 text-slate-700 hover:bg-slate-50'"
            >
              Prev
            </button>
            <button
              @click="changePage(pagination.page + 1)"
              :disabled="pagination.page === pagination.lastPage"
              class="px-3 py-1.5 rounded-lg border text-sm font-medium"
              :class="pagination.page === pagination.lastPage ? 'bg-slate-100 text-slate-400 cursor-not-allowed' : 'border-slate-200 text-slate-700 hover:bg-slate-50'"
            >
              Next
            </button>
          </div>
        </div>
      </section>
      <transition name="fade">
        <div
          v-if="showDetailModal"
          class="fixed inset-0 z-50 flex items-start justify-center bg-slate-900/70 px-4 py-10"
          role="dialog"
          aria-modal="true"
          @click.self="closeDetailModal"
        >
          <div class="flex w-full max-w-4xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl max-h-[90vh]">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
              <div>
                <p class="text-xs uppercase tracking-wide text-slate-400">Payment reference</p>
                <p class="text-lg font-semibold text-slate-900">
                  {{ selectedPayment ? selectedPayment.reference_number : 'Payment details' }}
                </p>
              </div>
              <button @click="closeDetailModal" class="rounded-full p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                <span class="sr-only">Close</span>
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>

            <div class="flex-1 overflow-y-auto">
              <div v-if="detailLoading" class="flex flex-col items-center gap-4 px-6 py-12 text-sm text-slate-500">
                <span class="h-8 w-8 animate-spin rounded-full border-2 border-slate-200 border-t-indigo-500"></span>
                <p class="font-medium">Fetching payment details...</p>
              </div>
              <div v-else-if="detailError" class="px-6 py-12 text-center text-sm text-rose-500">
                {{ detailError }}
              </div>
              <div v-else-if="selectedPayment" class="space-y-6 px-6 py-6">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                  <div class="space-y-2">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Payment overview</p>
                    <p class="text-2xl font-semibold text-slate-900">
                      {{ formatCurrency(selectedPayment.amount, selectedPayment.currency) }}
                  </p>
                  <p class="text-sm text-slate-500">{{ selectedPayment.description || 'No description provided' }}</p>
                  <div class="flex flex-wrap gap-2 pt-2">
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                      {{ typeLabel(selectedPayment.payment_type) }}
                    </span>
                    <span
                      class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold"
                      :class="statusBadgeClass(selectedPayment.status)"
                    >
                      {{ statusLabel(selectedPayment.status) }}
                    </span>
                  </div>
                </div>
                <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4 text-sm text-slate-600">
                  <p><span class="font-semibold text-slate-900">Created:</span> {{ formatDateTime(selectedPayment.created_at) }}</p>
                  <p v-if="selectedPayment.processed_at">
                    <span class="font-semibold text-slate-900">Processed:</span> {{ formatDateTime(selectedPayment.processed_at) }}
                  </p>
                  <p v-if="selectedPayment.completed_at">
                    <span class="font-semibold text-slate-900">Completed:</span> {{ formatDateTime(selectedPayment.completed_at) }}
                  </p>
                  <p v-if="selectedPayment.external_reference" class="mt-2 text-xs">
                    External reference: {{ selectedPayment.external_reference }}
                  </p>
                </div>
              </div>

              <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div class="rounded-2xl border border-slate-100 p-4">
                  <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Recipient</p>
                  <p class="mt-2 text-base font-semibold text-slate-900">{{ selectedPayment.recipient_name || 'N/A' }}</p>
                  <p v-if="selectedPayment.vendor" class="text-sm text-slate-500">Vendor: {{ selectedPayment.vendor.business_name }}</p>
                  <p v-if="selectedPayment.user" class="text-sm text-slate-500">Customer: {{ selectedPayment.user.name }}</p>
                  <p v-if="selectedPayment.order" class="text-sm text-slate-500">
                    Order #{{ selectedPayment.order.order_number || selectedPayment.order.id }}
                  </p>
                </div>
                <div class="rounded-2xl border border-slate-100 p-4">
                  <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Financial breakdown</p>
                  <div class="mt-3 grid grid-cols-1 gap-3 text-sm text-slate-600 sm:grid-cols-2">
                    <div
                      v-for="entry in financialBreakdown(selectedPayment)"
                      :key="entry.key"
                      class="rounded-xl border border-slate-100 p-3"
                    >
                      <p class="text-xs uppercase tracking-wide text-slate-400">{{ entry.label }}</p>
                      <p class="text-base font-semibold text-slate-900">
                        <template v-if="entry.value !== null && entry.value !== undefined && entry.value !== ''">
                          <span v-if="entry.type === 'currency'">
                            {{ formatCurrency(entry.value, entry.currency || selectedPayment.currency) }}
                          </span>
                          <span v-else>{{ formatNumber(entry.value) }} {{ entry.unit || '' }}</span>
                        </template>
                        <span v-else class="text-slate-400">Not provided</span>
                      </p>
                      <p v-if="entry.helper" class="text-xs text-slate-500">{{ entry.helper }}</p>
                      <p v-if="entry.reference" class="text-xs text-slate-400">Ref: {{ entry.reference }}</p>
                      <span
                        class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold"
                        :class="statusBadgeClass(entry.status || selectedPayment.status)"
                      >
                        {{ statusLabel(entry.status || selectedPayment.status) }}
                      </span>
                    </div>
                  </div>
                </div>
              </div>

              <div v-if="paymentRelations.length" class="rounded-2xl border border-slate-100 p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Connected payments</p>
                <div class="mt-3 overflow-hidden rounded-xl border border-slate-100">
                  <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                      <tr>
                        <th class="px-4 py-2 text-left font-semibold">Type</th>
                        <th class="px-4 py-2 text-left font-semibold">Reference</th>
                        <th class="px-4 py-2 text-left font-semibold">Amount</th>
                        <th class="px-4 py-2 text-left font-semibold">Status</th>
                      </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                      <tr v-for="relation in paymentRelations" :key="relation.id">
                        <td class="px-4 py-2 font-semibold text-slate-900">
                          {{ relation.label }}
                          <p class="text-xs text-slate-400">{{ relation.description || '' }}</p>
                        </td>
                        <td class="px-4 py-2 text-slate-600">{{ relation.reference_number }}</td>
                        <td class="px-4 py-2 font-semibold text-slate-900">{{ relation.formattedAmount }}</td>
                        <td class="px-4 py-2">
                          <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold" :class="relation.statusClass">
                            {{ relation.statusLabel }}
                          </span>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>

              <div v-if="selectedPayment.metadata && (selectedPayment.metadata.reward_miles || selectedPayment.metadata.miles_value)" class="rounded-2xl border border-indigo-100 bg-indigo-50/40 p-4 text-sm text-slate-700">
                <p class="text-xs font-semibold uppercase tracking-wide text-indigo-600">Miles & loyalty</p>
                <p v-if="selectedPayment.metadata.reward_miles" class="mt-2">
                  Rewarded miles:
                  <span class="font-semibold text-slate-900">{{ formatNumber(selectedPayment.metadata.reward_miles) }}</span>
                </p>
                <p v-if="selectedPayment.metadata.miles_value">
                  Miles equivalent: {{ formatCurrency(selectedPayment.metadata.miles_value, selectedPayment.currency) }}
                </p>
                <p v-if="selectedPayment.metadata.miles_rate" class="text-xs text-slate-500">
                  Rate applied: {{ selectedPayment.metadata.miles_rate }} per mile
                </p>
              </div>

              <div
                v-if="selectedPayment.metadata && Array.isArray(selectedPayment.metadata.cashback_breakdown) && selectedPayment.metadata.cashback_breakdown.length"
                class="rounded-2xl border border-amber-100 bg-amber-50/40 p-4"
              >
                <p class="text-xs font-semibold uppercase tracking-wide text-amber-700">Cashback breakdown</p>
                <div class="mt-3 overflow-hidden rounded-xl border border-amber-100">
                  <table class="w-full text-left text-sm text-amber-900">
                    <thead class="bg-amber-100/60 text-xs uppercase text-amber-700">
                      <tr>
                        <th class="px-3 py-2 font-semibold">Recipient</th>
                        <th class="px-3 py-2 font-semibold">Type</th>
                        <th class="px-3 py-2 font-semibold text-right">Amount</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(entry, idx) in selectedPayment.metadata.cashback_breakdown" :key="idx" class="border-t border-amber-100 text-sm">
                        <td class="px-3 py-2">{{ entry.recipient || 'Client' }}</td>
                        <td class="px-3 py-2 capitalize">{{ entry.type || 'cashback' }}</td>
                        <td class="px-3 py-2 text-right">{{ formatCurrency(entry.cashback_amount, selectedPayment.currency) }}</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>

              <div v-if="selectedPayment.transactions && selectedPayment.transactions.length" class="rounded-2xl border border-slate-100 p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Transaction trail</p>
                <ul class="mt-3 space-y-3">
                  <li v-for="txn in selectedPayment.transactions" :key="txn.id" class="rounded-xl border border-slate-100 p-3 text-sm text-slate-700">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                      <span class="font-semibold text-slate-900">{{ txn.transaction_type }}</span>
                      <span class="text-sm font-semibold text-slate-900">{{ formatCurrency(txn.amount, txn.currency || selectedPayment.currency) }}</span>
                    </div>
                    <p class="text-xs uppercase tracking-wide text-slate-400">Status: {{ statusLabel(txn.status) }}</p>
                    <p v-if="txn.reference_number" class="text-xs text-slate-500">Ref: {{ txn.reference_number }}</p>
                    <p v-if="txn.description" class="text-xs text-slate-500">{{ txn.description }}</p>
                    <p class="text-xs text-slate-400">{{ formatDateTime(txn.created_at) }}</p>
                  </li>
                </ul>
              </div>

              <div v-if="selectedPayment.status_logs && selectedPayment.status_logs.length" class="rounded-2xl border border-slate-100 p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Status history</p>
                <ul class="mt-3 space-y-3 text-sm text-slate-700">
                  <li v-for="(log, idx) in selectedPayment.status_logs" :key="idx" class="rounded-lg bg-slate-50 p-3">
                    <p class="font-semibold text-slate-900">
                      {{ statusLabel(log.to_status || log.status || '') }}
                      <span v-if="log.context" class="text-xs font-normal uppercase tracking-wide text-slate-400">({{ log.context }})</span>
                    </p>
                    <p class="text-xs text-slate-500">{{ formatDateTime(log.created_at) }}</p>
                    <p v-if="log.message" class="text-xs text-slate-600">{{ log.message }}</p>
                  </li>
                </ul>
              </div>
            </div>
            </div>
          </div>
        </div>
      </transition>
    </div>
  </SalesLayout>
</template>

<script>
import axios from 'axios'
import { BanknotesIcon, CurrencyDollarIcon, GiftTopIcon, SparklesIcon } from '@heroicons/vue/24/outline'
import SalesLayout from './SalesLayout.vue'

const defaultSummary = () => ({
  vendor_payouts: 0,
  cashback_total: 0,
  commission_total: 0,
  order_volume: 0,
})

const defaultMiles = () => ({
  available: 0,
  cash_value: 0,
  rate: 0,
})

export default {
  name: 'SalesPaymentsList',
  components: { SalesLayout, BanknotesIcon, CurrencyDollarIcon, GiftTopIcon, SparklesIcon },
  data() {
    return {
      payments: [],
      loading: false,
      filters: { status: 'all', type: 'all', search: '' },
      pagination: { page: 1, lastPage: 1, perPage: 20, total: 0 },
      summary: defaultSummary(),
      miles: defaultMiles(),
      showDetailModal: false,
      selectedPayment: null,
      detailLoading: false,
      detailError: '',
    }
  },
  mounted() {
    this.fetchPayments()
  },
  computed: {
    statCards() {
      return [
        {
          label: 'Vendor payouts',
          value: this.summary.vendor_payouts,
          helper: 'Completed transfers to vendors',
          icon: BanknotesIcon,
          accent: 'bg-emerald-50 text-emerald-600',
        },
        {
          label: 'Client cashback',
          value: this.summary.cashback_total,
          helper: 'Cashback credited to shoppers',
          icon: GiftTopIcon,
          accent: 'bg-amber-50 text-amber-600',
        },
        {
          label: 'Toonga commission',
          value: this.summary.commission_total,
          helper: 'Platform earnings to date',
          icon: CurrencyDollarIcon,
          accent: 'bg-indigo-50 text-indigo-600',
        },
        {
          label: 'Miles bank',
          value: this.miles.available,
          helper: `≈ ${this.formatCurrency(this.miles.cash_value)} in value`,
          icon: SparklesIcon,
          accent: 'bg-slate-50 text-slate-600',
          type: 'miles',
        },
      ]
    },
    paymentRelations() {
      const payment = this.selectedPayment
      if (!payment || !payment.related_payments) {
        return []
      }
      return Object.values(payment.related_payments).map(item => ({
        ...item,
        label: this.typeLabel(item.payment_type),
        formattedAmount: this.formatCurrency(item.amount, item.currency || payment.currency),
        statusLabel: this.statusLabel(item.status),
        statusClass: this.statusBadgeClass(item.status),
      }))
    },
  },
  methods: {
    async fetchPayments() {
      this.loading = true
      try {
        const { data } = await axios.get('/api/sales/payments', {
          params: {
            page: this.pagination.page,
            per_page: this.pagination.perPage,
            status: this.filters.status !== 'all' ? this.filters.status : undefined,
            type: this.filters.type !== 'all' ? this.filters.type : undefined,
            search: this.filters.search || undefined,
          },
          withCredentials: true,
        })
        const payload = data.payments || {}
        this.payments = payload.data || []
        this.pagination.lastPage = payload.last_page || 1
        this.pagination.total = payload.total || this.payments.length
        this.summary = data.summary || defaultSummary()
        this.miles = data.miles || defaultMiles()
      } catch (error) {
        console.error('Failed to load payments', error)
        this.payments = []
        this.summary = defaultSummary()
        this.miles = defaultMiles()
      } finally {
        this.loading = false
      }
    },
    changePage(page) {
      if (page < 1 || page > this.pagination.lastPage) return
      this.pagination.page = page
      this.fetchPayments()
    },
    applyFilters() {
      this.pagination.page = 1
      this.fetchPayments()
    },
    resetFilters() {
      this.filters = { status: 'all', type: 'all', search: '' }
      this.applyFilters()
    },
    formatCurrency(value, currency = 'RWF') {
      const amount = Number(value || 0)
      const label = currency || 'RWF'
      return `${label} ${amount.toLocaleString(undefined, { minimumFractionDigits: 0 })}`
    },
    formatNumber(value) {
      return Number(value || 0).toLocaleString()
    },
    formatDate(value) {
      if (!value) return '—'
      const d = new Date(value)
      return Number.isNaN(d.getTime()) ? '—' : d.toLocaleDateString()
    },
    statusLabel(status) {
      const map = {
        pending: 'Pending',
        processing: 'Processing',
        completed: 'Completed',
        failed: 'Failed',
        cancelled: 'Cancelled',
      }
      const key = String(status || '').toLowerCase()
      return map[key] || (status || 'Unknown')
    },
    statusBadgeClass(status) {
      const key = String(status || '').toLowerCase()
      if (key === 'completed') return 'bg-emerald-100 text-emerald-700'
      if (key === 'pending' || key === 'processing') return 'bg-amber-100 text-amber-700'
      if (key === 'failed' || key === 'cancelled') return 'bg-rose-100 text-rose-700'
      return 'bg-slate-100 text-slate-600'
    },
    typeLabel(type) {
      const map = {
        vendor_share: 'Vendor share',
        commission: 'Commission',
        cashback: 'Cashback',
        order: 'Order payment',
      }
      const key = String(type || '').toLowerCase()
      return map[key] || (type || 'Other')
    },
    typeBadgeClass(type) {
      const key = String(type || '').toLowerCase()
      if (key === 'vendor_share') return 'border-emerald-100 text-emerald-700 bg-emerald-50'
      if (key === 'commission') return 'border-indigo-100 text-indigo-700 bg-indigo-50'
      if (key === 'cashback') return 'border-amber-100 text-amber-700 bg-amber-50'
      return 'border-slate-200 text-slate-600 bg-white'
    },
    formatPercent(value) {
      const amount = Number(value || 0)
      if (!Number.isFinite(amount) || amount === 0) return '0%'
      return `${(amount * 100).toFixed(2)}%`
    },
    formatDateTime(value) {
      if (!value) return '�?"'
      const d = new Date(value)
      return Number.isNaN(d.getTime()) ? '�?"' : d.toLocaleString()
    },
    safeMetadata(meta) {
      if (!meta) return {}
      if (typeof meta === 'object') return meta
      if (typeof meta === 'string') {
        try {
          const parsed = JSON.parse(meta)
          return typeof parsed === 'object' && parsed !== null ? parsed : {}
        } catch (error) {
          return {}
        }
      }
      return {}
    },
    normalizePaymentDetail(payload) {
      if (!payload) return null
      const normalized = { ...payload }
      normalized.metadata = this.safeMetadata(payload.metadata)
      normalized.transactions = Array.isArray(payload.transactions) ? payload.transactions : []
      normalized.status_logs = Array.isArray(payload.status_logs || payload.statusLogs) ? payload.status_logs || payload.statusLogs : []
      normalized.user = payload.user || null
      normalized.vendor = payload.vendor || null
      normalized.order = payload.order || null
      normalized.related_payments = payload.related_payments || payload.relatedPayments || null
      return normalized
    },
    financialBreakdown(payment) {
      if (!payment) {
        return []
      }
      const meta = payment.metadata || {}
      const related = payment.related_payments || {}
      const buildEntry = ({ key, label, metaKeys = [], helper, type = 'currency', unit }) => {
        const source = related[key] || {}
        const metaValue = [].concat(metaKeys).reduce((acc, metaKey) => {
          if (acc !== undefined && acc !== null) {
            return acc
          }
          return meta[metaKey]
        }, undefined)
        return {
          key,
          label,
          type,
          unit,
          value: source.amount ?? metaValue,
          currency: source.currency || payment.currency,
          status: source.status ?? meta[`${key}_status`],
          helper: helper || (source.reference_number ? `Linked ref ${source.reference_number}` : ''),
          reference: source.reference_number || null,
        }
      }

      return [
        buildEntry({
          key: 'vendor_share',
          label: 'Vendor share',
          metaKeys: ['vendor_amount'],
          helper: 'Share payable to vendor',
        }),
        buildEntry({
          key: 'commission',
          label: 'Toonga commission',
          metaKeys: ['toonga_amount_net', 'commission_amount'],
          helper: meta.commission_rate ? `Rate: ${this.formatPercent(meta.commission_rate)}` : '',
        }),
        buildEntry({
          key: 'cashback',
          label: 'Cashback',
          metaKeys: ['cashback_amount'],
          helper: meta.cashback_note || 'Cashback allocated to customer',
        }),
        {
          key: 'miles',
          label: 'Miles reward',
          type: 'miles',
          unit: 'mi',
          value: meta.reward_miles,
          currency: payment.currency,
          status: meta.miles_status,
          helper: meta.miles_value ? `Value: ${this.formatCurrency(meta.miles_value, payment.currency)}` : '',
          reference: null,
        },
      ]
    },
    async viewPaymentDetails(payment) {
      if (!payment) return
      this.showDetailModal = true
      this.detailLoading = true
      this.detailError = ''
      this.selectedPayment = null
      try {
        const { data } = await axios.get(`/api/sales/payments/${payment.id}`, { withCredentials: true })
        this.selectedPayment = this.normalizePaymentDetail(data.payment || data)
      } catch (error) {
        console.error('Failed to load payment details', error)
        this.detailError = 'Unable to load payment details right now. Please try again in a moment.'
      } finally {
        this.detailLoading = false
      }
    },
    closeDetailModal() {
      this.showDetailModal = false
      this.selectedPayment = null
      this.detailError = ''
    },
  },
}
</script>
