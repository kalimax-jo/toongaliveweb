<template>
  <DriverLayout pageTitle="My Deliveries" pageDescription="Orders that are currently assigned to you.">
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
    <section id="profile" class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 mb-6">
      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex items-center gap-4">
          <div class="h-14 w-14 rounded-2xl bg-admin-forest/10 text-admin-forest font-semibold text-xl flex items-center justify-center">
            {{ profileInitials }}
          </div>
          <div>
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-slate-500">Driver profile</p>
            <h2 class="text-2xl font-semibold text-slate-900">
              {{ driverProfile?.name || 'Driver' }}
            </h2>
            <p class="text-sm text-slate-600">
              {{ driverProfile?.email || (profileLoading ? 'Loading profile…' : 'No email on file') }}
            </p>
            <p class="text-sm text-slate-600">
              {{ driverProfile?.phone ? 'Phone: ' + driverProfile.phone : 'Phone number not set' }}
            </p>
          </div>
        </div>
        <div class="flex flex-wrap gap-3">
          <button
            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-200 text-sm font-semibold text-slate-700 hover:bg-slate-50"
            @click="loadProfile"
            :disabled="profileLoading"
          >
            <span v-if="profileLoading" class="h-4 w-4 rounded-full border-2 border-slate-400 border-t-transparent animate-spin"></span>
            Refresh profile
          </button>
          <a
            href="/driver/profile"
            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-admin-black text-white text-sm font-semibold hover:bg-admin-forest"
          >
            Manage profile
          </a>
          <a
            href="/driver/support"
            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-admin-green text-white text-sm font-semibold hover:bg-admin-forest"
          >
            Contact support
          </a>
        </div>
      </div>
      <div class="mt-4">
        <a href="/driver/deliveries" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
          View all deliveries
        </a>
      </div>
    </section>

    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
      <article class="bg-white rounded-xl shadow-sm border border-slate-100 p-4">
        <p class="text-xs uppercase tracking-[0.35em] text-slate-500">Assigned</p>
        <p class="text-3xl font-semibold text-slate-900 mt-2">{{ stats.total }}</p>
        <p class="text-sm text-slate-500 mt-1">Orders waiting for delivery</p>
      </article>
      <article class="bg-white rounded-xl shadow-sm border border-slate-100 p-4">
        <p class="text-xs uppercase tracking-[0.35em] text-admin-green">Pending</p>
        <p class="text-3xl font-semibold text-admin-green mt-2">{{ stats.pending }}</p>
        <p class="text-sm text-slate-500 mt-1">Waiting for pickup confirmation</p>
      </article>
      <article class="bg-white rounded-xl shadow-sm border border-slate-100 p-4">
        <p class="text-xs uppercase tracking-[0.35em] text-emerald-500">Delivered</p>
        <p class="text-3xl font-semibold text-emerald-600 mt-2">{{ stats.delivered }}</p>
        <p class="text-sm text-slate-500 mt-1">Confirmed deliveries</p>
      </article>
    </section>

    <section id="recent-deliveries" class="bg-white rounded-2xl shadow-sm border border-slate-100">
      <header class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
        <div>
          <h3 class="text-lg font-semibold text-slate-900">Recent deliveries</h3>
          <p class="text-sm text-slate-500">Latest assignments requiring your attention.</p>
        </div>
        <div class="flex gap-2">
          <a href="/driver/deliveries" class="inline-flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
            View all
          </a>
          <button
            @click="loadOrders"
            class="inline-flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4 4v5h.582m15.356 2A8 8 0 116.582 9" />
            </svg>
            Refresh
          </button>
        </div>
      </header>
      <div v-if="loading" class="py-12 text-center text-slate-500">Loading orders...</div>
      <div v-else-if="error" class="py-12 text-center text-rose-500">{{ error }}</div>
      <div v-else class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100 text-sm">
          <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
            <tr>
              <th class="px-6 py-3 text-left">Order</th>
              <th class="px-6 py-3 text-left">Customer</th>
              <th class="px-6 py-3 text-left">Status</th>
              <th class="px-6 py-3 text-left">Assigned</th>
              <th class="px-6 py-3 text-left">Confirm</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-slate-100">
            <tr v-for="order in recentOrders" :key="order.id">
              <td class="px-6 py-4">
                <p class="font-semibold text-slate-900">#{{ order.order_number }}</p>
                <p class="text-xs text-slate-500">{{ formatDate(order.created_at) }}</p>
                <ul v-if="order.items?.length" class="mt-3 space-y-1 text-xs text-slate-600">
                  <li
                    v-for="(item, idx) in order.items.slice(0, 3)"
                    :key="item.id || idx"
                  >
                    <span class="font-semibold">{{ item.quantity }}x</span>
                    {{ item.name }}
                  </li>
                  <li v-if="order.items.length > 3" class="text-slate-400">
                    +{{ order.items.length - 3 }} more items
                  </li>
                </ul>
              </td>
              <td class="px-6 py-4">
                <p class="text-sm font-medium text-slate-900">{{ order.customer || '\u2014' }}</p>
                <p v-if="order.customer_phone" class="text-xs text-slate-500">{{ order.customer_phone }}</p>
                <p class="text-xs text-slate-500">{{ order.vendor || 'Not set' }}</p>
                <div v-if="order.shipping_address" class="text-xs text-slate-500 mt-2 space-y-1">
                  <p class="font-semibold text-slate-700">Deliver to:</p>
                  <p>{{ formatAddress(order.shipping_address) }}</p>
                  <p v-if="order.shipping_address.instructions" class="italic text-slate-400">
                    Note: {{ order.shipping_address.instructions }}
                  </p>
                </div>
              </td>
              <td class="px-6 py-4">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium" :class="statusClass(order)">
                  {{ statusLabel(order) }}
                </span>
              </td>
              <td class="px-6 py-4">
                <p class="text-sm font-medium text-slate-900">{{ order.pickup_status_label }}</p>
                <p class="text-xs text-slate-500" v-if="order.delivery_confirmed_at">Delivered {{ formatDate(order.delivery_confirmed_at) }}</p>
                <p class="text-xs text-slate-500" v-else-if="order.picked_up_at">Picked up {{ formatDate(order.picked_up_at) }}</p>
                <p v-if="getBonusSnapshot(order)" class="text-xs text-slate-500">
                  Bonus: {{ formatMoney(getBonusSnapshot(order).currentAmount) }}
                </p>
              </td>
              <td class="px-6 py-4">
                <button
                  v-if="order.delivery_qr_token && !order.picked_up_at"
                  class="inline-flex items-center gap-2 rounded-lg border border-emerald-500 text-emerald-700 px-3 py-1.5 text-xs font-semibold hover:bg-emerald-50 disabled:opacity-50"
                  :disabled="confirmingPickupId === order.id"
                  @click="openConfirmModal('pickup', order)"
                >
                  <span v-if="confirmingPickupId === order.id" class="h-4 w-4 rounded-full border-2 border-emerald-600 border-t-transparent animate-spin"></span>
                  <span>Confirm pickup</span>
                </button>
                <button
                  v-else-if="order.picked_up_at && !order.delivery_confirmed_at"
                  class="inline-flex items-center gap-2 rounded-lg border border-sky-500 text-sky-700 px-3 py-1.5 text-xs font-semibold hover:bg-sky-50 disabled:opacity-50"
                  :disabled="confirmingDeliveryId === order.id"
                  @click="openConfirmModal('delivery', order)"
                >
                  <span v-if="confirmingDeliveryId === order.id" class="h-4 w-4 rounded-full border-2 border-sky-600 border-t-transparent animate-spin"></span>
                  <span>Confirm delivery</span>
                </button>
                <p v-else class="text-xs text-slate-500">Delivered</p>
              </td>
            </tr>
            <tr v-if="!recentOrders.length">
              <td colspan="5" class="px-6 py-10 text-center text-slate-500">No deliveries have been assigned yet.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

    <transition name="fade">
      <div
        v-if="confirmModal.visible"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm px-4"
        @click.self="closeConfirmModal"
      >
        <div class="w-full max-w-sm rounded-2xl border border-slate-800 bg-admin-black text-white shadow-2xl">
          <div class="px-6 py-5">
            <p class="text-xs uppercase tracking-[0.35em] text-admin-green">Confirm action</p>
            <h3 class="mt-2 text-lg font-semibold">Are you sure?</h3>
            <p class="mt-2 text-sm text-slate-300">
              {{ confirmModal.type === 'delivery'
                ? 'Confirm that this order has been delivered to the customer.'
                : 'Confirm that you have picked up this order.' }}
            </p>
          </div>
          <div class="flex items-center justify-end gap-3 border-t border-slate-800 px-6 py-4">
            <button
              class="rounded-lg border border-slate-700 px-4 py-2 text-sm font-semibold text-slate-200 hover:bg-slate-800"
              @click="closeConfirmModal"
              type="button"
            >
              Cancel
            </button>
            <button
              class="rounded-lg bg-admin-green px-4 py-2 text-sm font-semibold text-white hover:bg-admin-forest"
              @click="confirmModal.type === 'delivery' ? confirmDelivery(confirmModal.order) : confirmPickup(confirmModal.order)"
              type="button"
            >
              Confirm
            </button>
          </div>
        </div>
      </div>
    </transition>
  </DriverLayout>
</template>

<script>
import axios from 'axios'
import DriverLayout from './DriverLayout.vue'

export default {
  name: 'DriverDashboard',
  components: { DriverLayout },
  data() {
    return {
      orders: [],
      loading: true,
      error: '',
      confirmingPickupId: null,
      confirmingDeliveryId: null,
      driverProfile: null,
      profileLoading: true,
      summary: {
        total: 0,
        picked_up: 0,
        delivered: 0,
        pending: 0
      },
      pendingAlertInterval: null,
      pendingAlertVisible: false,
      bonusAlertInterval: null,
      bonusNoticeState: {},
      bonusAlerts: [],
      bonusAlertId: 0,
      confirmModal: {
        visible: false,
        type: '',
        order: null
      },
    }
  },
  computed: {
    profileInitials() {
      if (this.driverProfile?.name) {
        return this.driverProfile.name
          .split(' ')
          .filter(Boolean)
          .map((n) => n[0]?.toUpperCase())
          .join('')
          .slice(0, 2)
      }
      return 'DR'
    },
    stats() {
      const fallbackTotal = this.orders.length
      const fallbackPickedUp = this.orders.filter((order) => Boolean(order.picked_up_at)).length
      const fallbackDelivered = this.orders.filter((order) => Boolean(order.delivery_confirmed_at)).length
      const fallbackPending = fallbackTotal - fallbackPickedUp
      const delivered = this.summary.delivered ?? fallbackDelivered
      const pickedUp = this.summary.picked_up ?? fallbackPickedUp
      return {
        total: this.summary.total ?? fallbackTotal,
        pickedUp,
        delivered,
        pending: this.summary.pending ?? fallbackPending
      }
    },
    recentOrders() {
      return this.orders.slice(0, 5)
    },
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
    this.loadProfile()
    this.startPendingAlert()
    this.startBonusAlerts()
  },
  beforeUnmount() {
    this.stopPendingAlert()
    this.stopBonusAlerts()
  },
  methods: {
    async loadProfile() {
      this.profileLoading = true
      try {
        const { data } = await axios.get('/api/driver/me', { withCredentials: true })
        this.driverProfile = data?.driver || null
      } catch (error) {
        console.error('Failed to load driver profile', error)
      } finally {
        this.profileLoading = false
      }
    },
    async loadOrders() {
      this.loading = true
      this.error = ''
      try {
        const { data } = await axios.get('/api/driver/orders', {
          params: { limit: 8 },
          withCredentials: true
        })
        this.orders = Array.isArray(data?.orders) ? data.orders : []
        if (data?.summary) {
          this.summary = data.summary
        }
        this.checkPendingAlert()
        this.checkBonusAlerts()
      } catch (error) {
        console.error('Failed to load driver orders', error)
        this.error = error.response?.data?.message || 'Failed to load deliveries'
      } finally {
        this.loading = false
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
      const timeSinceStart = Math.max(0, elapsedMinutes - maxMinutes)
      const timeToNextDeduction = intervalMinutes > 0
        ? intervalMinutes - (timeSinceStart % intervalMinutes)
        : null

      return {
        baseAmount,
        maxMinutes,
        intervalMinutes,
        deductAmount,
        deductions,
        currentAmount,
        timeToFirstDeduction,
        timeToNextDeduction,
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
      if (!value) return '�'
      const parsed = new Date(value)
      return Number.isNaN(parsed.getTime()) ? '�' : parsed.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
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
      if (order.picked_up_at || status === 'picked_up') return 'bg-admin-forest/10 text-admin-forest'
      return 'bg-slate-100 text-slate-600'
    },
    openConfirmModal(type, order) {
      this.confirmModal = { visible: true, type, order }
    },
    closeConfirmModal() {
      this.confirmModal = { visible: false, type: '', order: null }
    },
    async confirmPickup(order) {
      if (!order.delivery_qr_token) return
      this.closeConfirmModal()
      this.confirmingPickupId = order.id
      try {
        const { data } = await axios.post('/api/driver/orders/confirm', { token: order.delivery_qr_token }, { withCredentials: true })
        if (data?.order) {
          this.mergeOrder(data.order)
        }
      } catch (error) {
        console.error('Failed to confirm pickup', error)
        alert(error.response?.data?.message || 'Failed to confirm pickup')
      } finally {
        this.confirmingPickupId = null
      }
    },
    async confirmDelivery(order) {
      if (!order?.id) return
      this.closeConfirmModal()
      this.confirmingDeliveryId = order.id
      try {
        const { data } = await axios.post(`/api/driver/orders/${order.id}/confirm-delivery`, {}, { withCredentials: true })
        if (data?.order) {
          this.mergeOrder(data.order)
          const finalAmount = data.order?.delivery_bonus?.final_amount
          if (finalAmount !== null && finalAmount !== undefined) {
            this.pushBonusAlert(
              `Delivery completed. Bonus earned: ${this.formatMoney(finalAmount)}.`,
              'success'
            )
          } else {
            this.pushBonusAlert('Delivery completed.', 'success')
          }
        }
      } catch (error) {
        console.error('Failed to confirm delivery', error)
        alert(error.response?.data?.message || 'Failed to confirm delivery')
      } finally {
        this.confirmingDeliveryId = null
      }
    },
    mergeOrder(updated) {
      const idx = this.orders.findIndex((o) => o.id === updated.id)
      if (idx !== -1) {
        this.orders.splice(idx, 1, { ...this.orders[idx], ...updated })
      }
    },
    formatAddress(address) {
      if (!address) {
        return 'Address not provided'
      }
      const parts = [
        address.line1,
        address.line2,
        address.city,
        address.state,
        address.country
      ].filter(Boolean)
      return parts.length ? parts.join(', ') : 'Address not provided'
    }
  },
}
</script>




