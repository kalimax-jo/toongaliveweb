<template>
  <VendorLayout pageTitle="Experience Dashboard" pageDescription="Overview of your experience performance">
    <div class="space-y-6">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-lg shadow-sm ring-1 ring-gray-200">
          <div class="text-xs text-gray-500 uppercase">Total Experiences</div>
          <div class="mt-2 text-2xl font-semibold text-gray-900">{{ totalExperiences }}</div>
        </div>
        <div class="bg-white p-5 rounded-lg shadow-sm ring-1 ring-gray-200">
          <div class="text-xs text-gray-500 uppercase">Pending Approval</div>
          <div class="mt-2 text-2xl font-semibold text-amber-600">{{ statusCounts.pending_approval || 0 }}</div>
        </div>
        <div class="bg-white p-5 rounded-lg shadow-sm ring-1 ring-gray-200">
          <div class="text-xs text-gray-500 uppercase">Bookings (30d)</div>
          <div class="mt-2 text-2xl font-semibold text-gray-900">{{ metrics.bookings_30d || 0 }}</div>
        </div>
        <div class="bg-white p-5 rounded-lg shadow-sm ring-1 ring-gray-200">
          <div class="text-xs text-gray-500 uppercase">Revenue (30d)</div>
          <div class="mt-2 text-2xl font-semibold text-emerald-700">{{ formatCurrency(metrics.revenue_30d, 'RWF') }}</div>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
          <div class="px-4 py-3 border-b text-xs font-semibold text-gray-600">Top Experiences (30d)</div>
          <div v-if="loading" class="p-4 text-sm text-gray-500">Loading...</div>
          <div v-else class="p-4">
            <div v-if="!metrics.top_experiences?.length" class="text-sm text-gray-500">No bookings yet.</div>
            <ul v-else class="space-y-2">
              <li v-for="exp in metrics.top_experiences" :key="exp.id" class="flex items-center justify-between text-sm">
                <span class="text-gray-700">{{ exp.title }}</span>
                <span class="text-xs text-gray-500">{{ exp.bookings }} bookings</span>
              </li>
            </ul>
          </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
          <div class="px-4 py-3 border-b text-xs font-semibold text-gray-600">Recent Bookings</div>
          <div v-if="loading" class="p-4 text-sm text-gray-500">Loading...</div>
          <div v-else class="p-4">
            <div v-if="!metrics.recent_bookings?.length" class="text-sm text-gray-500">No bookings yet.</div>
            <ul v-else class="space-y-2">
              <li v-for="b in metrics.recent_bookings" :key="b.id" class="text-xs text-gray-600">
                <div class="flex items-center justify-between">
                  <span class="font-semibold text-gray-800">{{ b.experience_title }}</span>
                  <span class="text-[10px] px-2 py-0.5 rounded-full" :class="statusClass(b.status)">{{ b.status }}</span>
                </div>
                <div class="flex items-center justify-between">
                  <span>Ref: {{ b.booking_ref }}</span>
                  <span>{{ formatCurrency(b.total, b.currency || 'RWF') }}</span>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </VendorLayout>
</template>

<script>
import VendorLayout from './VendorLayout.vue'

export default {
  name: 'VendorExperienceDashboard',
  components: { VendorLayout },
  data() {
    return {
      loading: false,
      metrics: {
        bookings_30d: 0,
        revenue_30d: 0,
        top_experiences: [],
        recent_bookings: [],
      },
      statusCounts: {},
    }
  },
  computed: {
    totalExperiences() {
      return Object.values(this.statusCounts).reduce((sum, v) => sum + Number(v || 0), 0)
    }
  },
  mounted() {
    this.fetchDashboard()
  },
  methods: {
    statusClass(status) {
      switch (status) {
        case 'paid':
          return 'bg-emerald-100 text-emerald-700'
        case 'pending':
          return 'bg-amber-100 text-amber-700'
        case 'cancelled':
          return 'bg-red-100 text-red-700'
        default:
          return 'bg-gray-100 text-gray-600'
      }
    },
    formatCurrency(amount, currency) {
      if (amount === null || amount === undefined) return '—'
      return `${currency || 'RWF'} ${Number(amount).toLocaleString()}`
    },
    async fetchDashboard() {
      this.loading = true
      try {
        const res = await fetch('/api/vendor/experience/dashboard', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        if (!res.ok) throw new Error('Failed to load')
        const data = await res.json()
        this.statusCounts = data.status_counts || {}
        this.metrics = {
          bookings_30d: data.bookings_30d || 0,
          revenue_30d: data.revenue_30d || 0,
          top_experiences: data.top_experiences || [],
          recent_bookings: data.recent_bookings || [],
        }
      } catch (e) {
        // ignore
      } finally {
        this.loading = false
      }
    }
  }
}
</script>
