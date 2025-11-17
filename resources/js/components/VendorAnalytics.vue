<template>
  <VendorLayout pageTitle="Business Analytics" pageDescription="Sales performance, customer trends, and engagement insights">
    <div v-if="loading" class="bg-white border border-gray-200 rounded-xl shadow-sm p-10 text-center text-gray-500">
      Loading analytics…
    </div>

    <div v-else class="space-y-8">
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

      <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <article
          v-for="chat in insightChats"
          :key="chat.label"
          class="rounded-3xl border border-gray-200 bg-gradient-to-br from-white to-gray-50 shadow-sm p-5 flex flex-col gap-2"
        >
          <p class="text-xs uppercase tracking-[0.35em] text-amber-600">{{ chat.label }}</p>
          <p class="text-lg font-semibold text-gray-900">{{ chat.headline }}</p>
          <p class="text-sm text-gray-600">{{ chat.context }}</p>
          <p class="text-xs text-gray-400">{{ chat.meta }}</p>
        </article>
      </section>

      <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="rounded-3xl border border-gray-200 bg-white shadow-sm p-6 space-y-4">
          <header>
            <p class="text-xs uppercase tracking-[0.35em] text-amber-600">Sales momentum</p>
            <h3 class="text-lg font-semibold text-gray-900">Last 6 months</h3>
          </header>
          <div v-if="!salesTrendList.length" class="text-sm text-gray-500">Sales data will appear once orders start coming in.</div>
          <div v-else class="space-y-3">
            <div v-for="entry in salesTrendList" :key="entry.month" class="space-y-1">
              <div class="flex items-center justify-between text-sm text-gray-600">
                <span>{{ entry.month }}</span>
                <span class="font-semibold text-gray-900">{{ formatCurrency(entry.revenue) }}</span>
              </div>
              <div class="h-2 rounded-full bg-gray-100 overflow-hidden">
                <div class="h-full rounded-full bg-gradient-to-r from-amber-400 to-orange-500" :style="{ width: trendWidth(entry.revenue) + '%' }"></div>
              </div>
              <p class="text-xs text-gray-500">{{ entry.orders }} orders</p>
            </div>
          </div>
        </div>

        <div class="rounded-3xl border border-gray-200 bg-white shadow-sm p-6 space-y-4">
          <header>
            <p class="text-xs uppercase tracking-[0.35em] text-amber-600">Order health</p>
            <h3 class="text-lg font-semibold text-gray-900">By status</h3>
          </header>
          <div v-if="!statusMetrics.length" class="text-sm text-gray-500">No orders have been placed yet.</div>
          <div v-else class="space-y-3">
            <div v-for="item in statusMetrics" :key="item.status" class="space-y-1">
              <div class="flex items-center justify-between text-sm text-gray-600">
                <span class="capitalize">{{ item.status }}</span>
                <span class="font-semibold text-gray-900">{{ item.total }} ({{ formatPercent(item.percent) }})</span>
              </div>
              <div class="h-2 rounded-full bg-gray-100 overflow-hidden">
                <div class="h-full rounded-full bg-emerald-400/80" :style="{ width: item.percent + '%' }"></div>
              </div>
            </div>
          </div>
        </div>

        <div class="rounded-3xl border border-gray-200 bg-white shadow-sm p-6">
          <header class="mb-4">
            <p class="text-xs uppercase tracking-[0.35em] text-amber-600">Highlights</p>
            <h3 class="text-lg font-semibold text-gray-900">Key signals</h3>
          </header>
          <ul class="space-y-4">
            <li v-for="item in analyticsHighlights" :key="item.label" class="rounded-2xl border border-gray-100 bg-gray-50 p-4">
              <p class="text-xs uppercase tracking-[0.25em] text-gray-500">{{ item.label }}</p>
              <p class="mt-1 text-xl font-semibold text-gray-900">{{ item.value }}</p>
              <p class="text-xs text-gray-500">{{ item.helper }}</p>
            </li>
          </ul>
        </div>
      </section>

      <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="rounded-3xl border border-gray-200 bg-white shadow-sm p-6 space-y-4">
          <header class="flex items-center justify-between">
            <div>
              <p class="text-xs uppercase tracking-[0.35em] text-amber-600">Revenue bar chart</p>
              <h3 class="text-lg font-semibold text-gray-900">Sales at a glance</h3>
            </div>
            <span class="text-xs text-gray-500">Last {{ salesTrendList.length || 0 }} months</span>
          </header>
          <div class="h-64 rounded-2xl bg-gray-50 p-4">
            <Bar
              v-if="barChartData.datasets.length"
              :data="barChartData"
              :options="barChartOptions"
              class="h-full"
            />
            <div v-else class="flex h-full items-center justify-center text-sm text-gray-500">
              Revenue chart will appear once sales are recorded.
            </div>
          </div>
        </div>

        <div class="rounded-3xl border border-gray-200 bg-white shadow-sm p-6">
          <header class="mb-4 flex items-center justify-between">
            <div>
              <p class="text-xs uppercase tracking-[0.35em] text-amber-600">Top products</p>
              <h3 class="text-lg font-semibold text-gray-900">Revenue drivers</h3>
            </div>
            <span class="text-xs text-gray-500">Last 90 days</span>
          </header>
          <div v-if="!topProductsList.length" class="text-sm text-gray-500">Products will appear once sales start coming in.</div>
          <ul class="divide-y divide-gray-100">
            <li v-for="product in topProductsList" :key="product.product_id" class="py-3 flex items-center justify-between">
              <div>
                <p class="font-medium text-gray-900">{{ product.name }}</p>
                <p class="text-xs text-gray-500">{{ product.qty_sold }} units</p>
              </div>
              <span class="text-sm font-semibold text-gray-900">{{ formatCurrency(product.revenue) }}</span>
            </li>
          </ul>
        </div>

        <div class="rounded-3xl border border-gray-200 bg-white shadow-sm p-6">
          <header class="mb-4 flex items-center justify-between">
            <div>
              <p class="text-xs uppercase tracking-[0.35em] text-amber-600">Top customers</p>
              <h3 class="text-lg font-semibold text-gray-900">Loyal spenders</h3>
            </div>
            <span class="text-xs text-gray-500">Lifetime orders</span>
          </header>
          <div v-if="!topCustomersList.length" class="text-sm text-gray-500">Customer insights will appear once orders are recorded.</div>
          <ul class="divide-y divide-gray-100">
            <li v-for="customer in topCustomersList" :key="customer.user_id" class="py-3 flex items-center justify-between">
              <div>
                <p class="font-medium text-gray-900">{{ customer.name || ('Customer #' + customer.user_id) }}</p>
                <p class="text-xs text-gray-500">{{ customer.email || '—' }}</p>
              </div>
              <div class="text-right">
                <p class="text-sm font-semibold text-gray-900">{{ formatCurrency(customer.spend) }}</p>
                <p class="text-xs text-gray-500">{{ customer.orders }} orders</p>
              </div>
            </li>
          </ul>
        </div>
      </section>

      <section class="rounded-3xl border border-gray-200 bg-white shadow-sm p-6">
        <header class="mb-6 flex items-center justify-between">
          <div>
            <p class="text-xs uppercase tracking-[0.35em] text-amber-600">Engagement snapshot</p>
            <h3 class="text-lg font-semibold text-gray-900">Reels + audience</h3>
          </div>
          <span class="text-xs text-gray-500">Cumulative totals</span>
        </header>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
          <article
            v-for="item in engagementCards"
            :key="item.label"
            class="rounded-2xl border border-gray-100 bg-gray-50 p-4 text-center"
          >
            <p class="text-xs uppercase tracking-[0.3em] text-gray-500">{{ item.label }}</p>
            <p class="mt-2 text-2xl font-semibold text-gray-900">{{ item.value }}</p>
            <p class="text-xs text-gray-500">{{ item.helper }}</p>
          </article>
        </div>
      </section>
    </div>
  </VendorLayout>
</template>

<script>
import axios from 'axios'
import VendorLayout from './VendorLayout.vue'
import { Bar } from 'vue-chartjs'
import { Chart, registerables } from 'chart.js'

Chart.register(...registerables)

export default {
  name: 'VendorAnalytics',
  components: { VendorLayout, Bar },
  data() {
    return {
      loading: true,
      data: {
        sales_trend: [],
        status_breakdown: [],
        top_products: [],
        top_customers: [],
        payment_summary: { total_revenue: 0, avg_order_value: 0, total_orders: 0 },
        reel_summary: { total_reels: 0, views: 0, likes: 0, comments: 0, saves: 0, followers: 0 },
      },
    }
  },
  computed: {
    summaryCards() {
      const payment = this.data.payment_summary || {}
      const reels = this.data.reel_summary || {}
      return [
        {
          label: 'Total revenue',
          value: this.formatCurrency(payment.total_revenue),
          helper: 'Paid orders to date',
        },
        {
          label: 'Average order value',
          value: this.formatCurrency(payment.avg_order_value),
          helper: 'Rolling average',
        },
        {
          label: 'Total orders',
          value: this.formatNumber(payment.total_orders),
          helper: 'All statuses',
        },
        {
          label: 'Followers',
          value: this.formatNumber(reels.followers),
          helper: 'People following your store',
        },
      ]
    },
    salesTrendList() {
      return this.data.sales_trend || []
    },
    topProductsList() {
      return this.data.top_products || []
    },
    topCustomersList() {
      return this.data.top_customers || []
    },
    statusMetrics() {
      const statuses = this.data.status_breakdown || []
      const total = statuses.reduce((sum, status) => sum + Number(status.total || 0), 0) || 1
      return statuses.map((status) => ({
        ...status,
        percent: Math.round((Number(status.total || 0) / total) * 100),
      }))
    },
    analyticsHighlights() {
      const highlights = []
      const trend = this.salesTrendList
      if (trend.length) {
        const best = trend.reduce(
          (acc, entry) => (entry.revenue > acc.revenue ? entry : acc),
          trend[0]
        )
        highlights.push({
          label: 'Best month',
          value: this.formatCurrency(best.revenue),
          helper: best.month,
        })
      } else {
        highlights.push({
          label: 'Best month',
          value: this.formatCurrency(0),
          helper: 'No sales yet',
        })
      }

      const avgOrders =
        (this.data.payment_summary?.total_orders || 0) / Math.max(trend.length || 1, 1)
      highlights.push({
        label: 'Avg orders / month',
        value: avgOrders.toFixed(1),
        helper: 'Based on recorded history',
      })

      const topCustomer = this.topCustomersList[0]
      highlights.push({
        label: 'Top customer spend',
        value: topCustomer ? this.formatCurrency(topCustomer.spend) : this.formatCurrency(0),
        helper: topCustomer ? (topCustomer.name || `Customer #${topCustomer.user_id}`) : 'No orders yet',
      })

      return highlights
    },
    engagementCards() {
      const summary = this.data.reel_summary || {}
      return [
        { label: 'Reels', value: this.formatNumber(summary.total_reels), helper: 'Published' },
        { label: 'Views', value: this.formatNumber(summary.views), helper: 'All time' },
        { label: 'Likes', value: this.formatNumber(summary.likes), helper: 'Total reactions' },
        { label: 'Comments', value: this.formatNumber(summary.comments), helper: 'Conversations' },
        { label: 'Followers', value: this.formatNumber(summary.followers), helper: 'Store audience' },
      ]
    },
    insightChats() {
      const chats = []
      const trend = this.salesTrendList
      if (trend.length) {
        const latest = trend[trend.length - 1]
        const prev = trend[trend.length - 2]
        const delta = prev ? latest.revenue - prev.revenue : latest.revenue
        const direction = delta >= 0 ? 'up' : 'down'
        chats.push({
          label: 'Monthly income',
          headline: this.formatCurrency(latest.revenue),
          context: prev
            ? `Compared to ${prev.month}, revenue is ${direction} ${this.formatCurrency(Math.abs(delta))}.`
            : 'First month of data, keep the momentum going!',
          meta: `Period: ${latest.month}`,
        })
      } else {
        chats.push({
          label: 'Monthly income',
          headline: this.formatCurrency(0),
          context: 'No monthly revenue yet. Once orders come in, you’ll see insights here.',
          meta: 'Waiting for first orders',
        })
      }

      const topProduct = this.topProductsList[0]
      chats.push({
        label: 'Top selling product',
        headline: topProduct ? topProduct.name : 'No sales yet',
        context: topProduct
          ? `${topProduct.qty_sold} units sold generating ${this.formatCurrency(topProduct.revenue)}`
          : 'Your best sellers will appear once revenue is recorded.',
        meta: topProduct ? `SKU #${topProduct.product_id}` : 'Need more data',
      })

      const topCustomer = this.topCustomersList[0]
      chats.push({
        label: 'Top customer',
        headline: topCustomer ? (topCustomer.name || `Customer #${topCustomer.user_id}`) : 'No customers yet',
        context: topCustomer
          ? `${topCustomer.orders} orders, ${this.formatCurrency(topCustomer.spend)} lifetime spend.`
          : 'Customer loyalty data starts once orders are paid.',
        meta: topCustomer?.email || '—',
      })

      return chats
    },
    salesBarData() {
      return this.salesTrendList.map((entry) => ({
        label: entry.month,
        value: Number(entry.revenue || 0),
      }))
    },
    barChartData() {
      if (!this.salesBarData.length) {
        return { labels: [], datasets: [] }
      }
      const labels = this.salesBarData.map((entry) => entry.label)
      const dataPoints = this.salesBarData.map((entry) => entry.value)
      return {
        labels,
        datasets: [
          {
            label: 'Revenue',
            data: dataPoints,
            backgroundColor: 'rgba(251, 191, 36, 0.85)',
            borderColor: 'rgba(251, 146, 60, 1)',
            borderWidth: 1,
            borderRadius: 12,
            borderSkipped: false,
          },
        ],
      }
    },
    barChartOptions() {
      return {
        maintainAspectRatio: false,
        responsive: true,
        scales: {
          x: {
            grid: {
              display: false,
            },
            ticks: {
              color: '#64748b',
              font: {
                size: 11,
              },
            },
          },
          y: {
            grid: {
              color: 'rgba(148, 163, 184, 0.2)',
            },
            ticks: {
              color: '#475569',
              callback: (value) => `RWF ${Number(value).toLocaleString()}`,
            },
          },
        },
        plugins: {
          legend: {
            display: false,
          },
          tooltip: {
            backgroundColor: '#0f172a',
            callbacks: {
              label: (context) => `Revenue: ${this.formatCurrency(context.parsed.y)}`,
            },
          },
        },
      }
    },
  },
  mounted() {
    this.loadAnalytics()
  },
  methods: {
    async loadAnalytics() {
      this.loading = true
      try {
        const { data } = await axios.get('/api/vendor/analytics', { withCredentials: true })
        this.data = {
          ...this.data,
          ...data,
        }
      } catch (error) {
        console.error('Failed to load analytics', error)
      } finally {
        this.loading = false
      }
    },
    formatCurrency(value) {
      return 'RWF ' + Number(value || 0).toLocaleString(undefined, { maximumFractionDigits: 0 })
    },
    formatNumber(value) {
      return Number(value || 0).toLocaleString()
    },
    formatPercent(value) {
      return `${Math.round(value)}%`
    },
    trendWidth(value) {
      const values = this.salesTrendList.map((entry) => Number(entry.revenue || 0))
      const max = Math.max(...values, 1)
      return Math.min(100, Math.round((Number(value || 0) / max) * 100))
    },
  },
}
</script>
