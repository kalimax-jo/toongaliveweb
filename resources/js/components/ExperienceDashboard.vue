<template>
  <AdminLayout pageTitle="Experience Dashboard" pageDescription="Live overview of experiences performance" activePage="Experience Dashboard">
    <div class="space-y-6">
      <div v-if="loading" class="text-sm text-gray-500">Loading dashboard...</div>
      <div v-else-if="error" class="text-sm text-red-600">{{ error }}</div>

      <template v-else>
        <!-- KPI Strip -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
          <div v-for="kpi in kpis" :key="kpi.label" class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm">
            <div class="text-xs uppercase tracking-wide text-gray-500">{{ kpi.label }}</div>
            <div class="mt-2 text-2xl font-semibold text-gray-900">{{ kpi.value }}</div>
            <div v-if="kpi.sub" class="mt-1 text-xs text-gray-400">{{ kpi.sub }}</div>
          </div>
        </section>

        <!-- Action Required -->
        <section class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
          <div class="flex items-center justify-between">
            <h2 class="text-sm font-semibold text-gray-800">Action Required</h2>
            <span class="text-xs text-gray-400">Operational alerts</span>
          </div>
          <div class="mt-4 grid grid-cols-1 lg:grid-cols-2 gap-4">
            <div class="border border-red-200 bg-red-50/60 rounded-lg p-4">
              <div class="flex items-center justify-between">
                <div class="text-sm font-semibold text-red-700">Pending approvals</div>
                <a href="/admin/experience/pending" class="text-xs text-red-700 hover:underline">Open</a>
              </div>
              <p class="mt-2 text-2xl font-semibold text-red-700">{{ actionCounts.pending }}</p>
            </div>
            <div class="border border-red-200 bg-red-50/60 rounded-lg p-4">
              <div class="flex items-center justify-between">
                <div class="text-sm font-semibold text-red-700">High cancellation experiences</div>
                <a href="/admin/experience/bookings" class="text-xs text-red-700 hover:underline">Review</a>
              </div>
              <p class="mt-2 text-2xl font-semibold text-red-700">{{ actionCounts.highCancellation }}</p>
            </div>
            <div class="border border-red-200 bg-red-50/60 rounded-lg p-4">
              <div class="flex items-center justify-between">
                <div class="text-sm font-semibold text-red-700">Low rating experiences</div>
                <a href="/admin/experience/experiences" class="text-xs text-red-700 hover:underline">Review</a>
              </div>
              <p class="mt-2 text-2xl font-semibold text-red-700">{{ actionCounts.lowRatings }}</p>
            </div>
            <div class="border border-amber-200 bg-amber-50/60 rounded-lg p-4">
              <div class="flex items-center justify-between">
                <div class="text-sm font-semibold text-amber-700">Slots almost full</div>
                <a href="/admin/experience/slots" class="text-xs text-amber-700 hover:underline">View</a>
              </div>
              <p class="mt-2 text-2xl font-semibold text-amber-700">{{ actionCounts.slotsFull }}</p>
            </div>
          </div>
        </section>

        <!-- Revenue Trend & Booking Funnel -->
        <section class="grid grid-cols-1 xl:grid-cols-2 gap-6">
          <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
              <h2 class="text-sm font-semibold text-gray-800">Revenue Trend (Last 30 Days)</h2>
              <span class="text-xs text-gray-400">Daily revenue & paid bookings</span>
            </div>
            <div class="mt-4 space-y-2">
              <div v-for="row in revenueTrend" :key="row.date" class="flex items-center gap-3">
                <div class="w-20 text-[11px] text-gray-500">{{ formatDate(row.date) }}</div>
                <div class="flex-1">
                  <div class="h-2 rounded-full bg-gray-100 overflow-hidden">
                    <div class="h-2 bg-admin-forest" :style="{ width: trendWidth(row.revenue) }"></div>
                  </div>
                </div>
                <div class="w-24 text-[11px] text-gray-600 text-right">{{ formatCurrency(row.revenue) }}</div>
                <div class="w-12 text-[11px] text-gray-400 text-right">{{ row.paid_bookings }}</div>
              </div>
            </div>
          </div>

          <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
              <h2 class="text-sm font-semibold text-gray-800">Booking Funnel (Last 7 Days)</h2>
              <span class="text-xs text-gray-400">Drop-off insights</span>
            </div>
            <div class="mt-4 space-y-3">
              <div v-for="stage in funnelStages" :key="stage.key">
                <div class="flex items-center justify-between text-xs text-gray-500">
                  <span>{{ stage.label }}</span>
                  <span class="font-semibold text-gray-700">{{ stage.value }}</span>
                </div>
                <div class="h-2 rounded-full bg-gray-100 overflow-hidden mt-1">
                  <div class="h-2 bg-admin-forest" :style="{ width: funnelWidth(stage.value) }"></div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Top Experiences + Vendor Performance -->
        <section class="grid grid-cols-1 xl:grid-cols-2 gap-6">
          <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <h2 class="text-sm font-semibold text-gray-800">Top Performing Experiences (Last 7 Days)</h2>
            <div class="mt-4 overflow-x-auto">
              <table class="min-w-full text-xs">
                <thead class="text-gray-500">
                  <tr class="text-left border-b">
                    <th class="py-2 pr-3">Experience</th>
                    <th class="py-2 pr-3">Vendor</th>
                    <th class="py-2 pr-3 text-right">Paid</th>
                    <th class="py-2 pr-3 text-right">Revenue</th>
                    <th class="py-2 pr-3 text-right">Cancel %</th>
                    <th class="py-2 text-right">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="exp in topExperiences" :key="exp.id" class="border-b last:border-b-0">
                    <td class="py-2 pr-3 text-gray-800">{{ exp.title }}</td>
                    <td class="py-2 pr-3 text-gray-500">{{ exp.vendor }}</td>
                    <td class="py-2 pr-3 text-right">{{ exp.paid_bookings }}</td>
                    <td class="py-2 pr-3 text-right">{{ formatCurrency(exp.revenue) }}</td>
                    <td class="py-2 pr-3 text-right">{{ exp.cancellation_rate }}%</td>
                    <td class="py-2 text-right">
                      <a href="/admin/experience/experiences" class="text-admin-forest hover:underline mr-2">View</a>
                      <a href="/admin/experience/experiences" class="text-amber-600 hover:underline">Pause</a>
                    </td>
                  </tr>
                  <tr v-if="!topExperiences.length">
                    <td colspan="6" class="py-3 text-center text-gray-400">No data yet</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <h2 class="text-sm font-semibold text-gray-800">Vendor Performance Snapshot (30 Days)</h2>
            <div class="mt-4 overflow-x-auto">
              <table class="min-w-full text-xs">
                <thead class="text-gray-500">
                  <tr class="text-left border-b">
                    <th class="py-2 pr-3">Vendor</th>
                    <th class="py-2 pr-3 text-right">Revenue</th>
                    <th class="py-2 pr-3 text-right">Bookings</th>
                    <th class="py-2 text-right">Cancel %</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="vendor in vendorPerformance" :key="vendor.id" class="border-b last:border-b-0">
                    <td class="py-2 pr-3 text-gray-800">{{ vendor.vendor }}</td>
                    <td class="py-2 pr-3 text-right">{{ formatCurrency(vendor.revenue) }}</td>
                    <td class="py-2 pr-3 text-right">{{ vendor.bookings }}</td>
                    <td class="py-2 text-right">{{ vendor.cancellation_rate }}%</td>
                  </tr>
                  <tr v-if="!vendorPerformance.length">
                    <td colspan="4" class="py-3 text-center text-gray-400">No data yet</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- Profile Completion -->
        <section class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
          <div class="flex items-center justify-between">
            <h2 class="text-sm font-semibold text-gray-800">Profile Completion</h2>
            <span class="text-xs text-gray-400">Questionnaire insights</span>
          </div>
          <div class="mt-4 flex flex-col sm:flex-row gap-4">
            <div class="flex-1 border border-gray-200 rounded-lg p-4">
              <div class="text-xs text-gray-500">Completion rate</div>
              <div class="mt-2 text-2xl font-semibold text-gray-900">{{ profileCompletion.completion_rate }}%</div>
              <div class="text-xs text-gray-400 mt-1">{{ profileCompletion.completed_count }} of {{ profileCompletion.total_users }} users</div>
            </div>
            <div class="flex-1 border border-gray-200 rounded-lg p-4">
              <div class="text-xs text-gray-500">Most selected vibe</div>
              <div class="mt-2 text-2xl font-semibold text-gray-900">
                {{ profileCompletion.most_selected_vibe || 'N/A' }}
              </div>
              <div class="text-xs text-gray-400 mt-1">Top answer from questionnaire</div>
            </div>
          </div>
        </section>
      </template>
    </div>
  </AdminLayout>
</template>

<script>
import AdminLayout from './AdminLayout.vue'

export default {
  name: 'ExperienceDashboard',
  components: { AdminLayout },
  data() {
    return {
      loading: true,
      error: null,
      data: null,
      revenueMax: 0,
      funnelMax: 0
    }
  },
  computed: {
    kpis() {
      const k = this.data?.kpis || {}
      return [
        { label: 'Today Revenue', value: this.formatCurrency(k.today_revenue || 0) },
        { label: 'Today Paid Bookings', value: this.formatNumber(k.today_paid_bookings || 0) },
        { label: '7-Day Revenue', value: this.formatCurrency(k.seven_day_revenue || 0) },
        { label: 'Conversion Rate (7 days)', value: `${k.conversion_rate || 0}%` },
        { label: 'Active Experiences', value: this.formatNumber(k.active_experiences || 0) },
        { label: 'Pending Approvals', value: this.formatNumber(k.pending_approvals || 0) }
      ]
    },
    actionCounts() {
      const a = this.data?.action_required || {}
      return {
        pending: a.pending_approvals?.length || 0,
        highCancellation: a.high_cancellations?.length || 0,
        lowRatings: a.low_ratings?.length || 0,
        slotsFull: a.slots_almost_full?.length || 0
      }
    },
    revenueTrend() {
      return this.data?.revenue_trend || []
    },
    funnelStages() {
      const f = this.data?.booking_funnel || {}
      return [
        { key: 'view_card', label: 'View Card', value: f.view_card || 0 },
        { key: 'open_details', label: 'Open Details', value: f.open_details || 0 },
        { key: 'start_booking', label: 'Start Booking', value: f.start_booking || 0 },
        { key: 'payment_success', label: 'Paid', value: f.payment_success || 0 }
      ]
    },
    topExperiences() {
      return this.data?.top_experiences || []
    },
    vendorPerformance() {
      return this.data?.vendor_performance || []
    },
    profileCompletion() {
      return this.data?.profile_completion || { completion_rate: 0, completed_count: 0, total_users: 0, most_selected_vibe: null }
    }
  },
  mounted() {
    this.loadDashboard()
  },
  methods: {
    async loadDashboard() {
      this.loading = true
      this.error = null
      try {
        const res = await fetch('/api/admin/experience/dashboard', {
          headers: { Accept: 'application/json' },
          credentials: 'same-origin'
        })
        if (!res.ok) {
          const err = await res.json().catch(() => ({}))
          throw new Error(err?.error || 'Failed to load experience dashboard')
        }
        this.data = await res.json()
        this.revenueMax = Math.max(1, ...this.revenueTrend.map(r => Number(r.revenue || 0)))
        this.funnelMax = Math.max(1, ...this.funnelStages.map(s => Number(s.value || 0)))
      } catch (err) {
        this.error = err?.message || 'Failed to load experience dashboard'
      } finally {
        this.loading = false
      }
    },
    formatCurrency(value) {
      const num = Number(value || 0)
      try {
        return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'RWF', maximumFractionDigits: 0 }).format(num)
      } catch (_) {
        return `RWF ${num.toLocaleString()}`
      }
    },
    formatNumber(value) {
      return Number(value || 0).toLocaleString()
    },
    formatDate(value) {
      if (!value) return ''
      try {
        const date = new Date(value)
        return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' })
      } catch (_) {
        return value
      }
    },
    trendWidth(value) {
      const v = Number(value || 0)
      return `${Math.min(100, Math.round((v / this.revenueMax) * 100))}%`
    },
    funnelWidth(value) {
      const v = Number(value || 0)
      return `${Math.min(100, Math.round((v / this.funnelMax) * 100))}%`
    }
  }
}
</script>
