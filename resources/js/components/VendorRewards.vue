<template>
  <VendorLayout pageTitle="Rewards & Loyalty" pageDescription="Track cashback and miles earned from approved orders">
    <div class="space-y-8">
      <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <article
          v-for="card in summaryCards"
          :key="card.label"
          class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm"
        >
          <p class="text-xs uppercase tracking-[0.35em] text-amber-600">{{ card.label }}</p>
          <p class="mt-3 text-3xl font-semibold text-gray-900">{{ card.value }}</p>
          <p class="text-xs text-gray-500">{{ card.helper }}</p>
        </article>
      </section>

      <section class="rounded-3xl border border-gray-200 bg-white shadow-sm p-6 space-y-4">
        <header class="flex flex-wrap items-center justify-between gap-4">
          <div>
            <p class="text-xs uppercase tracking-[0.35em] text-amber-600">Breakdown</p>
            <h3 class="text-xl font-semibold text-gray-900">Rewards structure</h3>
          </div>
          <button class="text-xs font-semibold text-amber-600 hover:text-amber-700" @click="fetchRewards">
            Refresh
          </button>
        </header>
        <div class="flex flex-wrap gap-3">
          <div
            v-for="item in breakdown"
            :key="item.type"
            class="rounded-2xl border border-gray-200 px-4 py-3 w-full sm:w-auto flex-1 min-w-[220px] bg-gray-50"
          >
            <p class="text-[11px] uppercase tracking-[0.3em] text-gray-500">{{ item.label }}</p>
            <p class="mt-1 text-2xl font-semibold text-gray-900">{{ formatCurrency(item.total) }}</p>
            <p class="text-xs text-gray-500">{{ item.count }} orders</p>
          </div>
          <div v-if="!breakdown.length" class="text-sm text-gray-500">
            No rewards have been earned yet.
          </div>
        </div>
      </section>

      <section class="rounded-3xl border border-gray-200 bg-white shadow-sm">
        <header class="px-6 py-5 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3 text-sm text-gray-600">
          <div class="text-gray-900 font-semibold">Latest reward-carrying orders</div>
          <span class="text-xs uppercase tracking-[0.35em] text-gray-400">Showing {{ orders.length }} orders</span>
        </header>
        <div v-if="loading" class="p-10 text-center text-gray-500">Loading rewards…</div>
        <div v-else class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-100 text-sm text-gray-700">
            <thead class="text-xs uppercase text-gray-400 bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left">Order #</th>
                <th class="px-6 py-3 text-left">Status</th>
                <th class="px-6 py-3 text-left">Reward</th>
                <th class="px-6 py-3 text-left">Amount</th>
                <th class="px-6 py-3 text-left">Order total</th>
                <th class="px-6 py-3 text-left">Placed</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
              <tr v-for="order in orders" :key="order.id" class="hover:bg-gray-50 transition-colors">
                <td class="px-6 py-4 font-semibold text-gray-900">{{ order.order_number }}</td>
                <td class="px-6 py-4">
                  <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold border" :class="statusClass(order.status)">
                    <span class="w-1.5 h-1.5 rounded-full" :class="statusDotClass(order.status)"></span>
                    {{ order.status_label }}
                  </span>
                </td>
                <td class="px-6 py-4 capitalize">{{ order.reward_type || '—' }}</td>
                <td class="px-6 py-4 font-semibold text-amber-600">{{ formatCurrency(order.reward_amount) }}</td>
                <td class="px-6 py-4 text-gray-900">{{ formatCurrency(order.total_amount) }}</td>
                <td class="px-6 py-4 text-gray-500">{{ formatDate(order.created_at) }}</td>
              </tr>
              <tr v-if="!orders.length">
                <td colspan="6" class="px-6 py-12 text-center text-gray-500">No orders with rewards yet.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </div>
  </VendorLayout>
</template>

<script>
import axios from 'axios'
import VendorLayout from './VendorLayout.vue'

export default {
  name: 'VendorRewards',
  components: { VendorLayout },
  data() {
    return {
      loading: true,
      summary: {
        total_rewards: 0,
        miles_total: 0,
        cashback_total: 0,
        pending_rewards: 0,
        lifetime_orders: 0,
      },
      breakdown: [],
      orders: [],
    }
  },
  computed: {
    summaryCards() {
      return [
        { label: 'Total rewards', value: this.formatCurrency(this.summary.total_rewards), helper: 'Lifetime earned' },
        { label: 'Miles earned', value: this.formatCurrency(this.summary.miles_total), helper: 'Pending + paid' },
        { label: 'Cashback earned', value: this.formatCurrency(this.summary.cashback_total), helper: 'Pending + paid' },
        { label: 'Pending rewards', value: this.formatCurrency(this.summary.pending_rewards), helper: 'Waiting for payout clearance' },
      ]
    },
  },
  mounted() {
    this.fetchRewards()
  },
  methods: {
    async fetchRewards() {
      this.loading = true
      try {
        const { data } = await axios.get('/api/vendor/rewards', { withCredentials: true })
        this.summary = data.summary || this.summary
        this.breakdown = Array.isArray(data.breakdown) ? data.breakdown : []
        this.orders = Array.isArray(data.orders) ? data.orders : []
      } catch (error) {
        console.error('Failed to load rewards', error)
        this.orders = []
        this.breakdown = []
      } finally {
        this.loading = false
      }
    },
    formatCurrency(value) {
      return 'RWF ' + Number(value || 0).toLocaleString(undefined, { maximumFractionDigits: 0 })
    },
    formatDate(date) {
      if (!date) return '—'
      const parsed = new Date(date)
      return Number.isNaN(parsed.getTime()) ? '—' : parsed.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
    },
    statusClass(status) {
      const key = String(status || '').toLowerCase()
      return {
        'border-green-200 bg-green-50 text-green-700': key === 'completed' || key === 'fulfilled' || key === 'delivered',
        'border-amber-200 bg-amber-50 text-amber-700': key === 'pending' || key === 'processing',
        'border-red-200 bg-red-50 text-red-700': key === 'cancelled' || key === 'refunded',
        'border-gray-200 bg-gray-50 text-gray-600': !key,
      }
    },
    statusDotClass(status) {
      const key = String(status || '').toLowerCase()
      return {
        'bg-green-500': key === 'completed' || key === 'fulfilled' || key === 'delivered',
        'bg-amber-500': key === 'pending' || key === 'processing',
        'bg-red-500': key === 'cancelled' || key === 'refunded',
        'bg-gray-400': !key,
      }
    },
  },
}
</script>
