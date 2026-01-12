<template>
  <VendorLayout pageTitle="Payments & Payouts" pageDescription="Track disbursements, pending payouts, and commissions">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
      <div class="bg-white rounded-lg shadow-sm p-5 border border-gray-200">
        <p class="text-sm text-gray-500">Total Received</p>
        <p class="text-2xl font-semibold text-gray-900 mt-2">{{ formatCurrency(summary.total_received) }}</p>
      </div>
      <div class="bg-white rounded-lg shadow-sm p-5 border border-gray-200">
        <p class="text-sm text-gray-500">Pending / Processing</p>
        <p class="text-2xl font-semibold text-amber-600 mt-2">{{ formatCurrency(summary.pending_amount) }}</p>
      </div>
      <div class="bg-white rounded-lg shadow-sm p-5 border border-gray-200">
        <p class="text-sm text-gray-500">Last Completed Payout</p>
        <p class="text-lg font-medium text-gray-900 mt-2">{{ summary.last_payout_at ? formatDate(summary.last_payout_at) : '—' }}</p>
      </div>
    </div>

    <div class="admin-card">
      <div class="admin-card-header flex flex-col lg:flex-row gap-4 lg:items-center lg:justify-between">
        <div class="flex flex-col sm:flex-row gap-3 flex-1">
          <input
            v-model="filters.search"
            @keyup.enter="applyFilters"
            type="search"
            placeholder="Search reference or notes"
            class="w-full sm:max-w-xs px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-admin-green focus:border-admin-green text-sm"
          />
          <select v-model="filters.status" class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm" @change="applyFilters">
            <option value="all">All Statuses</option>
            <option value="completed">Completed</option>
            <option value="pending">Pending</option>
            <option value="processing">Processing</option>
            <option value="failed">Failed</option>
            <option value="cancelled">Cancelled</option>
          </select>
          <select v-model="filters.type" class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm" @change="applyFilters">
            <option value="all">All Types</option>
            <option value="vendor_share">Vendor Share</option>
            <option value="commission">Commission</option>
            <option value="cashback">Cashback</option>
            <option value="order">Order</option>
          </select>
        </div>
        <div class="flex flex-wrap gap-2">
          <button @click="download('payments')" class="inline-flex items-center px-4 py-2 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50">
            Download CSV
          </button>
        </div>
      </div>

      <div v-if="loading" class="p-10 text-center text-gray-500">Loading payments…</div>

      <div v-else class="admin-table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Reference</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Type</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Amount</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Status</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Method</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Completed</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 text-sm bg-white">
            <tr v-for="payment in payments" :key="payment.id" class="hover:bg-gray-50">
              <td class="px-4 py-3 font-medium text-gray-900">{{ payment.reference }}</td>
              <td class="px-4 py-3 uppercase tracking-wide text-xs text-gray-600">{{ typeLabel(payment.type) }}</td>
              <td class="px-4 py-3 font-semibold text-gray-900">{{ formatCurrency(payment.amount) }}</td>
              <td class="px-4 py-3">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium" :class="statusClass(payment.status)">
                  {{ statusLabel(payment.status) }}
                </span>
              </td>
              <td class="px-4 py-3 text-gray-600">{{ payment.method ? payment.method.replace('_',' ') : '—' }}</td>
              <td class="px-4 py-3 text-gray-600">{{ payment.completed_at ? formatDate(payment.completed_at) : formatDate(payment.created_at) }}</td>
            </tr>
            <tr v-if="payments.length === 0">
              <td colspan="6" class="px-4 py-12 text-center text-gray-500">No payments found for the selected filters.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="admin-card-footer flex flex-col sm:flex-row gap-2 sm:items-center sm:justify-between">
        <div class="text-sm text-gray-500">Page {{ pagination.page }} of {{ pagination.lastPage }} &middot; {{ pagination.total }} records</div>
        <div class="flex items-center gap-2">
          <button @click="changePage(pagination.page - 1)" :disabled="pagination.page === 1" class="px-3 py-1.5 rounded border text-sm"
            :class="pagination.page === 1 ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'border-gray-300 text-gray-700 hover:bg-gray-50'">
            Previous
          </button>
          <button @click="changePage(pagination.page + 1)" :disabled="pagination.page === pagination.lastPage" class="px-3 py-1.5 rounded border text-sm"
            :class="pagination.page === pagination.lastPage ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'border-gray-300 text-gray-700 hover:bg-gray-50'">
            Next
          </button>
        </div>
      </div>
    </div>
  </VendorLayout>
</template>

<script>
import axios from 'axios'
import VendorLayout from './VendorLayout.vue'

export default {
  name: 'VendorPayments',
  components: { VendorLayout },
  data() {
    return {
      payments: [],
      loading: false,
      summary: {
        total_received: 0,
        pending_amount: 0,
        last_payout_at: null,
      },
      filters: {
        status: 'all',
        type: 'all',
        search: '',
      },
      pagination: {
        page: 1,
        perPage: 15,
        lastPage: 1,
        total: 0,
      },
    }
  },
  mounted() {
    this.fetchPayments()
  },
  methods: {
    async fetchPayments() {
      this.loading = true
      try {
        const { data } = await axios.get('/api/vendor/payments', {
          params: {
            page: this.pagination.page,
            per_page: this.pagination.perPage,
            status: this.filters.status,
            type: this.filters.type,
            search: this.filters.search,
          },
          withCredentials: true,
        })
        this.summary = data.summary || this.summary
        const payload = data.payments
        if (payload && Array.isArray(payload.data)) {
          this.payments = payload.data
          this.pagination.lastPage = payload.last_page || 1
          this.pagination.total = payload.total || this.payments.length
          this.pagination.perPage = payload.per_page || this.pagination.perPage
        } else {
          this.payments = Array.isArray(payload) ? payload : []
          this.pagination.lastPage = 1
          this.pagination.total = this.payments.length
        }
      } catch (error) {
        console.error('Failed to load payments', error)
        this.payments = []
      } finally {
        this.loading = false
      }
    },
    applyFilters() {
      this.pagination.page = 1
      this.fetchPayments()
    },
    changePage(page) {
      if (page < 1 || page > this.pagination.lastPage) return
      this.pagination.page = page
      this.fetchPayments()
    },
    download(type) {
      window.location.href = `/api/vendor/reports/download?type=${type}`
    },
    formatCurrency(value) {
      return 'RWF ' + Number(value || 0).toLocaleString()
    },
    formatDate(date) {
      if (!date) return '—'
      const d = new Date(date)
      return isNaN(d.getTime()) ? '—' : d.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
    },
    statusLabel(status) {
      const map = {
        completed: 'Completed',
        pending: 'Pending',
        processing: 'Processing',
        failed: 'Failed',
        cancelled: 'Cancelled',
      }
      const key = String(status || '').toLowerCase()
      return map[key] || key || 'Unknown'
    },
    statusClass(status) {
      const key = String(status || '').toLowerCase()
      return {
        'bg-green-100 text-green-800': key === 'completed',
        'bg-yellow-100 text-yellow-800': key === 'pending' || key === 'processing',
        'bg-red-100 text-red-800': key === 'failed' || key === 'cancelled',
        'bg-gray-100 text-gray-800': !key,
      }
    },
    typeLabel(type) {
      const key = String(type || '').toLowerCase()
      if (key === 'vendor_share') return 'Vendor Share'
      return key ? key.replace('_', ' ') : 'Payment'
    },
  },
}
</script>
