<template>
  <SalesLayout pageTitle="Sales & Revenue Analytics" pageDescription="Realtime view of performance, product health, and customer behavior">
    <div class="space-y-8">
      <section class="flex flex-col gap-4 rounded-3xl border border-slate-100 bg-white p-6 shadow-sm lg:flex-row lg:items-center lg:justify-between">
        <div>
          <p class="text-xs uppercase tracking-wide text-slate-500">Active range</p>
          <p class="text-2xl font-semibold text-slate-900">
            {{ rangeLabel }}
          </p>
          <p class="text-sm text-slate-500">Metrics refresh every 15 minutes</p>
        </div>
        <div class="flex flex-wrap gap-3">
          <select v-model="filters.range" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600" @change="fetchAnalytics">
            <option value="7d">Last 7 days</option>
            <option value="30d">Last 30 days</option>
            <option value="90d">Last 90 days</option>
            <option value="ytd">Year to date</option>
          </select>
          <button
            class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50"
            :disabled="loading"
            @click="fetchAnalytics"
          >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v6h6M20 20v-6h-6M4 16v4h4M20 8V4h-4" />
            </svg>
            Refresh
          </button>
        </div>
      </section>

      <section class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
        <article
          v-for="metric in metricCards"
          :key="metric.key"
          class="rounded-3xl border border-slate-100 bg-white p-5 shadow-sm"
        >
          <p class="text-xs uppercase tracking-wide text-slate-400">{{ metric.label }}</p>
          <p class="mt-3 text-3xl font-semibold text-slate-900">{{ metric.value }}</p>
          <p class="mt-1 text-xs text-slate-500">{{ metric.helper }}</p>
        </article>
      </section>

      <section class="grid grid-cols-1 gap-4 xl:grid-cols-2">
        <div class="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs uppercase text-slate-400">Sales trend</p>
              <p class="text-base font-semibold text-slate-900">Daily sales performance</p>
            </div>
            <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Line chart</span>
          </div>
          <div class="mt-6 h-64 rounded-2xl bg-slate-50 p-4">
            <Line
              v-if="lineChartData.datasets.length"
              :data="lineChartData"
              :options="lineChartOptions"
              class="h-full"
            />
            <div v-else class="flex h-full items-center justify-center text-sm text-slate-400">
              Data will appear once sales roll in.
            </div>
          </div>
        </div>
        <div class="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs uppercase text-slate-400">Revenue by category</p>
              <p class="text-base font-semibold text-slate-900">Compare GMV contribution</p>
            </div>
            <span class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700">Bar chart</span>
          </div>
          <div class="mt-6 h-64 rounded-2xl bg-slate-50 p-4">
            <Bar
              v-if="barChartData.datasets.length"
              :data="barChartData"
              :options="barChartOptions"
              class="h-full"
            />
            <ul v-else class="space-y-3 text-sm text-slate-500">
              <li>No category data for this range.</li>
            </ul>
          </div>
        </div>
      </section>

      <section class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        <div class="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm lg:col-span-2">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs uppercase text-slate-400">Payment methods</p>
              <p class="text-base font-semibold text-slate-900">Card · Mobile Money · Flutterwave</p>
            </div>
            <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">Pie</span>
          </div>
          <div class="mt-6 grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl border border-slate-100 p-4">
              <Doughnut
                v-if="doughnutChartData.datasets.length"
                :data="doughnutChartData"
                :options="doughnutChartOptions"
              />
              <p v-else class="text-sm text-slate-400 text-center py-6">Payment mix unavailable.</p>
            </div>
            <div class="space-y-3">
              <article
                v-for="method in summary.charts.payment_methods"
                :key="method.method"
                class="rounded-2xl border border-slate-100 p-4"
              >
                <p class="text-sm font-semibold text-slate-900">{{ method.label }}</p>
                <p class="text-2xl font-semibold text-slate-900 mt-1">{{ formatCurrency(method.amount) }}</p>
                <p class="text-xs text-slate-500">{{ method.share }}% of revenue</p>
              </article>
            </div>
          </div>
        </div>
        <div class="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm">
          <p class="text-xs uppercase text-slate-400">Active hours heatmap</p>
          <div class="mt-4 grid grid-cols-6 gap-2">
            <div
              v-for="slot in heatmapCells"
              :key="slot.key"
              class="flex h-12 flex-col items-center justify-center rounded-lg text-[10px] font-semibold"
              :class="slot.color"
            >
              <span>{{ slot.hourLabel }}</span>
              <span class="text-[9px] font-normal">{{ slot.orders }}</span>
            </div>
          </div>
          <p class="mt-4 text-xs text-slate-500">
            {{ summary.charts.hourly_heatmap.length ? 'Orders grouped by hour of day.' : 'Hook upcoming orders-per-hour heatmap here.' }}
          </p>
        </div>
      </section>
    </div>
  </SalesLayout>
</template>

<script>
import axios from 'axios'
import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  BarElement,
  ArcElement,
  Tooltip,
  Legend,
} from 'chart.js'
import { Line, Bar, Doughnut } from 'vue-chartjs'
import SalesLayout from './SalesLayout.vue'

ChartJS.register(CategoryScale, LinearScale, PointElement, LineElement, BarElement, ArcElement, Tooltip, Legend)

const defaultSummary = () => ({
  range: '30d',
  metrics: {
    total_sales: 0,
    total_revenue: 0,
    net_revenue: 0,
    average_order_value: 0,
    conversion_rate: null,
    orders_count: 0,
    gmv: 0,
    refund_rate: 0,
    abandonment_rate: null,
  },
  charts: {
    sales_trend: [],
    revenue_by_category: [],
    payment_methods: [],
    hourly_heatmap: [],
  },
})

export default {
  name: 'SalesAnalyticsOverview',
  components: { SalesLayout, Line, Bar, Doughnut },
  data() {
    return {
      loading: false,
      summary: defaultSummary(),
      filters: { range: '30d' },
    }
  },
  computed: {
    rangeLabel() {
      const map = { '7d': 'Last 7 days', '30d': 'Last 30 days', '90d': 'Last quarter', ytd: 'Year to date' }
      return map[this.filters.range] || 'Custom range'
    },
    metricCards() {
      const metrics = this.summary.metrics
      return [
        { key: 'total_sales', label: 'Total sales', value: this.formatCurrency(metrics.total_sales), helper: 'Gross sales volume' },
        { key: 'net_revenue', label: 'Net revenue', value: this.formatCurrency(metrics.net_revenue), helper: 'After commission' },
        { key: 'average_order_value', label: 'Average order value', value: this.formatCurrency(metrics.average_order_value), helper: 'Basket size' },
        { key: 'conversion_rate', label: 'Conversion rate', value: this.formatPercent(metrics.conversion_rate), helper: 'Visitors to buyers' },
        { key: 'orders_count', label: 'Total orders', value: this.formatNumber(metrics.orders_count), helper: 'Completed during period' },
        { key: 'gmv', label: 'GMV', value: this.formatCurrency(metrics.gmv), helper: 'Gross merchandise volume' },
        { key: 'refund_rate', label: 'Refund rate', value: this.formatPercent(metrics.refund_rate), helper: 'Refunded orders share' },
        { key: 'abandonment_rate', label: 'Abandonment', value: this.formatPercent(metrics.abandonment_rate), helper: 'Dropped checkout sessions' },
      ]
    },
    heatmapCells() {
      const points = this.summary.charts.hourly_heatmap || []
      if (!points.length) {
        return Array.from({ length: 24 }).map((_, idx) => ({
          key: `placeholder-${idx}`,
          hourLabel: '',
          orders: '',
          color: 'bg-slate-100 text-slate-400',
        }))
      }
      const max = Math.max(...points.map(point => point.orders), 1)
      return points.map(point => ({
        key: `hour-${point.hour}`,
        hourLabel: `${point.hour}:00`,
        orders: point.orders,
        color: this.heatmapColor(point.orders / max),
      }))
    },
    lineChartData() {
      const labels = this.summary.charts.sales_trend.map(point => point.date)
      const totals = this.summary.charts.sales_trend.map(point => point.total)
      return {
        labels,
        datasets: totals.length
          ? [
              {
                label: 'Sales',
                data: totals,
                borderColor: '#0f766e',
                backgroundColor: 'rgba(16, 185, 129, 0.2)',
                tension: 0.3,
                fill: true,
              },
            ]
          : [],
      }
    },
    lineChartOptions() {
      return {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: { callbacks: { label: ctx => this.formatCurrency(ctx.parsed.y) } },
        },
        scales: {
          x: { ticks: { maxTicksLimit: 8 } },
          y: { ticks: { callback: value => this.formatCurrency(value) } },
        },
      }
    },
    barChartData() {
      const labels = this.summary.charts.revenue_by_category.map(item => item.category)
      const data = this.summary.charts.revenue_by_category.map(item => item.gmv)
      return {
        labels,
        datasets: data.length
          ? [
              {
                label: 'GMV',
                data,
                backgroundColor: '#4338ca',
                borderRadius: 8,
              },
            ]
          : [],
      }
    },
    barChartOptions() {
      return {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false }, tooltip: { callbacks: { label: ctx => this.formatCurrency(ctx.parsed.y) } } },
        scales: {
          x: { ticks: { maxRotation: 0, minRotation: 0 } },
          y: { ticks: { callback: value => this.formatCurrency(value) } },
        },
      }
    },
    doughnutChartData() {
      const labels = this.summary.charts.payment_methods.map(method => method.label)
      const data = this.summary.charts.payment_methods.map(method => method.amount)
      const colors = ['#2563eb', '#f97316', '#0f766e', '#6b7280', '#dc2626', '#f59e0b']
      return {
        labels,
        datasets: data.length
          ? [
              {
                data,
                backgroundColor: labels.map((_, idx) => colors[idx % colors.length]),
                borderWidth: 0,
              },
            ]
          : [],
      }
    },
    doughnutChartOptions() {
      return {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } },
      }
    },
  },
  methods: {
    async fetchAnalytics() {
      this.loading = true
      try {
        const { data } = await axios.get('/api/sales/analytics/summary', {
          params: { range: this.filters.range },
          withCredentials: true,
        })
        this.summary = Object.assign(defaultSummary(), data)
      } catch (error) {
        console.error('Failed to load analytics summary', error)
        this.summary = defaultSummary()
      } finally {
        this.loading = false
      }
    },
    formatCurrency(value) {
      const amount = Number(value || 0)
      return `RWF ${amount.toLocaleString(undefined, { maximumFractionDigits: 0 })}`
    },
    formatNumber(value) {
      return Number(value || 0).toLocaleString()
    },
    formatPercent(value) {
      if (value === null || value === undefined) return '—'
      return `${Number(value).toFixed(1)}%`
    },
    heatmapColor(ratio) {
      if (!Number.isFinite(ratio) || ratio <= 0) return 'bg-slate-100 text-slate-500'
      if (ratio > 0.75) return 'bg-emerald-600 text-white'
      if (ratio > 0.5) return 'bg-emerald-400 text-white'
      if (ratio > 0.25) return 'bg-emerald-200 text-emerald-800'
      return 'bg-emerald-100 text-emerald-700'
    },
  },
  mounted() {
    this.fetchAnalytics()
  },
}
</script>
