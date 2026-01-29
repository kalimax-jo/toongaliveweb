<template>
  <DriverLayout pageTitle="All Deliveries" pageDescription="Search and report on every delivery assigned to you.">
    <div
      v-if="pendingAlertVisible"
      class="fixed top-4 left-1/2 z-50 w-[min(92vw,560px)] -translate-x-1/2 rounded-2xl border border-rose-500/60 bg-rose-600/95 px-4 py-3 text-white shadow-2xl"
    >
      <div class="flex items-start justify-between gap-4">
        <div>
          <p class="text-xs uppercase tracking-[0.35em] text-rose-100">Alert</p>
          <p class="mt-1 text-sm font-semibold">
            Pending: {{ pendingCounts.pending }}, Picked up: {{ pendingCounts.pickedUp }}
          </p>
          <p class="mt-1 text-xs text-rose-100">
            Please follow up on pending deliveries until they are marked delivered.
          </p>
        </div>
        <button
          class="rounded-lg border border-rose-200/40 px-3 py-1 text-xs font-semibold text-rose-100 hover:bg-rose-500/30"
          type="button"
          @click="pendingAlertVisible = false"
        >
          Close
        </button>
      </div>
    </div>
    <div
      v-if="bonusAlerts.length"
      class="fixed top-20 right-4 z-50 w-[min(92vw,420px)] space-y-2"
    >
      <div
        v-for="alert in bonusAlerts"
        :key="alert.id"
        class="rounded-2xl border border-admin-green/60 bg-admin-black px-4 py-3 text-white shadow-2xl"
        :class="alert.type === 'success' ? 'border-emerald-300/70' : ''"
      >
        <div class="flex items-start justify-between gap-4">
          <p class="text-sm font-semibold">{{ alert.message }}</p>
          <button
            class="rounded-lg border border-white/20 px-3 py-1 text-xs font-semibold text-white hover:bg-white/10"
            type="button"
            @click="removeBonusAlert(alert.id)"
          >
            Close
          </button>
        </div>
      </div>
    </div>
    <section class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 mb-6">
      <div class="flex flex-wrap gap-3 items-end">
        <label class="flex-1 min-w-[200px]">
          <span class="text-xs font-semibold text-slate-500">Search</span>
          <input
            v-model.trim="filters.search"
            type="text"
            class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:ring-2 focus:ring-admin-green focus:border-transparent"
            placeholder="Order number, customer or vendor"
          />
        </label>
        <label class="w-full sm:w-48">
          <span class="text-xs font-semibold text-slate-500">Status</span>
          <select
            v-model="filters.status"
            class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:ring-2 focus:ring-admin-green focus:border-transparent"
          >
            <option value="all">All statuses</option>
            <option value="awaiting_pickup">Pending</option>
            <option value="picked_up">Picked up</option>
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
            class="rounded-xl bg-admin-green px-4 py-2 text-sm font-semibold text-white hover:bg-admin-forest"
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
          <p class="text-sm text-slate-500">Filter and review your delivery assignments.</p>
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
                <p class="text-xs text-slate-500">{{ order.delivery_qr_token ? 'Pickup ready' : 'Waiting for assignment' }}</p>
              </td>
              <td class="px-6 py-4">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium" :class="statusClass(order)">
                  {{ statusLabel(order) }}
                </span>
              </td>
              <td class="px-6 py-4 text-sm text-slate-500">
                <p v-if="order.delivery_confirmed_at">Delivered {{ formatDate(order.delivery_confirmed_at) }}</p>
                <p v-else-if="order.picked_up_at">Picked up {{ formatDate(order.picked_up_at) }}</p>
                <p v-else>Pending pickup</p>
                <p v-if="getBonusSnapshot(order)" class="text-xs text-slate-500">
                  Bonus: {{ formatMoney(getBonusSnapshot(order).currentAmount) }}
                </p>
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
      error: '',
      pendingAlertInterval: null,
      pendingAlertVisible: false,
      bonusAlertInterval: null,
      bonusNoticeState: {},
      bonusAlerts: [],
      bonusAlertId: 0
    }
  },
  computed: {
    pendingCounts() {
      let pending = 0
      let pickedUp = 0
      this.orders.forEach((order) => {
        if (order.delivery_confirmed_at) return
        const status = String(order.pickup_status || '').toLowerCase()
        if (status === 'picked_up') {
          pickedUp += 1
        } else {
          pending += 1
        }
      })
      return { pending, pickedUp }
    },
  },
  mounted() {
    this.loadOrders()
    this.startPendingAlert()
    this.startBonusAlerts()
  },
  beforeUnmount() {
    this.stopPendingAlert()
    this.stopBonusAlerts()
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
        this.checkPendingAlert()
        this.checkBonusAlerts()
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
    startPendingAlert() {
      if (this.pendingAlertInterval) return
      this.pendingAlertInterval = setInterval(() => {
        this.checkPendingAlert()
      }, 180000)
    },
    stopPendingAlert() {
      if (this.pendingAlertInterval) {
        clearInterval(this.pendingAlertInterval)
        this.pendingAlertInterval = null
      }
    },
    startBonusAlerts() {
      if (this.bonusAlertInterval) return
      this.bonusAlertInterval = setInterval(() => {
        this.checkBonusAlerts()
      }, 60000)
    },
    stopBonusAlerts() {
      if (this.bonusAlertInterval) {
        clearInterval(this.bonusAlertInterval)
        this.bonusAlertInterval = null
      }
    },
    hasPendingDeliveries() {
      return this.orders.some((order) => {
        if (order.delivery_confirmed_at) return false
        const status = String(order.pickup_status || '').toLowerCase()
        return status !== 'delivered'
      })
    },
    checkPendingAlert() {
      if (!this.hasPendingDeliveries()) {
        this.pendingAlertVisible = false
        return
      }
      this.pendingAlertVisible = true
      this.playBeep()
    },
    playBeep() {
      return
    },
    pushBonusAlert(message, type = 'warning') {
      this.bonusAlerts.unshift({
        id: this.bonusAlertId++,
        message,
        type
      })
    },
    removeBonusAlert(id) {
      this.bonusAlerts = this.bonusAlerts.filter((alert) => alert.id !== id)
    },
    getBonusConfig(order) {
      return order?.delivery_bonus || null
    },
    getBonusSnapshot(order) {
      if (order?.delivery_confirmed_at) return null
      const config = this.getBonusConfig(order)
      if (!config) return null
      const baseAmount = Number(config.base_amount || 0)
      const maxMinutes = Number(config.max_minutes || 0)
      const intervalMinutes = Number(config.deduct_interval_minutes || 0)
      const deductAmount = Number(config.deduct_amount || 0)
      if (!order.created_at) return null

      const createdAt = new Date(order.created_at)
      const elapsedMinutes = Math.max(0, (Date.now() - createdAt.getTime()) / 60000)
      let deductions = 0
      if (intervalMinutes > 0 && elapsedMinutes > maxMinutes) {
        const overMinutes = elapsedMinutes - maxMinutes
        deductions = Math.floor(overMinutes / intervalMinutes)
      }
      const currentAmount = Math.max(0, baseAmount - deductions * deductAmount)
      const timeToFirstDeduction = Math.max(0, maxMinutes - elapsedMinutes)

      return {
        baseAmount,
        maxMinutes,
        intervalMinutes,
        deductAmount,
        deductions,
        currentAmount,
        timeToFirstDeduction,
      }
    },
    checkBonusAlerts() {
      this.orders.forEach((order) => {
        if (order.delivery_confirmed_at) return
        const snapshot = this.getBonusSnapshot(order)
        if (!snapshot) return

        const state = this.bonusNoticeState[order.id] || { lastDeduction: 0, warned: false }
        if (snapshot.timeToFirstDeduction > 0 && snapshot.timeToFirstDeduction <= 5 && !state.warned) {
          const minutesLeft = Math.ceil(snapshot.timeToFirstDeduction)
          this.pushBonusAlert(
            `Bonus deduction starts in ${minutesLeft} minute(s) for order #${order.order_number || order.id}.`,
            'warning'
          )
          state.warned = true
        }

        if (snapshot.deductions > state.lastDeduction) {
          const totalDeducted = (snapshot.deductions - state.lastDeduction) * snapshot.deductAmount
          this.pushBonusAlert(
            `Bonus deducted by ${this.formatMoney(totalDeducted)}. Current bonus: ${this.formatMoney(snapshot.currentAmount)} (Order #${order.order_number || order.id}).`,
            'warning'
          )
          state.lastDeduction = snapshot.deductions
        }

        this.bonusNoticeState[order.id] = state
      })
    },
    formatMoney(value) {
      if (value === null || value === undefined) return '0'
      const numeric = Number(value)
      if (Number.isNaN(numeric)) return '0'
      return new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(numeric)
    },
    formatDate(value) {
      if (!value) return '—'
      const parsed = new Date(value)
      return Number.isNaN(parsed.getTime()) ? '—' : parsed.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
    },
    statusLabel(order) {
      if (order.delivery_confirmed_at) return 'Delivered'
      const status = String(order.pickup_status || order.status || '').toLowerCase()
      if (order.picked_up_at || status === 'picked_up') return 'Picked up'
      return 'Pending'
    },
    statusClass(order) {
      if (order.delivery_confirmed_at) return 'bg-emerald-100 text-emerald-700'
      const status = String(order.pickup_status || '').toLowerCase()
      if (order.picked_up_at || status === 'picked_up') {
        return 'bg-admin-forest/10 text-admin-forest'
      }
      return 'bg-slate-100 text-slate-600'
    },
    currency(amount) {
      return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(amount)
    },
    downloadReport(format = 'csv') {
      if (!this.orders.length) return
      const headers = ['Order', 'Customer', 'Vendor', 'Status', 'Created At', 'Picked Up At', 'Delivered At']
      const rows = this.orders.map((order) => [
        `#${order.order_number}`,
        order.customer || '',
        order.vendor || '',
        this.statusLabel(order),
        this.formatDate(order.created_at),
        order.picked_up_at ? this.formatDate(order.picked_up_at) : '',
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
