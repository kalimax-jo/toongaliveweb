<template>
  <div class="min-h-screen bg-slate-50 py-10">
    <div class="max-w-6xl mx-auto px-4 space-y-6">
      <div v-if="loading" class="bg-white rounded-2xl shadow p-10 text-center text-slate-500">
        Loading your account...
      </div>

      <div v-else-if="error" class="bg-white rounded-2xl shadow p-10 text-center">
        <p class="text-rose-600 font-semibold mb-3">{{ error }}</p>
        <button
          class="px-4 py-2 rounded-lg bg-amber-500 text-white font-semibold hover:bg-amber-600"
          @click="loadOverview"
        >
          Try again
        </button>
      </div>

      <template v-else>
        <section class="bg-white rounded-2xl shadow p-6 flex flex-col gap-6">
          <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
            <div>
              <p class="text-xs uppercase tracking-[0.35em] text-amber-600">Account center</p>
              <h1 class="text-3xl font-semibold text-slate-900 mt-1">
                {{ overview.user?.name || 'User' }}
              </h1>
              <p class="text-sm text-slate-500">
                {{ overview.user?.email }}
                <span v-if="overview.user?.phone" class="ml-2">· {{ overview.user.phone }}</span>
              </p>
              <p class="text-xs text-slate-400 mt-1">
                Member since {{ formatDate(overview.user?.joined_at) }}
              </p>
            </div>
            <div class="flex flex-wrap gap-3">
              <a
                href="/account/payment-methods"
                class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
              >
                Manage payments
              </a>
              <a
                href="/account/address"
                class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
              >
                Manage addresses
              </a>
              <a
                v-if="overview.user?.role === 'driver'"
                href="/driver/dashboard"
                class="inline-flex items-center gap-2 rounded-xl bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600"
              >
                Driver dashboard
              </a>
            </div>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-xl border border-slate-100 p-4 bg-gradient-to-br from-white to-amber-50">
              <p class="text-xs uppercase tracking-[0.3em] text-amber-500">Miles</p>
              <p class="text-3xl font-semibold text-slate-900 mt-2">{{ overview.miles?.available ?? 0 }}</p>
              <p class="text-xs text-slate-500">Available of {{ overview.miles?.total ?? 0 }} total</p>
            </div>
            <div class="rounded-xl border border-slate-100 p-4">
              <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Orders</p>
              <p class="text-3xl font-semibold text-slate-900 mt-2">{{ overview.orders?.counts?.total ?? 0 }}</p>
              <p class="text-xs text-slate-500">{{ (overview.orders?.counts?.open ?? 0) }} open orders</p>
            </div>
            <div class="rounded-xl border border-slate-100 p-4">
              <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Deliveries</p>
              <p class="text-3xl font-semibold text-slate-900 mt-2">{{ overview.deliveries?.count ?? 0 }}</p>
              <p class="text-xs text-slate-500">Active drop-offs</p>
            </div>
            <div class="rounded-xl border border-slate-100 p-4">
              <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Payments</p>
              <p class="text-3xl font-semibold text-slate-900 mt-2">
                {{ paymentMethodCount }}
              </p>
              <p class="text-xs text-slate-500">Wallets & cards saved</p>
            </div>
          </div>
        </section>

        <nav class="bg-white rounded-2xl shadow px-4 py-3 flex flex-wrap gap-2">
          <button
            v-for="tab in tabs"
            :key="tab.id"
            :class="[
              'px-4 py-2 rounded-lg text-sm font-semibold transition',
              activeTab === tab.id ? 'bg-slate-900 text-white' : 'text-slate-500 hover:text-slate-900'
            ]"
            @click="setTab(tab.id)"
          >
            {{ tab.label }}
          </button>
        </nav>

        <section v-show="activeTab === 'overview'" class="space-y-6">
          <div class="bg-white rounded-2xl shadow p-6">
            <header class="flex items-center justify-between mb-4">
              <div>
                <h3 class="text-lg font-semibold text-slate-900">Recent orders</h3>
                <p class="text-sm text-slate-500">Track your latest purchases</p>
              </div>
              <router-link to="/orders" class="text-sm text-amber-600 hover:text-amber-700">View all</router-link>
            </header>
            <AccountOrdersTable :orders="overview.orders?.recent || []" />
          </div>
          <div class="bg-white rounded-2xl shadow p-6">
            <header class="flex items-center justify-between mb-4">
              <div>
                <h3 class="text-lg font-semibold text-slate-900">Miles activity</h3>
                <p class="text-sm text-slate-500">Last 10 rewards and redemptions</p>
              </div>
              <router-link to="/rewards" class="text-sm text-amber-600 hover:text-amber-700">Redeem miles</router-link>
            </header>
            <MilesHistory :history="overview.miles?.history || []" />
          </div>
        </section>

        <section v-show="activeTab === 'orders'" class="bg-white rounded-2xl shadow p-6">
          <header class="flex items-center justify-between mb-4">
            <div>
              <h3 class="text-lg font-semibold text-slate-900">My orders</h3>
              <p class="text-sm text-slate-500">Full history of purchases</p>
            </div>
            <router-link to="/orders" class="text-sm text-amber-600 hover:text-amber-700">Go to orders</router-link>
          </header>
          <AccountOrdersTable :orders="overview.orders?.recent || []" show-status />
        </section>

        <section v-show="activeTab === 'deliveries'" class="bg-white rounded-2xl shadow p-6">
          <header class="mb-4">
            <h3 class="text-lg font-semibold text-slate-900">Active deliveries</h3>
            <p class="text-sm text-slate-500">Packages that are being fulfilled</p>
          </header>
          <div v-if="!overview.deliveries?.active?.length" class="text-sm text-slate-500">
            You have no deliveries at the moment.
          </div>
          <div v-else class="space-y-4">
            <article
              v-for="delivery in overview.deliveries.active"
              :key="delivery.id"
              class="border border-slate-100 rounded-xl p-4"
            >
              <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                  <p class="text-sm font-semibold text-slate-900">Order #{{ delivery.order_number }}</p>
                  <p class="text-xs text-slate-500">
                    Status: <span class="font-semibold">{{ delivery.pickup_status || 'Awaiting pickup' }}</span>
                  </p>
                </div>
                <div class="text-right text-xs text-slate-500">
                  <p v-if="delivery.driver_name">
                    Driver: <span class="font-semibold text-slate-900">{{ delivery.driver_name }}</span>
                  </p>
                  <p v-if="delivery.driver_phone">{{ delivery.driver_phone }}</p>
                </div>
              </div>
              <p class="text-xs text-slate-500 mt-2">
                {{ formatAddress(delivery.shipping_address) }}
              </p>
            </article>
          </div>
        </section>

        <section v-show="activeTab === 'miles'" class="bg-white rounded-2xl shadow p-6 space-y-5">
          <header>
            <h3 class="text-lg font-semibold text-slate-900">Miles wallet</h3>
            <p class="text-sm text-slate-500">Earn more by shopping on Toonga</p>
          </header>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="rounded-xl border border-slate-100 p-4">
              <p class="text-xs text-slate-400 uppercase tracking-[0.3em]">Total miles</p>
              <p class="text-2xl font-semibold text-slate-900 mt-1">{{ overview.miles?.total ?? 0 }}</p>
            </div>
            <div class="rounded-xl border border-slate-100 p-4">
              <p class="text-xs text-slate-400 uppercase tracking-[0.3em]">Available</p>
              <p class="text-2xl font-semibold text-slate-900 mt-1">{{ overview.miles?.available ?? 0 }}</p>
            </div>
            <div class="rounded-xl border border-slate-100 p-4">
              <p class="text-xs text-slate-400 uppercase tracking-[0.3em]">Used</p>
              <p class="text-2xl font-semibold text-slate-900 mt-1">{{ overview.miles?.used ?? 0 }}</p>
            </div>
          </div>
          <MilesHistory :history="overview.miles?.history || []" />
        </section>

        <section v-show="activeTab === 'payments'" class="bg-white rounded-2xl shadow p-6 space-y-5">
          <header class="flex items-center justify-between">
            <div>
              <h3 class="text-lg font-semibold text-slate-900">Payment methods</h3>
              <p class="text-sm text-slate-500">Mobile money wallets and cards</p>
            </div>
            <a href="/account/payment-methods" class="text-sm text-amber-600 hover:text-amber-700">Manage</a>
          </header>
          <div class="grid md:grid-cols-2 gap-4">
            <article class="border border-slate-100 rounded-xl p-4">
              <h4 class="font-semibold text-slate-900 mb-2">Mobile money</h4>
              <div v-if="!overview.payments?.mobile_money?.length" class="text-sm text-slate-500">No wallets saved yet.</div>
              <ul v-else class="space-y-3">
                <li
                  v-for="wallet in overview.payments.mobile_money"
                  :key="wallet.id"
                  class="flex items-center justify-between text-sm"
                >
                  <div>
                    <p class="font-semibold text-slate-900">{{ wallet.name || wallet.provider || 'Wallet' }}</p>
                    <p class="text-xs text-slate-500">{{ wallet.phone }}</p>
                  </div>
                  <span
                    v-if="wallet.is_default"
                    class="text-xs px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700"
                  >
                    Default
                  </span>
                </li>
              </ul>
            </article>
            <article class="border border-slate-100 rounded-xl p-4">
              <h4 class="font-semibold text-slate-900 mb-2">Cards</h4>
              <div v-if="!overview.payments?.cards?.length" class="text-sm text-slate-500">No cards on file.</div>
              <ul v-else class="space-y-3">
                <li
                  v-for="card in overview.payments.cards"
                  :key="card.id"
                  class="flex items-center justify-between text-sm"
                >
                  <div>
                    <p class="font-semibold text-slate-900">{{ card.brand || 'Card' }} · **** {{ card.last4 }}</p>
                    <p class="text-xs text-slate-500">Expires {{ card.expiry_month }}/{{ card.expiry_year }}</p>
                  </div>
                  <span
                    v-if="card.is_default"
                    class="text-xs px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700"
                  >
                    Default
                  </span>
                </li>
              </ul>
            </article>
          </div>
        </section>

        <section v-show="activeTab === 'address'" class="bg-white rounded-2xl shadow p-6 space-y-4">
          <header class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-slate-900">Saved addresses</h3>
            <a href="/account/address" class="text-sm text-amber-600 hover:text-amber-700">Edit addresses</a>
          </header>
          <div v-if="!overview.addresses?.length" class="text-sm text-slate-500">Add your first address to speed up checkout.</div>
          <div v-else class="grid md:grid-cols-2 gap-4">
            <article
              v-for="address in overview.addresses"
              :key="address.id"
              class="border border-slate-100 rounded-xl p-4"
            >
              <div class="flex items-center justify-between text-sm">
                <p class="font-semibold text-slate-900">{{ address.label || 'Address' }}</p>
                <span
                  v-if="address.is_default"
                  class="text-xs px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700"
                >
                  Default
                </span>
              </div>
              <p class="text-xs text-slate-600 mt-2">
                {{ formatAddress(address) }}
              </p>
              <p v-if="address.phone" class="text-xs text-slate-500 mt-1">Phone: {{ address.phone }}</p>
            </article>
          </div>
        </section>

        <section v-show="activeTab === 'support'" class="bg-white rounded-2xl shadow p-6 space-y-4">
          <header class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-slate-900">Support tickets</h3>
            <a href="/support" class="text-sm text-amber-600 hover:text-amber-700">Open ticket</a>
          </header>
          <div v-if="!overview.support?.tickets?.length" class="text-sm text-slate-500">
            You have not opened any support requests yet.
          </div>
          <div v-else class="space-y-3">
            <article
              v-for="ticket in overview.support.tickets"
              :key="ticket.id"
              class="border border-slate-100 rounded-xl p-4 flex items-center justify-between"
            >
              <div>
                <p class="text-sm font-semibold text-slate-900">{{ ticket.subject }}</p>
                <p class="text-xs text-slate-500">#{{ ticket.ticket_number }} · {{ formatDate(ticket.created_at) }}</p>
              </div>
              <span :class="['text-xs px-2 py-1 rounded-full font-semibold', ticketStatusClass(ticket.status)]">
                {{ ticket.status }}
              </span>
            </article>
          </div>
        </section>
      </template>
    </div>
  </div>
</template>

<script>
import axios from 'axios'

const TABS = [
  { id: 'overview', label: 'Overview' },
  { id: 'orders', label: 'Orders' },
  { id: 'deliveries', label: 'Deliveries' },
  { id: 'miles', label: 'Miles' },
  { id: 'payments', label: 'Payments' },
  { id: 'address', label: 'Addresses' },
  { id: 'support', label: 'Support' }
]

export default {
  name: 'AccountPage',
  components: {
    AccountOrdersTable: {
      props: {
        orders: { type: Array, default: () => [] },
        showStatus: { type: Boolean, default: false }
      },
      methods: {
        formatDate(date) {
          if (!date) return '—'
          const d = new Date(date)
          return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
        },
        badgeClass(status) {
          const normalized = String(status || '').toLowerCase()
          if (normalized === 'delivered' || normalized === 'completed') return 'bg-emerald-50 text-emerald-700'
          if (normalized === 'pending' || normalized === 'processing') return 'bg-amber-50 text-amber-700'
          if (normalized === 'cancelled') return 'bg-rose-50 text-rose-700'
          return 'bg-slate-100 text-slate-600'
        }
      },
      template: `
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
              <tr>
                <th class="px-4 py-3 text-left">Order</th>
                <th class="px-4 py-3 text-left">Vendor</th>
                <th class="px-4 py-3 text-left">Items</th>
                <th class="px-4 py-3 text-left">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr v-for="order in orders" :key="order.id">
                <td class="px-4 py-3">
                  <p class="font-semibold text-slate-900">#{{ order.order_number }}</p>
                  <p class="text-xs text-slate-500">{{ formatDate(order.created_at) }}</p>
                </td>
                <td class="px-4 py-3">
                  <p class="text-sm text-slate-900">{{ order.vendor || '—' }}</p>
                  <p class="text-xs text-slate-500">{{ (order.items?.length || 0) }} items</p>
                </td>
                <td class="px-4 py-3 text-xs text-slate-500">
                  <ul v-if="order.items?.length" class="space-y-0.5">
                    <li v-for="(item, idx) in order.items.slice(0, 2)" :key="idx">
                      <span class="font-semibold">{{ item.quantity }}x</span> {{ item.name }}
                    </li>
                    <li v-if="order.items.length > 2" class="text-slate-400">+{{ order.items.length - 2 }} more</li>
                  </ul>
                  <span v-else>—</span>
                </td>
                <td class="px-4 py-3">
                  <span :class="['inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium', badgeClass(order.status)]">
                    {{ order.status || 'Pending' }}
                  </span>
                  <span
                    v-if="showStatus && order.payment_status"
                    class="ml-2 text-[11px] text-slate-500"
                  >
                    Payment: {{ order.payment_status }}
                  </span>
                </td>
              </tr>
              <tr v-if="!orders.length">
                <td colspan="4" class="px-4 py-6 text-center text-slate-500">No orders yet.</td>
              </tr>
            </tbody>
          </table>
        </div>
      `
    },
    MilesHistory: {
      props: { history: { type: Array, default: () => [] } },
      methods: {
        formatDate(date) {
          if (!date) return '—'
          const d = new Date(date)
          return d.toLocaleString()
        }
      },
      template: `
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
              <tr>
                <th class="px-4 py-3 text-left">Date</th>
                <th class="px-4 py-3 text-left">Description</th>
                <th class="px-4 py-3 text-left">Type</th>
                <th class="px-4 py-3 text-right">Amount</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr v-for="entry in history" :key="entry.id">
                <td class="px-4 py-3 text-slate-500">{{ formatDate(entry.created_at) }}</td>
                <td class="px-4 py-3 text-slate-900">{{ entry.description || 'Miles update' }}</td>
                <td class="px-4 py-3 text-xs uppercase text-slate-500">{{ entry.type }}</td>
                <td class="px-4 py-3 text-right font-semibold" :class="entry.amount >= 0 ? 'text-emerald-600' : 'text-rose-500'">
                  {{ entry.amount }}
                </td>
              </tr>
              <tr v-if="!history.length">
                <td colspan="4" class="px-4 py-6 text-center text-slate-500">No miles activity yet.</td>
              </tr>
            </tbody>
          </table>
        </div>
      `
    }
  },
  data() {
    return {
      loading: true,
      error: '',
      overview: null,
      activeTab: 'overview',
      tabs: TABS
    }
  },
  created() {
    this.syncTabWithQuery()
    this.loadOverview()
  },
  computed: {
    paymentMethodCount() {
      const momo = this.overview?.payments?.mobile_money?.length || 0
      const card = this.overview?.payments?.cards?.length || 0
      return momo + card
    }
  },
  methods: {
    async loadOverview() {
      this.loading = true
      this.error = ''
      try {
        const { data } = await axios.get('/api/account/overview', { withCredentials: true })
        this.overview = data
      } catch (error) {
        console.error('Failed to load account overview', error)
        this.error = error.response?.data?.message || 'Failed to load account overview'
      } finally {
        this.loading = false
      }
    },
    setTab(tab) {
      this.activeTab = tab
      const url = new URL(window.location.href)
      url.searchParams.set('tab', tab)
      window.history.replaceState({}, '', url)
    },
    syncTabWithQuery() {
      const params = new URLSearchParams(window.location.search)
      const tabFromQuery = params.get('tab')
      if (tabFromQuery && TABS.some(tab => tab.id === tabFromQuery)) {
        this.activeTab = tabFromQuery
      }
    },
    formatCurrency(amount) {
      if (typeof amount !== 'number') amount = Number(amount || 0)
      return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'RWF',
        maximumFractionDigits: 0
      }).format(amount)
    },
    formatDate(date) {
      if (!date) return '—'
      const d = new Date(date)
      return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
    },
    formatAddress(address) {
      if (!address) return 'Address not provided'
      if (typeof address === 'string') return address
      const parts = [
        address.line1 || address.label || address.address_line1,
        address.line2 || address.address_line2,
        address.city,
        address.state,
        address.country
      ].filter(Boolean)
      return parts.length ? parts.join(', ') : 'Address not provided'
    },
    ticketStatusClass(status) {
      const normalized = String(status || '').toLowerCase()
      if (normalized === 'open') return 'bg-amber-50 text-amber-700'
      if (normalized === 'closed' || normalized === 'resolved') return 'bg-emerald-50 text-emerald-700'
      return 'bg-slate-100 text-slate-600'
    }
  }
}
</script>
