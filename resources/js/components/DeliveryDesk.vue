<template>
  <div class="space-y-6">
    <div
      v-if="pendingAlertVisible"
      class="fixed top-4 left-1/2 z-50 w-[min(92vw,560px)] -translate-x-1/2 rounded-2xl border border-rose-500/60 bg-rose-600/95 px-4 py-3 text-white shadow-2xl"
    >
      <div class="flex items-start justify-between gap-4">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-rose-100">Alert</p>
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
    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
      <div class="rounded-2xl border border-admin-forest/30 bg-white p-4 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Pending requests</p>
        <p class="mt-2 text-3xl font-bold text-admin-forest">{{ summary.pending }}</p>
        <p class="text-xs text-gray-400 mt-1">Awaiting approval</p>
      </div>
      <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Approved</p>
        <p class="mt-2 text-3xl font-bold text-emerald-700">{{ summary.approved }}</p>
        <p class="text-xs text-emerald-600 mt-1">Ready for dispatch</p>
      </div>
      <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-rose-700">Rejected</p>
        <p class="mt-2 text-3xl font-bold text-rose-700">{{ summary.rejected }}</p>
        <p class="text-xs text-rose-600 mt-1">Needs attention</p>
      </div>
      <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-600">Assigned</p>
        <p class="mt-2 text-3xl font-bold text-slate-700">{{ summary.assigned }}</p>
        <p class="text-xs text-slate-500 mt-1">Drivers dispatched</p>
      </div>
      <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Unassigned</p>
        <p class="mt-2 text-3xl font-bold text-amber-700">{{ summary.unassigned }}</p>
        <p class="text-xs text-amber-600 mt-1">Needs driver</p>
      </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
      <div class="grid gap-3 lg:grid-cols-5">
        <div class="lg:col-span-2">
          <label class="text-xs font-semibold uppercase tracking-wider text-slate-500">Search</label>
          <div class="mt-2 flex gap-2">
            <input
              v-model="filters.search"
              type="search"
              placeholder="Order number, customer name..."
              class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30"
              @keyup.enter="fetchOrders"
            />
            <button
              class="rounded-xl bg-admin-forest px-4 py-2 text-sm font-semibold text-white hover:bg-admin-black"
              @click="fetchOrders"
            >
              Go
            </button>
          </div>
        </div>
        <div>
          <label class="text-xs font-semibold uppercase tracking-wider text-slate-500">Request status</label>
          <select v-model="filters.request_status" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" @change="fetchOrders">
            <option value="all">All</option>
            <option value="pending">Pending</option>
            <option value="approved">Approved</option>
            <option value="rejected">Rejected</option>
          </select>
        </div>
        <div>
          <label class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pickup status</label>
          <select v-model="filters.pickup_status" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" @change="fetchOrders">
            <option value="all">All</option>
            <option value="awaiting_pickup">Pending</option>
            <option value="picked_up">Picked up</option>
            <option value="delivered">Delivered</option>
          </select>
        </div>
      </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
      <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
          <div>
            <h3 class="text-sm font-semibold text-slate-900">Delivery requests</h3>
            <p class="text-xs text-slate-500">Track delivery status and assignments.</p>
          </div>
          <button class="text-xs font-semibold text-admin-forest hover:text-admin-black" @click="refreshAll">
            Refresh
          </button>
        </div>

        <div v-if="loadingOrders" class="p-10 text-center text-slate-400">Loading deliveries...</div>
        <div v-else class="overflow-x-auto">
          <table class="min-w-full divide-y divide-slate-100">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-500">
              <tr>
                <th class="px-4 py-3">Order</th>
                <th class="px-4 py-3">Customer</th>
                <th class="px-4 py-3">Request</th>
                <th class="px-4 py-3">Driver</th>
                <th class="px-4 py-3">Delivery status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr v-for="order in orders" :key="order.id" class="hover:bg-slate-50">
                <td class="px-4 py-3">
                  <div class="text-sm font-semibold text-slate-900">{{ order.order_number || `#${order.id}` }}</div>
                  <div class="text-xs text-slate-500">{{ formatDate(order.delivery_requested_at || order.created_at) }}</div>
                </td>
                <td class="px-4 py-3">
                  <div class="text-sm text-slate-700">{{ order.customer?.name || 'Customer' }}</div>
                  <div class="text-xs text-slate-500">{{ order.customer?.phone || order.customer?.email || 'No contact' }}</div>
                </td>
                <td class="px-4 py-3">
                  <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold" :class="requestStatusClass(order.delivery_request_status)">
                    {{ formatRequestStatus(order.delivery_request_status) }}
                  </span>
                </td>
                <td class="px-4 py-3">
                  <div class="text-sm text-slate-700">{{ order.driver?.name || 'Unassigned' }}</div>
                  <div class="text-xs text-slate-500">{{ order.driver?.phone || '' }}</div>
                </td>
                <td class="px-4 py-3">
                  <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold" :class="pickupStatusClass(order.pickup_status)">
                    {{ order.pickup_status_label || 'Pending' }}
                  </span>
                </td>
              </tr>
              <tr v-if="orders.length === 0">
                <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-400">
                  No delivery requests found.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </section>

  </div>
</template>

<script>
import axios from 'axios'

export default {
  name: 'DeliveryDesk',
  props: {
    apiBase: { type: String, required: true },
  },
  data() {
    return {
      orders: [],
      summary: { pending: 0, approved: 0, rejected: 0, assigned: 0, unassigned: 0 },
      filters: {
        search: '',
        request_status: 'all',
        pickup_status: 'all',
      },
      loadingOrders: false,
      pendingAlertInterval: null,
      pendingAlertVisible: false,
    }
  },
  computed: {
    pendingCounts() {
      let pending = 0
      let pickedUp = 0
      this.orders.forEach((order) => {
        const status = String(order.pickup_status || '').toLowerCase()
        if (status === 'delivered') return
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
    this.fetchOrders()
    this.startPendingAlert()
  },
  beforeUnmount() {
    this.stopPendingAlert()
  },
  methods: {
    async refreshAll() {
      await this.fetchOrders()
    },
    async fetchOrders() {
      this.loadingOrders = true
      try {
        const { data } = await axios.get(this.apiBase, {
          params: { ...this.filters },
          withCredentials: true,
        })
        this.orders = data.orders || []
        this.summary = data.summary || this.summary
        this.checkPendingAlert()
      } catch (error) {
        console.error('Failed to load deliveries', error)
        this.orders = []
        if (window.AppToast) window.AppToast('Failed to load deliveries.', 'error')
      } finally {
        this.loadingOrders = false
      }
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
    hasPendingDeliveries() {
      return this.orders.some((order) => {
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
      try {
        const AudioContext = window.AudioContext || window.webkitAudioContext
        if (!AudioContext) return
        const context = new AudioContext()
        const oscillator = context.createOscillator()
        const gain = context.createGain()
        oscillator.type = 'sine'
        oscillator.frequency.value = 440
        gain.gain.value = 0.05
        oscillator.connect(gain)
        gain.connect(context.destination)
        oscillator.start()
        oscillator.stop(context.currentTime + 0.25)
        oscillator.onended = () => context.close()
      } catch (error) {
        console.warn('Beep failed', error)
      }
    },
    requestStatusClass(status) {
      switch (String(status || 'pending')) {
        case 'approved':
          return 'bg-emerald-100 text-emerald-700'
        case 'rejected':
          return 'bg-rose-100 text-rose-700'
        default:
          return 'bg-amber-100 text-amber-700'
      }
    },
    pickupStatusClass(status) {
      switch (String(status || 'awaiting_pickup')) {
        case 'picked_up':
          return 'bg-blue-100 text-blue-700'
        case 'delivered':
          return 'bg-emerald-100 text-emerald-700'
        default:
          return 'bg-slate-100 text-slate-700'
      }
    },
    formatRequestStatus(status) {
      const value = String(status || 'pending')
      return value.charAt(0).toUpperCase() + value.slice(1)
    },
    formatDate(value) {
      if (!value) return 'Unknown'
      const date = new Date(value)
      return isNaN(date.getTime()) ? 'Unknown' : date.toLocaleDateString()
    },
  },
}
</script>
