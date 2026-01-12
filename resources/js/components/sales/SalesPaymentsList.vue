<template>
  <SalesLayout pageTitle="Payments" pageDescription="All payment records across the marketplace">
    <div class="admin-card">
      <div class="admin-card-header flex flex-col lg:flex-row gap-3 lg:items-center lg:justify-between">
        <div class="flex flex-wrap gap-3">
          <select v-model="filters.status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm" @change="fetchPayments">
            <option value="all">All Statuses</option>
            <option value="completed">Completed</option>
            <option value="pending">Pending</option>
            <option value="processing">Processing</option>
            <option value="failed">Failed</option>
          </select>
          <select v-model="filters.type" class="border border-gray-300 rounded-lg px-3 py-2 text-sm" @change="fetchPayments">
            <option value="all">All Types</option>
            <option value="commission">Commission</option>
            <option value="cashback">Cashback</option>
            <option value="order">Order</option>
          </select>
        </div>
        <div class="text-sm text-gray-500">Page {{ pagination.page }} of {{ pagination.lastPage }}</div>
      </div>

      <div v-if="loading" class="p-10 text-center text-gray-500">Loading payments…</div>

      <div v-else class="admin-table-wrap">
        <table class="admin-table">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase text-xs">Reference</th>
              <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase text-xs">Type</th>
              <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase text-xs">Amount</th>
              <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase text-xs">Status</th>
              <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase text-xs">Completed</th>
              <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase text-xs">Invoice</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr v-for="payment in payments" :key="payment.id">
              <td class="px-4 py-3 font-semibold text-gray-900">{{ payment.reference_number }}</td>
              <td class="px-4 py-3 text-gray-600">{{ payment.payment_type }}</td>
              <td class="px-4 py-3 text-gray-900 font-semibold">{{ formatCurrency(payment.amount) }}</td>
              <td class="px-4 py-3 text-gray-600">{{ payment.status }}</td>
              <td class="px-4 py-3 text-gray-600">{{ formatDate(payment.completed_at) }}</td>
              <td class="px-4 py-3">
                <a
                  v-if="payment.payment_type === 'order' && (payment.invoice_url || payment.order_id)"
                  :href="payment.invoice_url || `/sales/orders/${payment.order_id}/invoice`"
                  class="text-blue-600 hover:text-blue-700 text-sm font-medium"
                >
                  Download
                </a>
                <span v-else class="text-gray-400 text-sm">-</span>
              </td>
            </tr>
            <tr v-if="!payments.length">
              <td colspan="6" class="px-4 py-10 text-center text-gray-500">No payments found.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="admin-card-footer flex gap-2 justify-end">
        <button
          @click="changePage(pagination.page - 1)"
          :disabled="pagination.page === 1"
          class="px-3 py-1.5 rounded border text-sm"
          :class="pagination.page === 1 ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'border-gray-300 text-gray-700'"
        >Prev</button>
        <button
          @click="changePage(pagination.page + 1)"
          :disabled="pagination.page === pagination.lastPage"
          class="px-3 py-1.5 rounded border text-sm"
          :class="pagination.page === pagination.lastPage ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'border-gray-300 text-gray-700'"
        >Next</button>
      </div>
    </div>
  </SalesLayout>
</template>

<script>
import axios from 'axios'
import SalesLayout from './SalesLayout.vue'

export default {
  name: 'SalesPaymentsList',
  components: { SalesLayout },
  data() {
    return {
      payments: [],
      loading: false,
      filters: { status: 'all', type: 'all' },
      pagination: { page: 1, lastPage: 1 },
    }
  },
  mounted() {
    this.fetchPayments()
  },
  methods: {
    async fetchPayments() {
      this.loading = true
      try {
        const { data } = await axios.get('/api/sales/payments', {
          params: {
            page: this.pagination.page,
            per_page: 20,
            status: this.filters.status,
            type: this.filters.type,
          },
          withCredentials: true,
        })
        this.payments = data.payments?.data || []
        this.pagination.lastPage = data.payments?.last_page || 1
      } catch (error) {
        console.error('Failed to load payments', error)
        this.payments = []
      } finally {
        this.loading = false
      }
    },
    changePage(page) {
      if (page < 1 || page > this.pagination.lastPage) return
      this.pagination.page = page
      this.fetchPayments()
    },
    formatCurrency(value) {
      return 'RWF ' + Number(value || 0).toLocaleString()
    },
    formatDate(value) {
      if (!value) return '—'
      const d = new Date(value)
      return isNaN(d.getTime()) ? '—' : d.toLocaleDateString()
    },
  },
}
</script>
