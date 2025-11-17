<template>
  <SalesLayout pageTitle="Reports & Exports" pageDescription="Financial, operational, and inventory reports ready for download">
    <div class="space-y-8">
      <section class="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4">
          <div>
            <p class="text-xs uppercase tracking-wide text-slate-400">Exports</p>
            <p class="text-2xl font-semibold text-slate-900">Downloadable files</p>
            <p class="text-sm text-slate-500">Sales, payouts, inventory, and customer lists</p>
          </div>
          <div class="flex flex-wrap gap-3">
            <button
              v-for="format in formats"
              :key="format"
              class="rounded-2xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50 disabled:opacity-50"
              :disabled="exporting"
              @click="requestExport(selectedReport, format)"
            >
              Export {{ selectedReportLabel }} ({{ format.toUpperCase() }})
            </button>
            <select v-model="selectedReport" class="rounded-2xl border border-slate-200 px-3 py-2 text-sm text-slate-600">
              <option value="sales">Sales report</option>
              <option value="revenue">Revenue report</option>
              <option value="payouts">Payout & commission</option>
              <option value="products">Product performance</option>
              <option value="customers">Customer list</option>
              <option value="orders">Order export</option>
            </select>
          </div>
        </div>
        <p v-if="exportMessage" class="mt-4 text-sm text-emerald-600">{{ exportMessage }}</p>
      </section>

      <section class="grid grid-cols-1 gap-6 xl:grid-cols-2">
        <article class="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm">
          <header class="flex items-center justify-between">
            <div>
              <p class="text-xs uppercase text-slate-400">Payment & settlement</p>
              <p class="text-base font-semibold text-slate-900">Flutterwave split payouts</p>
            </div>
            <div class="flex gap-2">
              <button
                v-for="fmt in formats"
                :key="`payout-${fmt}`"
                class="rounded-2xl border border-slate-200 px-3 py-1 text-xs font-semibold text-slate-600 hover:bg-slate-50"
                @click="requestExport('payouts', fmt)"
              >
                {{ fmt.toUpperCase() }}
              </button>
            </div>
          </header>
          <table class="mt-4 w-full text-sm">
            <thead>
              <tr class="text-left text-xs uppercase text-slate-500">
                <th class="py-2">Vendor</th>
                <th class="py-2">Amount</th>
                <th class="py-2">Status</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="row in paymentRows" :key="row.reference_number" class="border-t border-slate-100">
                <td class="py-2 font-semibold text-slate-900">
                  {{ row.vendor || 'Vendor payout' }}
                  <p class="text-xs text-slate-500">Ref: {{ row.reference_number }}</p>
                </td>
                <td class="py-2 text-slate-600">{{ formatCurrency(row.amount) }}</td>
                <td class="py-2">
                  <span class="rounded-full px-2.5 py-1 text-xs font-semibold" :class="statusBadgeClass(row.status)">
                    {{ row.status }}
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </article>

        <article class="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm">
          <header class="flex items-center justify-between">
            <div>
              <p class="text-xs uppercase text-slate-400">Commission reports</p>
              <p class="text-base font-semibold text-slate-900">Per vendor</p>
            </div>
            <div class="flex gap-2">
              <button
                v-for="fmt in formats"
                :key="`commission-${fmt}`"
                class="rounded-2xl border border-slate-200 px-3 py-1 text-xs font-semibold text-slate-600 hover:bg-slate-50"
                @click="requestExport('commissions', fmt)"
              >
                {{ fmt.toUpperCase() }}
              </button>
            </div>
          </header>
          <div class="mt-4 grid gap-3">
            <div v-for="vendor in commissionVendors" :key="vendor.vendor_id" class="rounded-2xl border border-slate-100 p-4">
              <p class="text-sm font-semibold text-slate-900">{{ vendor.vendor || `Vendor #${vendor.vendor_id}` }}</p>
              <p class="text-xs text-slate-500">Vendor ID: {{ vendor.vendor_id || 'N/A' }}</p>
              <p class="mt-2 text-2xl font-semibold text-slate-900">{{ formatCurrency(vendor.commission_total) }}</p>
            </div>
          </div>
        </article>
      </section>

      <section class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <article class="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm">
          <header class="flex items-center justify-between">
            <div>
              <p class="text-xs uppercase text-slate-400">Order & delivery</p>
              <p class="text-base font-semibold text-slate-900">Fulfillment status</p>
            </div>
            <div class="flex gap-2">
              <button
                v-for="fmt in formats"
                :key="`orders-${fmt}`"
                class="rounded-2xl border border-slate-200 px-3 py-1 text-xs font-semibold text-slate-600 hover:bg-slate-50"
                @click="requestExport('orders', fmt)"
              >
                {{ fmt.toUpperCase() }}
              </button>
            </div>
          </header>
          <ul class="mt-4 space-y-3">
            <li v-for="status in orderStatusStats" :key="status.label" class="flex items-center justify-between rounded-2xl border border-slate-100 p-4">
              <div>
                <p class="text-sm font-semibold text-slate-900">{{ status.label }}</p>
                <p class="text-xs text-slate-500">{{ status.helper }}</p>
              </div>
              <p class="text-2xl font-semibold text-slate-900">{{ status.value }}</p>
            </li>
          </ul>
        </article>

        <article class="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm">
          <header class="flex items-center justify-between">
            <div>
              <p class="text-xs uppercase text-slate-400">Inventory & stock</p>
              <p class="text-base font-semibold text-slate-900">Alerts</p>
            </div>
            <div class="flex gap-2">
              <button
                v-for="fmt in formats"
                :key="`inventory-${fmt}`"
                class="rounded-2xl border border-slate-200 px-3 py-1 text-xs font-semibold text-slate-600 hover:bg-slate-50"
                @click="requestExport('inventory', fmt)"
              >
                {{ fmt.toUpperCase() }}
              </button>
            </div>
          </header>
          <div class="mt-4 grid gap-4">
            <div>
              <p class="text-xs uppercase text-slate-400">Low stock</p>
              <ul class="mt-2 space-y-2">
                <li
                  v-for="item in inventoryReport.low_stock"
                  :key="`low-${item.id}`"
                  class="rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3 text-sm text-slate-700"
                >
                  <span class="font-semibold text-slate-900">{{ item.name }}</span>
                  <span class="ml-2 text-xs text-slate-500">Qty: {{ item.stock_quantity ?? 0 }}</span>
                </li>
                <li v-if="!inventoryReport.low_stock?.length" class="rounded-2xl border border-dashed border-slate-200 px-4 py-3 text-sm text-slate-400">
                  No low stock alerts.
                </li>
              </ul>
            </div>
            <div>
              <p class="text-xs uppercase text-slate-400">Out of stock</p>
              <ul class="mt-2 space-y-2">
                <li
                  v-for="item in inventoryReport.out_of_stock"
                  :key="`out-${item.id}`"
                  class="rounded-2xl border border-slate-100 bg-rose-50 px-4 py-3 text-sm text-rose-700"
                >
                  <span class="font-semibold text-rose-900">{{ item.name }}</span>
                  <span class="ml-2 text-xs text-rose-500">Updated {{ formatDate(item.updated_at) }}</span>
                </li>
                <li v-if="!inventoryReport.out_of_stock?.length" class="rounded-2xl border border-dashed border-slate-200 px-4 py-3 text-sm text-slate-400">
                  Inventory is healthy.
                </li>
              </ul>
            </div>
          </div>
        </article>
      </section>

      <section class="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm">
        <header class="flex items-center justify-between flex-wrap gap-3">
          <div>
            <p class="text-xs uppercase text-slate-400">Reels performance</p>
            <p class="text-base font-semibold text-slate-900">Engagement snapshot</p>
          </div>
          <div class="flex gap-2">
            <button
              v-for="fmt in formats"
              :key="`reels-${fmt}`"
              class="rounded-2xl border border-slate-200 px-3 py-1 text-xs font-semibold text-slate-600 hover:bg-slate-50"
              @click="requestExport('reels', fmt)"
            >
              {{ fmt.toUpperCase() }}
            </button>
          </div>
        </header>
        <div class="mt-5 grid gap-4 md:grid-cols-5">
          <div
            v-for="card in reelsSummaryCards"
            :key="card.key"
            class="rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3"
          >
            <p class="text-xs uppercase text-slate-400">{{ card.label }}</p>
            <p class="mt-1 text-xl font-semibold text-slate-900">{{ card.value }}</p>
          </div>
        </div>
        <div class="mt-6">
          <p class="text-xs uppercase text-slate-400">Top reels</p>
          <ul class="mt-3 divide-y divide-slate-100">
            <li
              v-for="reel in reelsReport.top_reels"
              :key="reel.id"
              class="flex flex-wrap items-center justify-between gap-3 py-3"
            >
              <div>
                <p class="text-sm font-semibold text-slate-900">{{ reel.title || `Reel #${reel.id}` }}</p>
                <p class="text-xs text-slate-500">
                  <span v-if="reel.vendor">Vendor: {{ reel.vendor }}</span>
                  <span v-else>Vendor ID: {{ reel.vendor_id || 'N/A' }}</span>
                </p>
                <p class="text-xs text-slate-500">Created {{ formatDate(reel.created_at) }}</p>
              </div>
              <div class="flex flex-wrap gap-4 text-xs text-slate-600">
                <span>Views: <span class="font-semibold text-slate-900">{{ formatNumber(reel.views_count) }}</span></span>
                <span>Likes: <span class="font-semibold text-slate-900">{{ formatNumber(reel.likes_count) }}</span></span>
                <span>Comments: <span class="font-semibold text-slate-900">{{ formatNumber(reel.comments_count) }}</span></span>
                <span>Saves: <span class="font-semibold text-slate-900">{{ formatNumber(reel.saves_count) }}</span></span>
              </div>
            </li>
            <li v-if="!reelsReport.top_reels?.length" class="py-6 text-center text-sm text-slate-400">
              No reels data yet.
            </li>
          </ul>
        </div>
      </section>
    </div>
  </SalesLayout>
</template>

<script>
import axios from 'axios'
import SalesLayout from './SalesLayout.vue'

export default {
  name: 'SalesReportsHub',
  components: { SalesLayout },
  data() {
    return {
      exporting: false,
      exportMessage: '',
      selectedReport: 'sales',
      formats: ['csv', 'xls', 'pdf'],
      paymentsReport: {
        payouts: { vendor_payouts: {}, recent_payouts: [] },
      },
      commissionsReport: {
        per_vendor: [],
        monthly_trend: [],
      },
      ordersReport: {
        status_breakdown: [],
      },
      inventoryReport: {
        low_stock: [],
        out_of_stock: [],
      },
      reelsReport: {
        summary: { total_reels: 0, total_views: 0, total_likes: 0, total_comments: 0, total_saves: 0, new_reels_window: 0 },
        top_reels: [],
      },
    }
  },
  computed: {
    paymentRows() {
      return this.paymentsReport.payouts?.recent_payouts || []
    },
    commissionVendors() {
      return this.commissionsReport.per_vendor || []
    },
    orderStatusStats() {
      const base = this.ordersReport.status_breakdown || []
      const helperMap = {
        pending: 'Awaiting confirmation',
        processing: 'Being prepared',
        completed: 'Delivered orders',
        cancelled: 'Cancelled by vendor/customer',
        returned: 'Returned orders',
      }
      return base.map(status => ({
        label: (status.status || 'unknown').toUpperCase(),
        value: status.total || 0,
        helper: helperMap[String(status.status || '').toLowerCase()] || 'Status total',
      }))
    },
    inventoryAlerts() {
      const low = this.inventoryReport.low_stock?.length || 0
      const out = this.inventoryReport.out_of_stock?.length || 0
      return [
        { label: `${low} products low on stock`, helper: 'Under 10 units remaining' },
        { label: `${out} products out of stock`, helper: 'Restock recommended' },
      ]
    },
    reelsSummaryCards() {
      const summary = this.reelsReport.summary || {}
      return [
        { key: 'total_reels', label: 'Total reels', value: this.formatNumber(summary.total_reels) },
        { key: 'total_views', label: 'Views', value: this.formatNumber(summary.total_views) },
        { key: 'total_likes', label: 'Likes', value: this.formatNumber(summary.total_likes) },
        { key: 'total_comments', label: 'Comments', value: this.formatNumber(summary.total_comments) },
        { key: 'total_saves', label: 'Saves', value: this.formatNumber(summary.total_saves) },
      ]
    },
    selectedReportLabel() {
      const map = {
        sales: 'Sales report',
        revenue: 'Revenue report',
        payouts: 'Payout report',
        products: 'Product performance',
        customers: 'Customer list',
        orders: 'Order export',
        inventory: 'Inventory report',
        commissions: 'Commission report',
      }
      return map[this.selectedReport] || 'Sales report'
    },
  },
  methods: {
    async loadAllReports() {
      await Promise.all([
        this.loadPaymentsReport(),
        this.loadCommissionsReport(),
        this.loadOrdersReport(),
        this.loadInventoryReport(),
        this.loadReelsReport(),
      ])
    },
    async loadPaymentsReport() {
      try {
        const { data } = await axios.get('/api/sales/reports/payments', { withCredentials: true })
        this.paymentsReport = data
      } catch (error) {
        console.error('Failed to load payments report', error)
      }
    },
    async loadCommissionsReport() {
      try {
        const { data } = await axios.get('/api/sales/reports/commissions', { withCredentials: true })
        this.commissionsReport = data
      } catch (error) {
        console.error('Failed to load commissions report', error)
      }
    },
    async loadOrdersReport() {
      try {
        const { data } = await axios.get('/api/sales/reports/orders', { withCredentials: true })
        this.ordersReport = data
      } catch (error) {
        console.error('Failed to load orders report', error)
      }
    },
    async loadInventoryReport() {
      try {
        const { data } = await axios.get('/api/sales/reports/inventory', { withCredentials: true })
        this.inventoryReport = data
      } catch (error) {
        console.error('Failed to load inventory report', error)
      }
    },
    async loadReelsReport() {
      try {
        const { data } = await axios.get('/api/sales/reports/reels', { withCredentials: true })
        this.reelsReport = data
      } catch (error) {
        console.error('Failed to load reels report', error)
      }
    },
    statusBadgeClass(status) {
      const normalized = (status || '').toLowerCase()
      if (normalized === 'completed') return 'bg-emerald-100 text-emerald-700'
      if (normalized === 'pending') return 'bg-amber-100 text-amber-700'
      if (normalized === 'failed') return 'bg-rose-100 text-rose-700'
      return 'bg-slate-100 text-slate-600'
    },
    formatCurrency(value) {
      const amount = Number(value || 0)
      return `RWF ${amount.toLocaleString(undefined, { maximumFractionDigits: 0 })}`
    },
    formatDate(value) {
      if (!value) return '-'
      const date = new Date(value)
      return Number.isNaN(date.getTime()) ? '-' : date.toLocaleDateString()
    },
    formatNumber(value) {
      return Number(value || 0).toLocaleString()
    },
    async requestExport(report, format) {
      this.exportMessage = ''
      this.exporting = true
      try {
        const { data } = await axios.post(
          '/api/sales/reports/export',
          { report, format, filters: {} },
          { withCredentials: true },
        )
        if (data.download_url) {
          this.exportMessage = 'Download started...'
          this.triggerDownload(data.download_url)
        } else {
          this.exportMessage = data.message || 'Export ready.'
        }
      } catch (error) {
        console.error('Failed to queue export', error)
        this.exportMessage = 'Unable to queue export right now.'
      } finally {
        this.exporting = false
      }
    },
    triggerDownload(url) {
      if (!url) return
      const anchor = document.createElement('a')
      anchor.href = url
      anchor.target = '_blank'
      anchor.rel = 'noopener'
      document.body.appendChild(anchor)
      anchor.click()
      document.body.removeChild(anchor)
    },
  },
  mounted() {
    this.loadAllReports()
  },
}
</script>

