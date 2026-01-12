<template>
  <VendorLayout pageTitle="Business Analytics" pageDescription="Sales performance, customer trends, and engagement insights">
    <div v-if="loading" class="admin-card p-10 text-center text-gray-500">
      Loading analytics…
    </div>

    <div v-else>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="admin-card p-5">
          <p class="text-sm text-gray-500">Total Revenue (Paid)</p>
          <p class="text-3xl font-semibold text-gray-900 mt-2">{{ formatCurrency(data.payment_summary.total_revenue) }}</p>
        </div>
        <div class="admin-card p-5">
          <p class="text-sm text-gray-500">Average Order Value</p>
          <p class="text-3xl font-semibold text-gray-900 mt-2">{{ formatCurrency(data.payment_summary.avg_order_value) }}</p>
        </div>
        <div class="admin-card p-5">
          <p class="text-sm text-gray-500">Orders (All Time)</p>
          <p class="text-3xl font-semibold text-gray-900 mt-2">{{ data.payment_summary.total_orders }}</p>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="admin-card p-5">
          <h3 class="text-lg font-semibold text-gray-900 mb-4">Sales Trend (6 months)</h3>
          <div v-if="(data.sales_trend || []).length === 0" class="text-sm text-gray-500">No data yet.</div>
          <div v-else class="space-y-2">
            <div v-for="entry in data.sales_trend" :key="entry.month">
              <div class="flex items-center justify-between text-sm text-gray-600">
                <span>{{ entry.month }}</span>
                <span class="font-medium text-gray-900">{{ formatCurrency(entry.revenue) }}</span>
              </div>
              <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                <div class="h-full bg-admin-green" :style="{ width: trendWidth(entry.revenue) + '%' }"></div>
              </div>
            </div>
          </div>
        </div>

        <div class="admin-card p-5">
          <h3 class="text-lg font-semibold text-gray-900 mb-4">Order Status Breakdown</h3>
          <div class="space-y-3">
            <div v-for="status in data.status_breakdown" :key="status.status" class="flex items-center justify-between">
              <span class="text-sm text-gray-600 capitalize">{{ status.status || 'Unknown' }}</span>
              <span class="text-sm font-semibold text-gray-900">{{ status.total }}</span>
            </div>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="admin-card p-5">
          <h3 class="text-lg font-semibold text-gray-900 mb-4">Top Products</h3>
          <div v-if="(data.top_products || []).length === 0" class="text-sm text-gray-500">No products yet.</div>
          <ul class="divide-y divide-gray-100">
            <li v-for="product in data.top_products" :key="product.product_id" class="py-3 flex items-center justify-between">
              <div>
                <p class="font-medium text-gray-900">{{ product.name }}</p>
                <p class="text-xs text-gray-500">{{ product.qty_sold }} units</p>
              </div>
              <span class="text-sm font-semibold text-gray-900">{{ formatCurrency(product.revenue) }}</span>
            </li>
          </ul>
        </div>

        <div class="admin-card p-5">
          <h3 class="text-lg font-semibold text-gray-900 mb-4">Top Customers</h3>
          <div v-if="(data.top_customers || []).length === 0" class="text-sm text-gray-500">No customer data yet.</div>
          <ul class="divide-y divide-gray-100">
            <li v-for="customer in data.top_customers" :key="customer.user_id" class="py-3 flex items-center justify-between">
              <div>
                <p class="font-medium text-gray-900">{{ customer.name || 'Customer #' + customer.user_id }}</p>
                <p class="text-xs text-gray-500">{{ customer.email || '—' }}</p>
              </div>
              <span class="text-sm font-semibold text-gray-900">{{ formatCurrency(customer.spend) }}</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="admin-card p-5">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Reels Engagement</h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
          <div class="p-4 bg-gray-50 rounded-lg text-center">
            <p class="text-xs text-gray-500 uppercase tracking-wide">Reels</p>
            <p class="text-2xl font-semibold text-gray-900">{{ data.reel_summary.total_reels }}</p>
          </div>
          <div class="p-4 bg-gray-50 rounded-lg text-center">
            <p class="text-xs text-gray-500 uppercase tracking-wide">Views</p>
            <p class="text-2xl font-semibold text-gray-900">{{ formatNumber(data.reel_summary.views) }}</p>
          </div>
          <div class="p-4 bg-gray-50 rounded-lg text-center">
            <p class="text-xs text-gray-500 uppercase tracking-wide">Likes</p>
            <p class="text-2xl font-semibold text-gray-900">{{ formatNumber(data.reel_summary.likes) }}</p>
          </div>
          <div class="p-4 bg-gray-50 rounded-lg text-center">
            <p class="text-xs text-gray-500 uppercase tracking-wide">Comments</p>
            <p class="text-2xl font-semibold text-gray-900">{{ formatNumber(data.reel_summary.comments) }}</p>
          </div>
        </div>
      </div>
    </div>
  </VendorLayout>
</template>

<script>
import axios from 'axios'
import VendorLayout from './VendorLayout.vue'

export default {
  name: 'VendorAnalytics',
  components: { VendorLayout },
  data() {
    return {
      loading: true,
      data: {
        sales_trend: [],
        status_breakdown: [],
        top_products: [],
        top_customers: [],
        payment_summary: { total_revenue: 0, avg_order_value: 0, total_orders: 0 },
        reel_summary: { total_reels: 0, views: 0, likes: 0, comments: 0, saves: 0 },
      },
    }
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
      return 'RWF ' + Number(value || 0).toLocaleString()
    },
    formatNumber(value) {
      return Number(value || 0).toLocaleString()
    },
    trendWidth(value) {
      const max = Math.max(...this.data.sales_trend.map(entry => entry.revenue), 1)
      return Math.min(100, Math.round((Number(value || 0) / max) * 100))
    },
  },
}
</script>
