<template>
  <SalesLayout pageTitle="Orders" pageDescription="Snapshot of all marketplace orders">
    <div class="admin-card">
      <div class="admin-card-header flex flex-col lg:flex-row gap-3 lg:items-center lg:justify-between">
        <div class="flex gap-3">
          <input v-model="search" @keyup.enter="fetchOrders" type="search" placeholder="Search order #" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
          <button @click="fetchOrders" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium">Search</button>
        </div>
        <div class="text-sm text-gray-500">Page {{ pagination.page }} of {{ pagination.lastPage }}</div>
      </div>
      <div v-if="loading" class="p-10 text-center text-gray-500">Loading orders…</div>
      <div v-else class="admin-table-wrap">
        <table class="admin-table">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase text-xs">Order #</th>
              <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase text-xs">Status</th>
              <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase text-xs">Payment</th>
              <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase text-xs">Total</th>
              <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase text-xs">Created</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr v-for="order in orders" :key="order.id">
              <td class="px-4 py-3 font-semibold text-gray-900">{{ order.order_number }}</td>
              <td class="px-4 py-3 text-gray-600">{{ order.status }}</td>
              <td class="px-4 py-3 text-gray-600">{{ order.payment_status }}</td>
              <td class="px-4 py-3 font-semibold text-gray-900">{{ formatCurrency(order.total_amount) }}</td>
              <td class="px-4 py-3 text-gray-600">{{ formatDate(order.created_at) }}</td>
            </tr>
            <tr v-if="!orders.length">
              <td colspan="5" class="px-4 py-8 text-center text-gray-500">No orders found.</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="admin-card-footer flex gap-2 justify-end">
        <button @click="changePage(pagination.page - 1)" :disabled="pagination.page === 1" class="px-3 py-1.5 rounded border text-sm"
          :class="pagination.page === 1 ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'border-gray-300 text-gray-700'">Prev</button>
        <button @click="changePage(pagination.page + 1)" :disabled="pagination.page === pagination.lastPage" class="px-3 py-1.5 rounded border text-sm"
          :class="pagination.page === pagination.lastPage ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'border-gray-300 text-gray-700'">Next</button>
      </div>
    </div>
  </SalesLayout>
</template>

<script>
import axios from 'axios'
import SalesLayout from './SalesLayout.vue'

export default {
  name: 'SalesOrdersList',
  components: { SalesLayout },
  data() {
    return {
      orders: [],
      loading: false,
      pagination: { page: 1, lastPage: 1 },
      search: '',
    }
  },
  mounted() {
    this.fetchOrders()
  },
  methods: {
    async fetchOrders() {
      this.loading = true
      try {
        const { data } = await axios.get('/api/sales/orders', {
          params: { page: this.pagination.page, per_page: 20, search: this.search },
          withCredentials: true,
        })
        this.orders = data.orders?.data || []
        this.pagination.lastPage = data.orders?.last_page || 1
      } catch (error) {
        console.error('Failed to load orders', error)
        this.orders = []
      } finally {
        this.loading = false
      }
    },
    changePage(page) {
      if (page < 1 || page > this.pagination.lastPage) return
      this.pagination.page = page
      this.fetchOrders()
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
