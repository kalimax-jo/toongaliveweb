<template>
  <div class="min-h-screen bg-gray-50">
    <header class="bg-white border-b border-gray-200">
      <div class="max-w-6xl mx-auto px-4 py-5 flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-semibold text-gray-900">Accountant Workspace</h1>
          <p class="text-sm text-gray-500">Finance oversight for products, payouts, and ledgers</p>
        </div>
        <form method="POST" action="/accountant/logout">
          <input type="hidden" name="_token" :value="csrf">
          <button class="px-4 py-2 bg-gray-900 text-white rounded-lg text-sm font-medium">Logout</button>
        </form>
      </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-8 space-y-8">
      <section class="bg-white border border-gray-200 rounded-xl p-5" v-if="!approvalReady">
        <div class="flex flex-col gap-4">
          <div>
            <h2 class="text-lg font-semibold text-gray-900">Request Approval</h2>
            <p class="text-sm text-gray-600">Finance data is sensitive. Request a time-boxed approval before working.</p>
          </div>
          <textarea v-model="approvalReason" rows="3" placeholder="Optional note for the admin team" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm"></textarea>
          <div class="flex gap-3">
            <button @click="requestApproval" :disabled="requesting" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 disabled:opacity-50">
              {{ requesting ? 'Requesting…' : 'Request Approval' }}
            </button>
            <span class="text-sm text-gray-500" v-if="approval.status !== 'none'">
              Last status: {{ approval.status }} (expires {{ approval.expires_at ? formatDateTime(approval.expires_at) : '—' }})
            </span>
          </div>
        </div>
      </section>

      <section v-if="approvalReady">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
          <div class="bg-white border border-gray-200 rounded-xl p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide">Products</p>
            <p class="text-2xl font-semibold text-gray-900 mt-2">{{ stats.total_products }}</p>
          </div>
          <div class="bg-white border border-gray-200 rounded-xl p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide">Active Vendors</p>
            <p class="text-2xl font-semibold text-gray-900 mt-2">{{ stats.active_vendors }}</p>
          </div>
          <div class="bg-white border border-gray-200 rounded-xl p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide">Pending Payouts</p>
            <p class="text-2xl font-semibold text-gray-900 mt-2">{{ formatCurrency(stats.pending_payouts) }}</p>
          </div>
          <div class="bg-white border border-gray-200 rounded-xl p-4">
            <p class="text-xs text-gray-500 uppercase tracking-wide">Completed Payments</p>
            <p class="text-2xl font-semibold text-gray-900 mt-2">{{ formatCurrency(stats.completed_payments) }}</p>
          </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
          <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Payments</h3>
            <ul class="divide-y divide-gray-100">
              <li v-for="payment in recentPayments" :key="payment.id" class="py-3 flex items-center justify-between text-sm">
                <div>
                  <p class="font-medium text-gray-900">{{ payment.payment_type }}</p>
                  <p class="text-xs text-gray-500">{{ formatDate(payment.completed_at) }}</p>
                </div>
                <span class="font-semibold text-gray-900">{{ formatCurrency(payment.amount) }}</span>
              </li>
              <li v-if="!recentPayments.length" class="py-8 text-center text-gray-500">No payments yet.</li>
            </ul>
          </div>
          <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Top Products</h3>
            <ul class="divide-y divide-gray-100">
              <li v-for="product in topProducts" :key="product.product_id" class="py-3 flex items-center justify-between text-sm">
                <div>
                  <p class="font-medium text-gray-900">{{ product.name }}</p>
                  <p class="text-xs text-gray-500">{{ product.qty }} units</p>
                </div>
                <span class="font-semibold text-gray-900">{{ formatCurrency(product.revenue) }}</span>
              </li>
              <li v-if="!topProducts.length" class="py-8 text-center text-gray-500">No product revenue yet.</li>
            </ul>
          </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5">
          <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Payments Ledger</h3>
            <div class="flex gap-2">
              <select v-model="filters.status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm" @change="loadPayments">
                <option value="all">All Statuses</option>
                <option value="completed">Completed</option>
                <option value="pending">Pending</option>
                <option value="processing">Processing</option>
                <option value="failed">Failed</option>
              </select>
              <select v-model="filters.type" class="border border-gray-300 rounded-lg px-3 py-2 text-sm" @change="loadPayments">
                <option value="all">All Types</option>
                <option value="vendor_share">Vendor Share</option>
                <option value="commission">Commission</option>
                <option value="cashback">Cashback</option>
                <option value="order">Order</option>
              </select>
              <input v-model="filters.search" @keyup.enter="loadPayments" placeholder="Search reference" class="border border-gray-300 rounded-lg px-3 py-2 text-sm"/>
            </div>
          </div>
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-4 py-3 text-left font-medium text-gray-500 text-xs uppercase">Reference</th>
                  <th class="px-4 py-3 text-left font-medium text-gray-500 text-xs uppercase">Type</th>
                  <th class="px-4 py-3 text-left font-medium text-gray-500 text-xs uppercase">Amount</th>
                  <th class="px-4 py-3 text-left font-medium text-gray-500 text-xs uppercase">Status</th>
                  <th class="px-4 py-3 text-left font-medium text-gray-500 text-xs uppercase">Created</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200">
                <tr v-for="payment in payments.data" :key="payment.id">
                  <td class="px-4 py-3 font-medium text-gray-900">{{ payment.reference_number }}</td>
                  <td class="px-4 py-3 text-gray-600">{{ payment.payment_type }}</td>
                  <td class="px-4 py-3 text-gray-900 font-semibold">{{ formatCurrency(payment.amount) }}</td>
                  <td class="px-4 py-3">
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium" :class="statusClass(payment.status)">
                      {{ payment.status }}
                    </span>
                  </td>
                  <td class="px-4 py-3 text-gray-600">{{ formatDate(payment.created_at) }}</td>
                </tr>
                <tr v-if="!payments.data.length">
                  <td colspan="5" class="px-4 py-8 text-center text-gray-500">No payments found.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>
    </main>
  </div>
</template>

<script>
import axios from 'axios'

export default {
  name: 'AccountantDashboard',
  data() {
    return {
      csrf: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
      approval: { status: 'none', expires_at: null },
      approvalReady: false,
      approvalReason: '',
      requesting: false,
      stats: { total_products: 0, active_vendors: 0, pending_payouts: 0, completed_payments: 0 },
      recentPayments: [],
      topProducts: [],
      payments: { data: [] },
      filters: { status: 'all', type: 'all', search: '' },
    }
  },
  mounted() {
    this.fetchApprovalStatus()
  },
  methods: {
    async fetchApprovalStatus() {
      try {
        const { data } = await axios.get('/api/accountant/approval-status', { withCredentials: true })
        this.approval = data
        const expires = data.expires_at ? new Date(data.expires_at) : null
        this.approvalReady = data.status === 'approved' && (!expires || expires > new Date())
        if (this.approvalReady) {
          this.loadOverview()
          this.loadPayments()
        }
      } catch (error) {
        console.error('Failed to load approval status', error)
      }
    },
    async requestApproval() {
      this.requesting = true
      try {
        await axios.post('/api/accountant/request-approval', { reason: this.approvalReason }, { withCredentials: true })
        await this.fetchApprovalStatus()
      } catch (error) {
        console.error('Failed to request approval', error)
        alert(error.response?.data?.message || 'Request failed')
      } finally {
        this.requesting = false
      }
    },
    async loadOverview() {
      try {
        const { data } = await axios.get('/api/accountant/overview', { withCredentials: true })
        this.stats = data.stats || this.stats
        this.recentPayments = data.recent_payments || []
        this.topProducts = data.top_products || []
      } catch (error) {
        console.error('Failed to load overview', error)
      }
    },
    async loadPayments() {
      try {
        const { data } = await axios.get('/api/accountant/payments', {
          params: { status: this.filters.status, type: this.filters.type, search: this.filters.search },
          withCredentials: true,
        })
        this.payments = data.payments || this.payments
      } catch (error) {
        console.error('Failed to load payments', error)
      }
    },
    formatCurrency(value) {
      return 'RWF ' + Number(value || 0).toLocaleString()
    },
    formatDate(value) {
      if (!value) return '—'
      const d = new Date(value)
      return isNaN(d.getTime()) ? '—' : d.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
    },
    formatDateTime(value) {
      if (!value) return '—'
      const d = new Date(value)
      return isNaN(d.getTime()) ? '—' : d.toLocaleString()
    },
    statusClass(status) {
      const key = String(status || '').toLowerCase()
      return {
        'bg-green-100 text-green-800': key === 'completed',
        'bg-yellow-100 text-yellow-800': key === 'pending' || key === 'processing',
        'bg-red-100 text-red-800': key === 'failed',
        'bg-gray-100 text-gray-800': !key,
      }
    },
  },
}
</script>
