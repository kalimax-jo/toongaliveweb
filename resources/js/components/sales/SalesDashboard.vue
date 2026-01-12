<template>
  <SalesLayout pageTitle="Sales Dashboard" pageDescription="Overview of sales activity">
    <div v-if="error" class="mb-4 admin-card">
      <div class="admin-card-header text-sm text-red-700 bg-red-50 border-b border-red-200">
        {{ error }}
      </div>
    </div>

    <!-- Summary cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
      <div v-for="card in summaryCards" :key="card.key" class="admin-card">
        <div class="p-4 flex items-center justify-between gap-4">
          <div class="min-w-0">
            <div class="text-xs text-gray-500 uppercase tracking-wide">{{ card.label }}</div>
            <div class="mt-1 text-2xl font-semibold text-gray-900">
              <span v-if="loading" class="text-gray-300">—</span>
              <span v-else>{{ card.value.toLocaleString() }}</span>
            </div>
          </div>
          <div class="w-10 h-10 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center">
            <component :is="card.icon" class="w-6 h-6 text-blue-600" />
          </div>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
      <a
        v-for="action in quickActions"
        :key="action.href"
        :href="action.href"
        class="admin-card hover:border-blue-500 hover:bg-blue-50 transition"
      >
        <div class="p-4 flex items-start justify-between gap-3">
          <div class="min-w-0">
            <div class="text-xs text-gray-500 uppercase tracking-wide">Quick action</div>
            <div class="mt-1 text-base font-semibold text-gray-900">{{ action.label }}</div>
          </div>
          <div class="w-9 h-9 rounded-xl bg-gray-50 border border-gray-200 flex items-center justify-center">
            <component :is="action.icon" class="w-5 h-5 text-gray-600" />
          </div>
        </div>
      </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
      <div class="admin-card">
        <div class="admin-card-header flex items-center justify-between">
          <h3 class="font-semibold text-gray-900">Recent Approved Vendors</h3>
          <a href="/sales/vendors" class="text-xs text-blue-700 hover:text-blue-900">View all</a>
        </div>
        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead class="bg-gray-50">
              <tr>
                <th class="text-left">Vendor</th>
                <th class="text-left">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              <tr v-if="loading">
                <td colspan="2" class="px-4 py-8 text-center text-gray-400">Loading…</td>
              </tr>
              <tr v-else-if="recent.vendors.length === 0">
                <td colspan="2" class="px-4 py-8 text-center text-gray-500">No approved vendors yet.</td>
              </tr>
              <tr v-else v-for="(v, idx) in (recent?.vendors || [])" :key="v?.id ?? idx">
                <td class="px-4 py-3 font-semibold text-gray-900">
                  {{ v.business_name || '—' }}
                </td>
                <td class="px-4 py-3">
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                    {{ String(v.status || 'approved').toUpperCase() }}
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="admin-card">
        <div class="admin-card-header flex items-center justify-between">
          <h3 class="font-semibold text-gray-900">Recent Payments</h3>
          <a href="/sales/payments" class="text-xs text-blue-700 hover:text-blue-900">View all</a>
        </div>
        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead class="bg-gray-50">
              <tr>
                <th class="text-left">Type</th>
                <th class="text-right">Amount</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              <tr v-if="loading">
                <td colspan="2" class="px-4 py-8 text-center text-gray-400">Loading…</td>
              </tr>
              <tr v-else-if="recent.payments.length === 0">
                <td colspan="2" class="px-4 py-8 text-center text-gray-500">No payments yet.</td>
              </tr>
              <tr v-else v-for="(pay, idx) in (recent?.payments || [])" :key="pay?.id ?? idx">
                <td class="px-4 py-3 font-semibold text-gray-900">
                  {{ String(pay.payment_type || '—').toUpperCase() }}
                </td>
                <td class="px-4 py-3 text-right text-gray-700">
                  RWF {{ Number(pay.amount || 0).toLocaleString() }}
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </SalesLayout>
</template>

<script>
import SalesLayout from './SalesLayout.vue'
import { BuildingStorefrontIcon, ShoppingBagIcon, ShoppingCartIcon, CreditCardIcon, DocumentTextIcon } from '@heroicons/vue/24/outline'
import { Cog6ToothIcon, MegaphoneIcon, UserPlusIcon, UsersIcon } from '@heroicons/vue/24/outline'
import axios from 'axios'

export default {
  name: 'SalesDashboard',
  components: {
    SalesLayout,
    BuildingStorefrontIcon,
    ShoppingBagIcon,
    ShoppingCartIcon,
    CreditCardIcon,
    DocumentTextIcon,
    Cog6ToothIcon,
    MegaphoneIcon,
    UserPlusIcon,
    UsersIcon,
  },
  data() {
    return {
      stats: { total_products: 0, total_vendors: 0, total_orders: 0, total_payments: 0, signed_contracts: 0 },
      recent: { vendors: [], payments: [] },
      loading: false,
      error: '',
    }
  },
  mounted() {
    this.loadOverview();
  },
  computed: {
    summaryCards() {
      return [
        { key: 'products', label: 'Products', value: Number(this.stats.total_products || 0), icon: ShoppingBagIcon },
        { key: 'vendors', label: 'Vendors', value: Number(this.stats.total_vendors || 0), icon: BuildingStorefrontIcon },
        { key: 'orders', label: 'Orders', value: Number(this.stats.total_orders || 0), icon: ShoppingCartIcon },
        { key: 'payments', label: 'Payments', value: Number(this.stats.total_payments || 0), icon: CreditCardIcon },
        { key: 'contracts', label: 'Contracts', value: Number(this.stats.signed_contracts || 0), icon: DocumentTextIcon },
      ]
    },
    quickActions() {
      return [
        { href: '/sales/vendors/create', label: 'Onboard Vendor', icon: UserPlusIcon },
        { href: '/sales/partners/create', label: 'Onboard Partner', icon: UsersIcon },
        { href: '/sales/reels', label: 'Reels & Offers', icon: MegaphoneIcon },
        { href: '/sales/settings', label: 'Profile Settings', icon: Cog6ToothIcon },
      ]
    },
  },
  methods: {
    async loadOverview() {
      this.loading = true
      this.error = ''
      try {
        const r = await axios.get('/api/sales/overview');
        const rr = r.data.recent || {}
        this.recent.vendors = rr.vendors || []
        this.recent.payments = rr.payments || []
        this.stats = r.data.stats || this.stats
      } catch (e) {
        console.error(e)
        this.error = e?.response?.data?.message || 'Failed to load dashboard overview.'
      } finally {
        this.loading = false
      }
    },
    formatDate(d) { if (!d) return ''; const dt = new Date(d); return isNaN(dt) ? '' : dt.toLocaleString() }
  }
}
</script>
