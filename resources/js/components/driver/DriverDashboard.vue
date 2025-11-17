<template>
  <DriverLayout pageTitle="My Deliveries" pageDescription="Orders that are currently assigned to you.">
    <section id="profile" class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 mb-6">
      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex items-center gap-4">
          <div class="h-14 w-14 rounded-2xl bg-amber-100 text-amber-700 font-semibold text-xl flex items-center justify-center">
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
            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800"
          >
            Manage profile
          </a>
          <a
            href="/driver/support"
            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-amber-500 text-white text-sm font-semibold hover:bg-amber-600"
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
        <p class="text-xs uppercase tracking-[0.35em] text-amber-500">In transit</p>
        <p class="text-3xl font-semibold text-amber-600 mt-2">{{ stats.pending }}</p>
        <p class="text-sm text-slate-500 mt-1">Not yet confirmed</p>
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
                <button
                  v-if="order.delivery_qr_url"
                  class="mt-2 inline-flex items-center gap-1 text-xs text-amber-600 hover:text-amber-700"
                  @click="copyLink(order.delivery_qr_url)"
                >
                  Copy confirmation link
                </button>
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
                <p class="text-xs text-slate-500" v-if="order.delivery_confirmed_at">Confirmed {{ formatDate(order.delivery_confirmed_at) }}</p>
              </td>
              <td class="px-6 py-4">
                <button
                  v-if="order.delivery_qr_token"
                  class="inline-flex items-center gap-2 rounded-lg border border-emerald-500 text-emerald-700 px-3 py-1.5 text-xs font-semibold hover:bg-emerald-50 disabled:opacity-50"
                  :disabled="confirmingId === order.id || !!order.delivery_confirmed_at"
                  @click="confirmOrder(order)"
                >
                  <span v-if="confirmingId === order.id" class="h-4 w-4 rounded-full border-2 border-emerald-600 border-t-transparent animate-spin"></span>
                  <span>{{ order.delivery_confirmed_at ? 'Completed' : 'Mark delivered' }}</span>
                </button>
                <p v-else class="text-xs text-slate-500">Waiting for QR token</p>
                <button
                  v-if="order.delivery_qr_url"
                  class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-amber-600 hover:text-amber-700"
                  @click="openQrModal(order)"
                  type="button"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4 4h7l2 2h7v14H4z" />
                  </svg>
                  Show QR
                </button>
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
        v-if="qrModal.visible"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/70 backdrop-blur-sm px-4"
        @click.self="closeQrModal"
      >
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full">
          <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
              <p class="text-xs uppercase tracking-[0.35em] text-slate-400">Order</p>
              <h3 class="text-lg font-semibold text-slate-900">#{{ qrModal.orderNumber || '�' }}</h3>
            </div>
            <button class="text-slate-400 hover:text-slate-600" @click="closeQrModal">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
          <div class="px-6 py-6 text-center">
            <div v-if="qrModal.loading" class="py-10 text-slate-500 text-sm">Generating QR code...</div>
            <div v-else-if="qrModal.error" class="py-10 text-rose-500 text-sm">{{ qrModal.error }}</div>
            <div v-else>
              <img
                v-if="qrModal.src"
                :src="qrModal.src"
                alt="Delivery confirmation QR code"
                class="mx-auto w-56 h-56 border border-slate-100 rounded-xl shadow-inner"
              />
              <p class="mt-4 text-sm text-slate-600 break-all">{{ qrModal.link }}</p>
            </div>
          </div>
          <div class="px-6 py-4 border-t border-slate-100 flex justify-between">
            <button
              class="text-sm text-slate-600 hover:text-slate-900"
              @click="copyLink(qrModal.link)"
              :disabled="!qrModal.link"
            >
              Copy link
            </button>
            <button
              class="inline-flex items-center gap-2 rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600 disabled:opacity-50"
              :disabled="!qrModal.link"
              @click="openConfirmLink"
            >
              Open link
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
import QRCode from 'qrcode'

export default {
  name: 'DriverDashboard',
  components: { DriverLayout },
  data() {
    return {
      orders: [],
      loading: true,
      error: '',
      confirmingId: null,
      driverProfile: null,
      profileLoading: true,
      summary: {
        total: 0,
        delivered: 0,
        pending: 0
      },
      qrModal: {
        visible: false,
        loading: false,
        src: '',
        link: '',
        orderNumber: '',
        error: ''
      }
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
      const fallbackDelivered = this.orders.filter((order) => Boolean(order.delivery_confirmed_at)).length
      const fallbackPending = fallbackTotal - fallbackDelivered
      return {
        total: this.summary.total ?? fallbackTotal,
        delivered: this.summary.delivered ?? fallbackDelivered,
        pending: this.summary.pending ?? fallbackPending
      }
    },
    recentOrders() {
      return this.orders.slice(0, 5)
    },
  },
  mounted() {
    this.loadOrders()
    this.loadProfile()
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
      } catch (error) {
        console.error('Failed to load driver orders', error)
        this.error = error.response?.data?.message || 'Failed to load deliveries'
      } finally {
        this.loading = false
      }
    },
    formatDate(value) {
      if (!value) return '�'
      const parsed = new Date(value)
      return Number.isNaN(parsed.getTime()) ? '�' : parsed.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
    },
    statusLabel(order) {
      if (order.delivery_confirmed_at) return 'Delivered'
      const status = String(order.pickup_status || order.status || '').toLowerCase()
      if (status === 'in_transit') return 'In transit'
      if (status === 'picked_up') return 'Picked up'
      return 'Awaiting pickup'
    },
    statusClass(order) {
      if (order.delivery_confirmed_at) return 'bg-emerald-100 text-emerald-700'
      const status = String(order.pickup_status || '').toLowerCase()
      if (status === 'picked_up' || status === 'in_transit') return 'bg-amber-100 text-amber-700'
      return 'bg-slate-100 text-slate-600'
    },
    async confirmOrder(order) {
      if (!order.delivery_qr_token) return
      this.confirmingId = order.id
      try {
        const { data } = await axios.post('/api/driver/orders/confirm', { token: order.delivery_qr_token }, { withCredentials: true })
        if (data?.order) {
          this.mergeOrder(data.order)
        }
      } catch (error) {
        console.error('Failed to confirm delivery', error)
        alert(error.response?.data?.message || 'Failed to confirm delivery')
      } finally {
        this.confirmingId = null
      }
    },
    copyLink(link) {
      navigator.clipboard?.writeText(link).then(() => {
        window.dispatchEvent(new CustomEvent('toast', { detail: { message: 'Link copied' } }))
      }).catch(() => {
        alert(link)
      })
    },
    mergeOrder(updated) {
      const idx = this.orders.findIndex((o) => o.id === updated.id)
      if (idx !== -1) {
        this.orders.splice(idx, 1, { ...this.orders[idx], ...updated })
      }
    },
    async openQrModal(order) {
      if (!order?.delivery_qr_url) return
      this.qrModal.visible = true
      this.qrModal.loading = true
      this.qrModal.error = ''
      this.qrModal.src = ''
      this.qrModal.link = order.delivery_qr_url
      this.qrModal.orderNumber = order.order_number
      try {
        this.qrModal.src = await QRCode.toDataURL(order.delivery_qr_url, {
          width: 256,
          margin: 1,
          errorCorrectionLevel: 'M'
        })
      } catch (error) {
        console.error('Failed to generate QR code', error)
        this.qrModal.error = 'Unable to generate QR code.'
      } finally {
        this.qrModal.loading = false
      }
    },
    closeQrModal() {
      this.qrModal.visible = false
      this.qrModal.loading = false
      this.qrModal.src = ''
      this.qrModal.link = ''
      this.qrModal.orderNumber = ''
      this.qrModal.error = ''
    },
    openConfirmLink() {
      if (this.qrModal.link) {
        window.open(this.qrModal.link, '_blank')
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



