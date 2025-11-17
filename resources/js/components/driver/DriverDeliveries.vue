<template>
  <DriverLayout pageTitle="All Deliveries" pageDescription="Search and report on every delivery assigned to you.">
    <section class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 mb-6">
      <div class="flex flex-wrap gap-3 items-end">
        <label class="flex-1 min-w-[200px]">
          <span class="text-xs font-semibold text-slate-500">Search</span>
          <input
            v-model.trim="filters.search"
            type="text"
            class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:ring-2 focus:ring-amber-500 focus:border-transparent"
            placeholder="Order number, customer or vendor"
          />
        </label>
        <label class="w-full sm:w-48">
          <span class="text-xs font-semibold text-slate-500">Status</span>
          <select
            v-model="filters.status"
            class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:ring-2 focus:ring-amber-500 focus:border-transparent"
          >
            <option value="all">All statuses</option>
            <option value="awaiting_pickup">Awaiting pickup</option>
            <option value="picked_up">Picked up</option>
            <option value="in_transit">In transit</option>
            <option value="delivered">Delivered</option>
          </select>
        </label>
        <div class="flex gap-3">
          <button
            class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
            @click="applyFilters"
            :disabled="loading"
          >
            Apply filters
          </button>
          <button
            class="rounded-xl bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600"
            @click="downloadReport('csv')"
            :disabled="!orders.length"
          >
            Download CSV
          </button>
        </div>
      </div>
    </section>

    <section class="bg-white rounded-2xl shadow-sm border border-slate-100">
      <header class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
        <div>
          <h3 class="text-lg font-semibold text-slate-900">Delivery history</h3>
          <p class="text-sm text-slate-500">Filter, review and confirm your assignments.</p>
        </div>
        <button
          @click="loadOrders"
          class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4 4v5h.582m15.356 2A8 8 0 116.582 9" />
          </svg>
          Refresh
        </button>
      </header>
      <div v-if="loading" class="py-12 text-center text-slate-500">Loading deliveries...</div>
      <div v-else-if="error" class="py-12 text-center text-rose-500">{{ error }}</div>
      <div v-else class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100 text-sm">
          <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
            <tr>
              <th class="px-6 py-3 text-left">Order</th>
              <th class="px-6 py-3 text-left">Customer</th>
              <th class="px-6 py-3 text-left">Vendor</th>
              <th class="px-6 py-3 text-left">Status</th>
              <th class="px-6 py-3 text-left">Updated</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-slate-100">
            <tr v-for="order in orders" :key="order.id">
              <td class="px-6 py-4">
                <p class="font-semibold text-slate-900">#{{ order.order_number }}</p>
                <p class="text-xs text-slate-500">{{ formatDate(order.created_at) }}</p>
              </td>
              <td class="px-6 py-4">
                <p class="text-sm font-medium text-slate-900">{{ order.customer || 'Unknown' }}</p>
                <p class="text-xs text-slate-500">{{ order.total_amount ? currency(order.total_amount) : 'Amount pending' }}</p>
              </td>
              <td class="px-6 py-4">
                <p class="text-sm text-slate-900">{{ order.vendor || 'Not set' }}</p>
                <p class="text-xs text-slate-500">{{ order.delivery_qr_url ? 'QR ready' : 'Waiting for QR' }}</p>
              </td>
              <td class="px-6 py-4">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium" :class="statusClass(order)">
                  {{ statusLabel(order) }}
                </span>
              </td>
              <td class="px-6 py-4 text-sm text-slate-500">
                <p>{{ order.delivery_confirmed_at ? `Delivered ${formatDate(order.delivery_confirmed_at)}` : 'Pending confirmation' }}</p>
              </td>
            </tr>
            <tr v-if="!orders.length">
              <td colspan="5" class="px-6 py-12 text-center text-slate-500">No deliveries match your filters.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>
  </DriverLayout>
</template>

<script>
import axios from 'axios'
import DriverLayout from './DriverLayout.vue'

export default {
  name: 'DriverDeliveries',
  components: { DriverLayout },
  data() {
    return {
      filters: {
        status: 'all',
        search: ''
      },
      orders: [],
      loading: true,
      error: ''
    }
  },
  mounted() {
    this.loadOrders()
  },
  methods: {
    async loadOrders() {
      this.loading = true
      this.error = ''
      try {
        const { data } = await axios.get('/api/driver/orders', {
          params: {
            status: this.filters.status,
            search: this.filters.search
          },
          withCredentials: true
        })
        this.orders = Array.isArray(data?.orders) ? data.orders : []
      } catch (error) {
        console.error('Failed to load deliveries', error)
        this.error = error.response?.data?.message || 'Failed to load deliveries'
      } finally {
        this.loading = false
      }
    },
    applyFilters() {
      this.loadOrders()
    },
    formatDate(value) {
      if (!value) return '—'
      const parsed = new Date(value)
      return Number.isNaN(parsed.getTime()) ? '—' : parsed.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
    },
    statusLabel(order) {
      if (order.delivery_confirmed_at) return 'Delivered'
      const status = String(order.pickup_status || order.status || '').toLowerCase()
      if (status === 'picked_up') return 'Picked up'
      if (status === 'in_transit') return 'In transit'
      return 'Awaiting pickup'
    },
    statusClass(order) {
      if (order.delivery_confirmed_at) return 'bg-emerald-100 text-emerald-700'
      const status = String(order.pickup_status || '').toLowerCase()
      if (status === 'picked_up' || status === 'in_transit') {
        return 'bg-amber-100 text-amber-700'
      }
      return 'bg-slate-100 text-slate-600'
    },
    currency(amount) {
      return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(amount)
    },
    downloadReport(format = 'csv') {
      if (!this.orders.length) return
      const headers = ['Order', 'Customer', 'Vendor', 'Status', 'Created At', 'Confirmed At']
      const rows = this.orders.map((order) => [
        `#${order.order_number}`,
        order.customer || '',
        order.vendor || '',
        this.statusLabel(order),
        this.formatDate(order.created_at),
        order.delivery_confirmed_at ? this.formatDate(order.delivery_confirmed_at) : ''
      ])
      const csv = [headers, ...rows].map((row) => row.map((cell) => `"${(cell || '').toString().replace(/"/g, '""')}"`).join(',')).join('\n')
      const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' })
      const url = URL.createObjectURL(blob)
      const link = document.createElement('a')
      link.href = url
      link.download = `driver-deliveries-${Date.now()}.${format}`
      document.body.appendChild(link)
      link.click()
      document.body.removeChild(link)
      URL.revokeObjectURL(url)
    }
  }
}
</script>
