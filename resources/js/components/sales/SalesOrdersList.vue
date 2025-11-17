<template>
  <SalesLayout pageTitle="Orders" pageDescription="Realtime view of marketplace order flow">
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
              {{ card.currency ? formatCurrency(card.value) : formatNumber(card.value) }}
            </p>
            <p class="text-xs text-slate-500 mt-1">{{ card.helper }}</p>
          </div>
          <div :class="['p-3 rounded-xl', card.accent]">
            <component :is="card.icon" class="w-6 h-6" />
          </div>
        </article>
      </section>

      <section class="bg-white border border-slate-200 rounded-2xl p-5 space-y-4 shadow-sm">
        <div class="flex flex-col lg:flex-row gap-4">
          <div class="relative flex-1">
            <input
              v-model="search"
              @keyup.enter="applyFilters"
              type="search"
              placeholder="Search by order number"
              class="w-full rounded-2xl border border-slate-200 py-2.5 pl-10 pr-4 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
            />
            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
            </svg>
          </div>
          <div class="flex gap-2">
            <button
              @click="applyFilters"
              class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-sm font-semibold shadow hover:bg-indigo-500"
            >
              Apply
            </button>
            <button
              @click="resetFilters"
              class="px-4 py-2 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50"
            >
              Reset
            </button>
          </div>
        </div>
        <div class="flex flex-wrap gap-2">
          <button
            v-for="option in statusOptions"
            :key="option.value"
            @click="setStatusFilter(option.value)"
            class="px-3 py-1.5 rounded-full text-xs font-semibold border transition"
            :class="statusFilter === option.value
              ? 'bg-indigo-600 text-white border-indigo-600'
              : 'border-slate-200 text-slate-600 hover:border-indigo-200 hover:text-indigo-600'"
          >
            {{ option.label }}
            <span v-if="option.value !== 'all'" class="ml-1 text-[0.7rem] opacity-80">
              {{ formatNumber(option.count) }}
            </span>
          </button>
        </div>
      </section>

      <section class="bg-white border border-slate-200 rounded-2xl shadow-sm">
        <div class="p-5 border-b border-slate-100 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <p class="text-sm font-semibold text-slate-900">Recent orders</p>
            <p class="text-xs text-slate-500">Tracking page {{ pagination.page }} of {{ pagination.lastPage }}</p>
          </div>
          <div class="text-sm text-slate-500">
            {{ formatNumber(pagination.total) }} results
          </div>
        </div>
        <div v-if="loading" class="p-10 text-center text-slate-500 text-sm">Loading orders…</div>
        <div v-else class="overflow-x-auto">
          <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
              <tr>
                <th class="px-4 py-3 text-left font-semibold text-slate-500 uppercase text-xs">Order</th>
                <th class="px-4 py-3 text-left font-semibold text-slate-500 uppercase text-xs">Status</th>
                <th class="px-4 py-3 text-left font-semibold text-slate-500 uppercase text-xs">Payment</th>
                <th class="px-4 py-3 text-left font-semibold text-slate-500 uppercase text-xs">Total</th>
                <th class="px-4 py-3 text-left font-semibold text-slate-500 uppercase text-xs">Created</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr v-for="order in orders" :key="order.id" class="hover:bg-slate-50 transition-colors">
                <td class="px-4 py-3">
                  <p class="font-semibold text-slate-900">#{{ order.order_number }}</p>
                  <p class="text-xs text-slate-500">{{ order.customer_name || 'Marketplace order' }}</p>
                </td>
                <td class="px-4 py-3">
                  <span
                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold"
                    :class="statusBadgeClass(order.status)"
                  >
                    {{ statusLabel(order.status) }}
                  </span>
                </td>
                <td class="px-4 py-3">
                  <span
                    class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium"
                    :class="paymentBadgeClass(order.payment_status)"
                  >
                    {{ paymentLabel(order.payment_status) }}
                  </span>
                </td>
                <td class="px-4 py-3 font-semibold text-slate-900">
                  {{ formatCurrency(order.total_amount) }}
                </td>
                <td class="px-4 py-3 text-slate-600">{{ formatDate(order.created_at) }}</td>
              </tr>
              <tr v-if="!orders.length">
                <td colspan="5" class="px-4 py-10 text-center text-slate-500">No orders found for this view.</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="p-4 border-t border-slate-100 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
          <div class="text-xs text-slate-500">
            Showing {{ orders.length }} of {{ formatNumber(pagination.total) }} orders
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
    </div>
  </SalesLayout>
</template>

<script>
import axios from 'axios'
import { ShoppingCartIcon, ClockIcon, CheckCircleIcon, BanknotesIcon } from '@heroicons/vue/24/outline'
import SalesLayout from './SalesLayout.vue'

const defaultSummary = () => ({
  total_orders: 0,
  pending_orders: 0,
  completed_orders: 0,
  cancelled_orders: 0,
  total_revenue: 0,
  avg_order_value: 0,
})

export default {
  name: 'SalesOrdersList',
  components: { SalesLayout, ShoppingCartIcon, ClockIcon, CheckCircleIcon, BanknotesIcon },
  data() {
    return {
      orders: [],
      loading: false,
      pagination: { page: 1, lastPage: 1, perPage: 20, total: 0 },
      search: '',
      statusFilter: 'all',
      summary: defaultSummary(),
      statusBreakdown: {},
    }
  },
  mounted() {
    this.fetchOrders()
  },
  computed: {
    statCards() {
      return [
        {
          label: 'All orders',
          value: this.summary.total_orders,
          helper: `Avg ${this.formatCurrency(this.summary.avg_order_value)}`,
          icon: ShoppingCartIcon,
          accent: 'bg-indigo-50 text-indigo-600',
        },
        {
          label: 'Pending',
          value: this.summary.pending_orders,
          helper: 'Awaiting fulfillment',
          icon: ClockIcon,
          accent: 'bg-amber-50 text-amber-600',
        },
        {
          label: 'Completed',
          value: this.summary.completed_orders,
          helper: 'Orders delivered',
          icon: CheckCircleIcon,
          accent: 'bg-emerald-50 text-emerald-600',
        },
        {
          label: 'Revenue to date',
          value: this.summary.total_revenue,
          helper: `${this.formatNumber(this.summary.cancelled_orders)} cancelled`,
          icon: BanknotesIcon,
          accent: 'bg-slate-50 text-slate-600',
          currency: true,
        },
      ]
    },
    statusOptions() {
      return [
        { label: 'All', value: 'all' },
        { label: 'Pending', value: 'pending', count: this.summary.pending_orders },
        { label: 'Completed', value: 'completed', count: this.summary.completed_orders },
        { label: 'Cancelled', value: 'cancelled', count: this.summary.cancelled_orders },
      ]
    },
  },
  methods: {
    async fetchOrders() {
      this.loading = true
      try {
        const { data } = await axios.get('/api/sales/orders', {
          params: {
            page: this.pagination.page,
            per_page: this.pagination.perPage,
            search: this.search || undefined,
            status: this.statusFilter !== 'all' ? this.statusFilter : undefined,
          },
          withCredentials: true,
        })
        const payload = data.orders || {}
        this.orders = payload.data || []
        this.pagination.lastPage = payload.last_page || 1
        this.pagination.total = payload.total || this.orders.length
        this.summary = data.summary || defaultSummary()
        this.statusBreakdown = data.status_breakdown || {}
      } catch (error) {
        console.error('Failed to load orders', error)
        this.orders = []
        this.summary = defaultSummary()
      } finally {
        this.loading = false
      }
    },
    changePage(page) {
      if (page < 1 || page > this.pagination.lastPage) return
      this.pagination.page = page
      this.fetchOrders()
    },
    applyFilters() {
      this.pagination.page = 1
      this.fetchOrders()
    },
    resetFilters() {
      this.search = ''
      this.statusFilter = 'all'
      this.applyFilters()
    },
    setStatusFilter(value) {
      if (this.statusFilter === value) return
      this.statusFilter = value
      this.applyFilters()
    },
    formatCurrency(value) {
      const amount = Number(value || 0)
      return `RWF ${amount.toLocaleString(undefined, { minimumFractionDigits: 0 })}`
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
        fulfilled: 'Completed',
        delivered: 'Delivered',
        cancelled: 'Cancelled',
        failed: 'Failed',
      }
      const key = String(status || '').toLowerCase()
      return map[key] || (status || 'Unknown')
    },
    paymentLabel(status) {
      const map = {
        pending: 'Payment pending',
        paid: 'Paid',
        completed: 'Paid',
        failed: 'Failed',
        refunded: 'Refunded',
      }
      const key = String(status || '').toLowerCase()
      return map[key] || (status || '—')
    },
    statusBadgeClass(status) {
      const key = String(status || '').toLowerCase()
      if (key === 'pending' || key === 'processing') {
        return 'bg-amber-100 text-amber-700'
      }
      if (['completed', 'fulfilled', 'delivered'].includes(key)) {
        return 'bg-emerald-100 text-emerald-700'
      }
      if (['cancelled', 'failed'].includes(key)) {
        return 'bg-rose-100 text-rose-700'
      }
      return 'bg-slate-100 text-slate-600'
    },
    paymentBadgeClass(status) {
      const key = String(status || '').toLowerCase()
      if (key === 'paid' || key === 'completed') return 'bg-emerald-50 text-emerald-700 border border-emerald-100'
      if (key === 'pending') return 'bg-amber-50 text-amber-700 border border-amber-100'
      if (key === 'failed' || key === 'refunded') return 'bg-rose-50 text-rose-700 border border-rose-100'
      return 'bg-slate-50 text-slate-600 border border-slate-100'
    },
  },
}
</script>
