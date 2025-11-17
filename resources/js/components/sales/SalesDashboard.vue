<template>
  <SalesLayout pageTitle="Sales Dashboard" pageDescription="Realtime pulse on vendors, partners, and revenue streams">
    <div class="space-y-8">
      <!-- Hero -->
      <section class="rounded-2xl border border-slate-200 bg-gradient-to-r from-slate-900 via-slate-800 to-indigo-900 text-white overflow-hidden">
        <div class="p-6 lg:p-8 flex flex-col gap-6 lg:flex-row lg:items-center">
          <div class="flex-1">
            <p class="text-xs tracking-widest uppercase text-white/70">Pipeline health</p>
            <h1 class="text-3xl font-semibold mt-2">Keep onboarded vendors moving toward revenue faster.</h1>
            <p class="text-white/80 mt-2 max-w-2xl">Monitor contract progress, fresh approvals, and incoming payments without leaving this page.</p>
            <div class="mt-6 flex flex-wrap gap-6 text-sm">
              <div>
                <p class="text-white/60">Approved vendors</p>
                <p class="text-2xl font-semibold">{{ formatNumber(stats.total_vendors) }}</p>
              </div>
              <div>
                <p class="text-white/60">Signed contracts</p>
                <p class="text-2xl font-semibold">{{ formatNumber(stats.signed_contracts) }}</p>
              </div>
              <div class="min-w-[160px]">
                <p class="text-white/60">Contract coverage</p>
                <div class="mt-2">
                  <div class="h-2 bg-white/20 rounded-full overflow-hidden">
                    <div class="h-full bg-emerald-400 rounded-full" :style="{ width: pipelineSummary.coveragePercent + '%' }"></div>
                  </div>
                  <p class="text-sm mt-1">{{ pipelineSummary.coveragePercent }}% of approved vendors</p>
                </div>
              </div>
            </div>
          </div>
          <div class="bg-white/10 backdrop-blur rounded-xl px-6 py-5 w-full max-w-sm border border-white/20">
            <p class="text-sm uppercase tracking-wide text-white/70">Next best actions</p>
            <ul class="mt-4 space-y-3">
              <li v-for="action in quickActions.slice(0,2)" :key="action.href" class="flex items-center justify-between text-sm">
                <span class="flex items-center gap-2">
                  <component :is="action.icon" class="w-4 h-4 text-white/70" />
                  {{ action.label }}
                </span>
                <a :href="action.href" class="text-emerald-300 hover:text-white underline underline-offset-2">Open</a>
              </li>
            </ul>
          </div>
        </div>
      </section>

      <!-- Stat cards -->
      <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <article
          v-for="card in statCards"
          :key="card.label"
          class="rounded-2xl border border-slate-200 bg-white px-5 py-4 flex items-start justify-between shadow-sm">
          <div>
            <p class="text-xs uppercase tracking-wide text-slate-500">{{ card.label }}</p>
            <p class="text-3xl font-semibold text-slate-900 mt-2">{{ formatNumber(card.value) }}</p>
            <p class="text-xs text-slate-500 mt-1">{{ card.helper }}</p>
          </div>
          <div :class="['p-3 rounded-xl text-white', card.accent]">
            <component :is="card.icon" class="w-6 h-6" />
          </div>
        </article>
      </section>

      <!-- Actions + pipeline snapshot -->
      <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl p-5">
          <div class="flex items-center justify-between mb-4">
            <div>
              <p class="text-sm font-semibold text-slate-900">Shortcut library</p>
              <p class="text-sm text-slate-500">Jump straight into the workflows you open the most.</p>
            </div>
          </div>
          <div class="grid sm:grid-cols-2 gap-4">
            <a
              v-for="action in quickActions"
              :key="action.href"
              :href="action.href"
              class="border border-slate-200 rounded-xl p-4 flex items-center gap-3 hover:border-indigo-500 hover:bg-indigo-50 transition-colors">
              <div class="p-3 rounded-lg bg-indigo-50 text-indigo-600">
                <component :is="action.icon" class="w-5 h-5" />
              </div>
              <div>
                <p class="font-medium text-slate-900">{{ action.label }}</p>
                <p class="text-sm text-slate-500">{{ action.description }}</p>
              </div>
            </a>
          </div>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-5">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-semibold text-slate-900">Pipeline snapshot</p>
              <p class="text-sm text-slate-500">Where vendors sit today</p>
            </div>
            <ArrowTrendingUpIcon class="w-6 h-6 text-emerald-500" />
          </div>
          <dl class="mt-6 space-y-4 text-sm">
            <div class="flex items-center justify-between">
              <dt class="text-slate-500">Approved vendors</dt>
              <dd class="font-semibold text-slate-900">{{ formatNumber(stats.total_vendors) }}</dd>
            </div>
            <div class="flex items-center justify-between">
              <dt class="text-slate-500">Vendors with signed contracts</dt>
              <dd class="font-semibold text-slate-900">{{ formatNumber(stats.signed_contracts) }}</dd>
            </div>
            <div>
              <dt class="text-slate-500 mb-2">Coverage goal (>= 80%)</dt>
              <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                <div
                  class="h-full bg-gradient-to-r from-emerald-400 to-emerald-600"
                  :style="{ width: pipelineSummary.coveragePercent + '%' }">
                </div>
              </div>
              <p class="text-xs text-slate-500 mt-1">
                {{ pipelineSummary.coveragePercent }}% • {{ pipelineSummary.gap }} vendors not under contract
              </p>
            </div>
          </dl>
        </div>
      </section>

      <!-- Activity -->
      <section class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="xl:col-span-2 bg-white border border-slate-200 rounded-2xl overflow-hidden">
          <header class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
              <p class="font-semibold text-slate-900">Latest vendor approvals</p>
              <p class="text-sm text-slate-500">Fresh wins from the last 10 approvals</p>
            </div>
            <a href="/sales/vendors" class="text-sm text-indigo-600 hover:text-indigo-800">View all</a>
          </header>
          <div v-if="loading" class="p-6 text-center text-slate-500 text-sm">Loading approvals…</div>
          <div v-else class="divide-y divide-slate-100">
            <div
              v-for="vendor in (recent.vendors || []).slice(0,6)"
              :key="vendor.id"
              class="px-5 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
              <div>
                <p class="font-medium text-slate-900">{{ vendor.business_name || 'Unnamed vendor' }}</p>
                <p class="text-xs text-slate-500">{{ vendor.email }}</p>
              </div>
              <div class="flex items-center gap-4 text-sm">
                <span :class="['px-2.5 py-1 rounded-full text-xs font-medium', statusBadgeClass(vendor.status)]">
                  {{ statusLabel(vendor.status) }}
                </span>
                <span class="text-slate-500">{{ formatDate(vendor.approved_at) }}</span>
              </div>
            </div>
            <div v-if="(recent.vendors || []).length === 0" class="px-5 py-8 text-center text-sm text-slate-500">
              No approved vendors yet.
            </div>
          </div>
        </div>
        <div class="space-y-6">
          <div class="bg-white border border-slate-200 rounded-2xl">
            <header class="px-5 py-4 border-b border-slate-100">
              <p class="font-semibold text-slate-900">Contracts in motion</p>
              <p class="text-sm text-slate-500">Recent signatures & approvals</p>
            </header>
            <div v-if="loading" class="p-5 text-center text-slate-500 text-sm">Loading contracts…</div>
            <ul v-else class="divide-y divide-slate-100">
              <li
                v-for="contract in (recent.contracts || []).slice(0,5)"
                :key="contract.id"
                class="px-5 py-4">
                <p class="font-medium text-slate-900 truncate">
                  {{ contract.vendor?.business_name || 'Vendor #'+contract.vendor_id }}
                </p>
                <div class="mt-2 flex items-center justify-between text-sm">
                  <span :class="['px-2 py-0.5 rounded-full text-xs font-semibold', contractBadgeClass(contract.status)]">
                    {{ contractStatusLabel(contract.status) }}
                  </span>
                  <span class="text-slate-500">{{ formatDate(contract.contract_signed_at || contract.contract_uploaded_at) }}</span>
                </div>
              </li>
              <li v-if="(recent.contracts || []).length === 0" class="px-5 py-6 text-center text-sm text-slate-500">
                No signed contracts found yet.
              </li>
            </ul>
          </div>
          <div class="bg-white border border-slate-200 rounded-2xl">
            <header class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
              <div>
                <p class="font-semibold text-slate-900">Latest payments</p>
                <p class="text-sm text-slate-500">Completed in the last few days</p>
              </div>
              <a href="/sales/payments" class="text-sm text-indigo-600 hover:text-indigo-800">View</a>
            </header>
            <div v-if="loading" class="p-5 text-center text-slate-500 text-sm">Loading payments…</div>
            <ul v-else class="divide-y divide-slate-100">
              <li
                v-for="payment in (recent.payments || []).slice(0,5)"
                :key="payment.id"
                class="px-5 py-4 flex items-center justify-between text-sm">
                <div>
                  <p class="font-medium text-slate-900">{{ payment.payment_type || 'Payment' }}</p>
                  <p class="text-xs text-slate-500">{{ formatDate(payment.completed_at) }}</p>
                </div>
                <div class="text-right">
                  <p class="font-semibold text-slate-900">{{ formatMoney(payment.amount, payment.currency) }}</p>
                  <p class="text-xs text-emerald-600 capitalize">{{ payment.status }}</p>
                </div>
              </li>
              <li v-if="(recent.payments || []).length === 0" class="px-5 py-6 text-center text-sm text-slate-500">
                No payments recorded yet.
              </li>
            </ul>
          </div>
        </div>
      </section>
    </div>
  </SalesLayout>
</template>

<script>
import SalesLayout from './SalesLayout.vue'
import {
  ArrowTrendingUpIcon,
  BuildingStorefrontIcon,
  CreditCardIcon,
  DocumentArrowUpIcon,
  DocumentTextIcon,
  PlayCircleIcon,
  ShoppingBagIcon,
  ShoppingCartIcon,
  SparklesIcon,
  UserPlusIcon,
} from '@heroicons/vue/24/outline'
import axios from 'axios'
import { useSettings } from '../../composables/useSettings.js'

const settingsStore = useSettings()

export default {
  name: 'SalesDashboard',
  components: {
    SalesLayout,
    ArrowTrendingUpIcon,
    BuildingStorefrontIcon,
    CreditCardIcon,
    DocumentArrowUpIcon,
    DocumentTextIcon,
    PlayCircleIcon,
    ShoppingBagIcon,
    ShoppingCartIcon,
    SparklesIcon,
    UserPlusIcon,
  },
  data() {
    return {
      stats: { total_products: 0, total_vendors: 0, total_orders: 0, total_payments: 0, signed_contracts: 0 },
      recent: { vendors: [], payments: [], orders: [], contracts: [], products: [] },
      loading: true,
      errorMessage: '',
    }
  },
  computed: {
    activeCurrencySettings() {
      return (
        settingsStore.currencySettings?.value || {
          symbol: 'RWF',
          position: 'before',
          decimalPlaces: 0,
        }
      )
    },
    statCards() {
      return [
        {
          label: 'Products live',
          value: this.stats.total_products,
          helper: 'Ready for sales',
          accent: 'bg-indigo-600',
          icon: ShoppingBagIcon,
        },
        {
          label: 'Vendors onboarded',
          value: this.stats.total_vendors,
          helper: 'Approved over time',
          accent: 'bg-emerald-600',
          icon: BuildingStorefrontIcon,
        },
        {
          label: 'Orders captured',
          value: this.stats.total_orders,
          helper: 'Across all channels',
          accent: 'bg-orange-500',
          icon: ShoppingCartIcon,
        },
        {
          label: 'Payments settled',
          value: this.stats.total_payments,
          helper: 'Completed transactions',
          accent: 'bg-purple-600',
          icon: CreditCardIcon,
        },
      ]
    },
    quickActions() {
      return [
        {
          label: 'Onboard a vendor',
          description: 'Spin up a new vendor workspace',
          href: '/sales/vendors/create',
          icon: UserPlusIcon,
        },
        {
          label: 'Upload signed contract',
          description: 'Move deals to approved faster',
          href: '/sales/contracts',
          icon: DocumentArrowUpIcon,
        },
        {
          label: 'Create partner campaign',
          description: 'Launch partner offers or bundles',
          href: '/sales/partners/create',
          icon: SparklesIcon,
        },
        {
          label: 'Curate reels & offers',
          description: 'Update featured promos',
          href: '/sales/reels',
          icon: PlayCircleIcon,
        },
      ]
    },
    pipelineSummary() {
      const approved = Number(this.stats.total_vendors || 0)
      const contracts = Number(this.stats.signed_contracts || 0)
      const coverage = approved > 0 ? Math.round((contracts / approved) * 100) : 0
      return {
        coveragePercent: Math.min(coverage, 100),
        gap: Math.max(approved - contracts, 0),
      }
    },
  },
  mounted() {
    this.loadOverview()
  },
  methods: {
    async loadOverview() {
      this.loading = true
      this.errorMessage = ''
      try {
        const response = await axios.get('/api/sales/overview')
        this.stats = response.data?.stats || this.stats
        this.recent = {
          vendors: response.data?.recent?.vendors || [],
          payments: response.data?.recent?.payments || [],
          orders: response.data?.recent?.orders || [],
          contracts: response.data?.recent?.contracts || [],
          products: response.data?.recent?.products || [],
        }
      } catch (error) {
        console.error('Failed to load sales overview', error)
        this.errorMessage = error?.response?.data?.message || 'Could not load dashboard data.'
      } finally {
        this.loading = false
      }
    },
    formatNumber(value) {
      return Number(value || 0).toLocaleString()
    },
    formatMoney(amount, currencyOverride) {
      if (amount === null || amount === undefined) return '-'
      const settings = this.activeCurrencySettings || {}
      const decimals = Number.isFinite(settings.decimalPlaces)
        ? settings.decimalPlaces
        : 0
      const formatted = Number(amount || 0).toLocaleString(undefined, {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals,
      })
      const rawCurrency =
        (currencyOverride && currencyOverride.trim()) ||
        settings.symbol ||
        'RWF'
      const isoLike = /^[A-Z]{3}$/i.test(rawCurrency)
      if (isoLike) {
        return `${rawCurrency.toUpperCase()} ${formatted}`
      }
      const position = settings.position === 'after' ? 'after' : 'before'
      return position === 'after'
        ? `${formatted} ${rawCurrency}`
        : `${rawCurrency} ${formatted}`
    },
    formatDate(value) {
      if (!value) return '—'
      const date = new Date(value)
      if (Number.isNaN(date.getTime())) return '—'
      return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' })
    },
    statusLabel(status) {
      const map = { approved: 'Approved', pending: 'Pending', rejected: 'Rejected', suspended: 'Suspended' }
      const key = String(status || '').toLowerCase()
      return map[key] || 'Unknown'
    },
    statusBadgeClass(status) {
      const key = String(status || '').toLowerCase()
      return {
        'bg-emerald-100 text-emerald-700': key === 'approved',
        'bg-amber-100 text-amber-700': key === 'pending',
        'bg-rose-100 text-rose-700': key === 'rejected',
        'bg-slate-100 text-slate-600': key === 'suspended' || !key,
      }
    },
    contractStatusLabel(status) {
      const map = {
        signed: 'Signed',
        uploaded: 'Uploaded',
        approved: 'Approved',
        pending: 'Pending',
        terms_accepted: 'Terms Accepted',
      }
      const key = String(status || '').toLowerCase()
      return map[key] || 'In progress'
    },
    contractBadgeClass(status) {
      const key = String(status || '').toLowerCase()
      return {
        'bg-emerald-100 text-emerald-700': key === 'approved' || key === 'signed',
        'bg-blue-100 text-blue-700': key === 'uploaded' || key === 'terms_accepted',
        'bg-amber-100 text-amber-700': key === 'pending',
        'bg-rose-100 text-rose-700': key === 'rejected',
        'bg-slate-100 text-slate-600': !key,
      }
    },
  },
}
</script>

